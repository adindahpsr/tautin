<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use App\Models\ShortLinkVisit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $periodOptions = [
            '7d' => '7 hari terakhir',
            '30d' => '30 hari terakhir',
            '90d' => '90 hari terakhir',
            'all' => 'Semua waktu',
        ];
        $request->validate([
            'period' => ['sometimes', 'required', Rule::in(array_keys($periodOptions))],
        ]);

        $period = $request->query('period', '30d');
        $periodLabel = $periodOptions[$period];
        $periodEnd = now();
        $periodDays = ['7d' => 7, '30d' => 30, '90d' => 90, 'all' => null];
        $periodStart = $periodDays[$period] === null
            ? null
            : $periodEnd->copy()->subDays($periodDays[$period]);

        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $newUsersInPeriod = User::query()
            ->when($periodStart, fn ($query) => $query->whereBetween('created_at', [$periodStart, $periodEnd]))
            ->count();

        $expiredLinks = ShortLink::where('is_expired', true)
            ->orWhere(function ($query) {
                $query->whereNotNull('expired_at')->where('expired_at', '<=', now());
            })
            ->orWhere(function ($query) {
                $query->where('is_one_time', true)
                    ->where(function ($oneTime) {
                        $oneTime->where('hits', '>', 0)->orWhere('scans', '>', 0);
                    });
            })
            ->count();

        $totalLinks = ShortLink::count();
        $activeLinks = max(0, $totalLinks - $expiredLinks);
        $newLinksInPeriod = ShortLink::query()
            ->when($periodStart, fn ($query) => $query->whereBetween('created_at', [$periodStart, $periodEnd]))
            ->count();

        $periodVisits = ShortLinkVisit::query()
            ->when($periodStart, fn ($query) => $query->whereBetween('created_at', [$periodStart, $periodEnd]));

        if ($period === 'all') {
            $periodHits = (int) ShortLink::sum('hits');
            $periodScans = (int) ShortLink::sum('scans');
            $topLinks = ShortLink::query()
                ->select(['id', 'code', 'hits', 'scans', 'user_id', 'created_at'])
                ->with('user:id,name')
                ->orderByRaw('(hits + scans) DESC')
                ->limit(10)
                ->get();
        } else {
            $periodHits = (clone $periodVisits)->where('visit_type', 'hit')->count();
            $periodScans = (clone $periodVisits)->where('visit_type', 'scan')->count();
            $topLinkVisits = (clone $periodVisits)
                ->select('short_link_id')
                ->selectRaw("SUM(CASE WHEN visit_type = 'hit' THEN 1 ELSE 0 END) as hits")
                ->selectRaw("SUM(CASE WHEN visit_type = 'scan' THEN 1 ELSE 0 END) as scans")
                ->groupBy('short_link_id');

            $topLinks = ShortLink::query()
                ->leftJoinSub($topLinkVisits, 'period_visits', function ($join) {
                    $join->on('short_links.id', '=', 'period_visits.short_link_id');
                })
                ->where(function ($query) use ($periodStart, $periodEnd) {
                    $query->whereNotNull('period_visits.short_link_id');
                    if ($periodStart) {
                        $query->orWhereBetween('short_links.created_at', [$periodStart, $periodEnd]);
                    }
                })
                ->select(['short_links.id', 'short_links.code', 'short_links.user_id', 'short_links.created_at'])
                ->addSelect(
                    DB::raw('COALESCE(period_visits.hits, 0) as hits'),
                    DB::raw('COALESCE(period_visits.scans, 0) as scans')
                )
                ->with('user:id,name')
                ->orderByRaw('(COALESCE(period_visits.hits, 0) + COALESCE(period_visits.scans, 0)) DESC')
                ->orderByDesc('short_links.created_at')
                ->limit(10)
                ->get();
        }

        $recentUsers = User::query()
            ->select(['id', 'name', 'email', 'email_verified_at', 'created_at'])
            ->when($periodStart, fn ($query) => $query->whereBetween('created_at', [$periodStart, $periodEnd]))
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'verifiedUsers',
            'newUsersInPeriod',
            'totalLinks',
            'activeLinks',
            'expiredLinks',
            'newLinksInPeriod',
            'periodHits',
            'periodScans',
            'periodOptions',
            'period',
            'periodLabel',
            'topLinks',
            'recentUsers'
        ));
    }
}
