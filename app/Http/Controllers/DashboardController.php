<?php

namespace App\Http\Controllers;

use App\Models\ShortLinkVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dasbor analitik dan manajemen tautan pengguna
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query tautan milik pengguna saat ini
        $linksQuery = $user->shortLinks()->latest();

        // Filter pencarian kode/alias jika ada
        if ($request->filled('search')) {
            $search = trim($request->search);
            $linksQuery->where('code', 'like', "%{$search}%");
        }

        // Filter status jika ada
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $linksQuery->where('is_expired', false)
                    ->where(function ($q) {
                        $q->whereNull('expired_at')->orWhere('expired_at', '>', now());
                    })
                    ->where(function ($q) {
                        $q->where('is_one_time', false)->orWhere(function ($sub) {
                            $sub->where('hits', 0)->where('scans', 0);
                        });
                    });
            } elseif ($request->status === 'expired') {
                $linksQuery->where(function ($q) {
                    $q->where('is_expired', true)
                        ->orWhere(function ($sub) {
                            $sub->whereNotNull('expired_at')->where('expired_at', '<=', now());
                        })
                        ->orWhere(function ($sub) {
                            $sub->where('is_one_time', true)->where(function ($hits) {
                                $hits->where('hits', '>', 0)->orWhere('scans', '>', 0);
                            });
                        });
                });
            } elseif ($request->status === 'one_time') {
                $linksQuery->where('is_one_time', true);
            } elseif ($request->status === 'password') {
                $linksQuery->whereNotNull('password');
            }
        }

        $shortLinks = $linksQuery->paginate(10)->withQueryString();

        // Statistik keseluruhan akun pengguna
        $allLinks = $user->shortLinks()->get();
        $totalLinks = $allLinks->count();
        $totalHits = $allLinks->sum('hits');
        $totalScans = $allLinks->sum('scans');
        $totalInteractions = $totalHits + $totalScans;

        $activeCount = 0;
        $expiredCount = 0;
        $oneTimeCount = 0;
        $protectedCount = 0;

        foreach ($allLinks as $link) {
            if ($link->is_one_time) {
                $oneTimeCount++;
            }
            if ($link->isPasswordProtected()) {
                $protectedCount++;
            }
            if ($link->isExpired()) {
                $expiredCount++;
            } else {
                $activeCount++;
            }
        }

        // Hitung persentase trafik
        $hitsPercent = $totalInteractions > 0 ? round(($totalHits / $totalInteractions) * 100) : 50;
        $scansPercent = $totalInteractions > 0 ? (100 - $hitsPercent) : 50;

        $linkIds = $allLinks->pluck('id');
        $recentVisits = $linkIds->isEmpty()
            ? collect()
            : ShortLinkVisit::whereIn('short_link_id', $linkIds)
                ->where('created_at', '>=', now()->subDays(30)->startOfDay())
                ->orderBy('created_at')
                ->get();

        $dailyVisitData = [];
        for ($day = 29; $day >= 0; $day--) {
            $date = now()->subDays($day)->toDateString();
            $dailyVisitData[$date] = 0;
        }
        foreach ($recentVisits as $visit) {
            $date = $visit->created_at->toDateString();
            if (array_key_exists($date, $dailyVisitData)) {
                $dailyVisitData[$date]++;
            }
        }

        $uniqueVisitorCount = $recentVisits
            ->whereNotNull('ip_hash')
            ->pluck('ip_hash')
            ->unique()
            ->count();

        $topReferrers = $recentVisits
            ->whereNotNull('referer')
            ->map(function ($visit) {
                $host = parse_url($visit->referer, PHP_URL_HOST);

                return $host ?: 'Langsung';
            })
            ->countBy()
            ->sortDesc()
            ->take(5);

        return view('dashboard.index', compact(
            'shortLinks',
            'totalLinks',
            'totalHits',
            'totalScans',
            'totalInteractions',
            'hitsPercent',
            'scansPercent',
            'activeCount',
            'expiredCount',
            'oneTimeCount',
            'protectedCount',
            'dailyVisitData',
            'uniqueVisitorCount',
            'topReferrers'
        ));
    }

    /**
     * Ekspor data analitik tautan pengguna ke file CSV
     */
    public function exportCsv()
    {
        $user = Auth::user();
        $links = $user->shortLinks()->latest()->get();

        $filename = 'tautin-analytics-'.date('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($links) {
            $file = fopen('php://output', 'w');
            // Menulis UTF-8 BOM agar rapi saat dibuka di Microsoft Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode / Alias',
                'Tautan Pendek',
                'Tautan Asli (Didekripsi)',
                'Klik Langsung',
                'Scan QR Code',
                'Total Interaksi',
                'Jenis Tautan',
                'Proteksi Sandi',
                'Status',
                'Masa Berlaku',
                'Tanggal Dibuat',
            ]);

            foreach ($links as $link) {
                $isExpired = $link->isExpired();
                $statusText = $isExpired ? 'Hangus' : 'Aktif';
                $typeText = $link->is_one_time ? 'Sekali Pakai (One-Time)' : ($link->expired_at ? 'Berbatas Waktu' : 'Permanen');
                $passText = $link->isPasswordProtected() ? 'Ya' : 'Tidak';

                fputcsv($file, [
                    $link->code,
                    route('shorten.link', ['code' => $link->code]),
                    $link->getDestinationUrl() ?? '-',
                    $link->hits,
                    $link->scans,
                    $link->hits + $link->scans,
                    $typeText,
                    $passText,
                    $statusText,
                    $link->expired_at
                        ? $link->expired_at->copy()->timezone($link->timezone ?: config('app.user_timezone'))->format('d/m/Y H:i')
                        : 'Permanen',
                    $link->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Hapus tautan milik pengguna dengan verifikasi kepemilikan
     */
    public function destroy($id)
    {
        $link = Auth::user()->shortLinks()->findOrFail($id);
        $code = $link->code;
        $link->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Tautan '$code' berhasil dihapus.",
            ]);
        }

        return back()->with('success', "Tautan '$code' berhasil dihapus.");
    }
}
