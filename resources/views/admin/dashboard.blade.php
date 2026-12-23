@extends('mainlayout')

@section('maincontent')
<div class="dashboard-wrapper admin-dashboard">
    <div class="dashboard-header">
        <div class="header-titles">
            <h1>Dasbor Admin</h1>
            <p>Pantau pertumbuhan pengguna, tautan, dan interaksi.</p>
        </div>
        <form action="{{ route('admin.dashboard') }}" method="GET" class="admin-period-filter">
            <details class="admin-period-dropdown styled-dropdown">
                <summary class="admin-period-trigger" aria-label="Filter berdasarkan periode">
                    <span>{{ $periodLabel }}</span>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="admin-period-menu" role="group" aria-label="Pilih periode">
                    @foreach($periodOptions as $value => $label)
                        <button type="submit" name="period" value="{{ $value }}"
                                class="admin-period-option {{ $period === $value ? 'active' : '' }}"
                                aria-pressed="{{ $period === $value ? 'true' : 'false' }}">
                            <span>{{ $label }}</span>
                            @if($period === $value)
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                            @endif
                        </button>
                    @endforeach
                </div>
            </details>
        </form>
    </div>

    <div class="stats-overview-grid admin-metrics-grid">
        <div class="metric-card admin-metric-card admin-metric-users">
            <div class="metric-header"><span class="metric-label">Pengguna</span><div class="metric-icon"><i class="fa-solid fa-users"></i></div></div>
            <div class="metric-data"><span class="metric-value">{{ number_format($totalUsers) }}</span><span class="metric-trend">{{ number_format($newUsersInPeriod) }} baru · {{ number_format($verifiedUsers) }} terverifikasi</span></div>
        </div>
        <div class="metric-card admin-metric-card admin-metric-links">
            <div class="metric-header"><span class="metric-label">Tautan</span><div class="metric-icon"><i class="fa-solid fa-link"></i></div></div>
            <div class="metric-data"><span class="metric-value">{{ number_format($totalLinks) }}</span><span class="metric-trend">{{ number_format($newLinksInPeriod) }} baru · {{ number_format($activeLinks) }} aktif · {{ number_format($expiredLinks) }} hangus</span></div>
        </div>
        <div class="metric-card admin-metric-card admin-metric-clicks">
            <div class="metric-header"><span class="metric-label">Klik</span><div class="metric-icon"><i class="fa-solid fa-arrow-pointer"></i></div></div>
            <div class="metric-data"><span class="metric-value">{{ number_format($periodHits) }}</span><span class="metric-trend">Klik tautan pada periode ini</span></div>
        </div>
        <div class="metric-card admin-metric-card admin-metric-scans">
            <div class="metric-header"><span class="metric-label">Scan QR</span><div class="metric-icon"><i class="fa-solid fa-qrcode"></i></div></div>
            <div class="metric-data"><span class="metric-value">{{ number_format($periodScans) }}</span><span class="metric-trend">Pemindaian QR pada periode ini</span></div>
        </div>
    </div>

    <div class="dashboard-content-card">
        <div class="table-toolbar">
            <div>
                <h2 class="admin-section-title admin-section-links"><i class="fa-solid fa-chart-line" aria-hidden="true"></i><span>Tautan terpopuler</span></h2>
                <!-- <p>Diurutkan berdasarkan interaksi · {{ $periodLabel }}.</p> -->
            </div>
        </div>
        <div class="table-responsive">
            <table class="modern-table admin-top-links-table">
                <thead><tr><th>Kode</th><th>Pemilik</th><th>Klik</th><th>Scan</th><th>Total</th><th>Dibuat</th></tr></thead>
                <tbody>
                    @forelse($topLinks as $link)
                        <tr>
                            <td>{{ $link->code }}</td>
                            <td>{{ $link->user?->name ?? 'Akun dihapus' }}</td>
                            <td>{{ number_format($link->hits) }}</td>
                            <td>{{ number_format($link->scans) }}</td>
                            <td>{{ number_format($link->hits + $link->scans) }}</td>
                            <td>{{ $link->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada tautan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="dashboard-content-card">
        <div class="table-toolbar">
            <div>
                <h2 class="admin-section-title admin-section-users"><i class="fa-solid fa-user-group" aria-hidden="true"></i><span>Pengguna terbaru</span></h2>
                <!-- <p>Akun yang terdaftar · {{ $periodLabel }}.</p> -->
            </div>
        </div>
        <div class="table-responsive">
            <table class="modern-table admin-recent-users-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Verifikasi</th><th>Terdaftar</th></tr></thead>
                <tbody>
                    @forelse($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum' }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada pengguna pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
