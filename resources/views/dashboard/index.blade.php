@extends('mainlayout')

@section('maincontent')
<div class="dashboard-wrapper">
    <!-- Top Welcome & Action Header -->
    <div class="dashboard-header" data-aos="fade-up">
        <div class="header-titles">
            <div class="date-badge">
                <i class="fa-regular fa-calendar"></i> {{ date('l, d F Y') }}
            </div>
            <h1>Dasbor Analitik & Manajemen Tautan</h1>
            <div class="header-actions">
                <a href="{{ route('dashboard.export') }}" class="btn-action-export" title="Unduh rekap dalam format file spreadsheet">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Ekspor CSV</span>
                </a>
                @if(auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('shorten.index') }}" class="btn-create-new">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>Buat Tautan Baru</span>
                    </a>
                @else
                    <a href="{{ route('verification.notice') }}" class="btn-create-new">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                        <span>Verifikasi Email</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    @unless (auth()->user()->hasVerifiedEmail())
        <div class="alert alert-info" role="status">
            <i class="fa-solid fa-envelope-circle-check"></i>
            <div>
                Verifikasi alamat email untuk membuka fitur pembuatan tautan.
                <a href="{{ route('verification.notice') }}">Verifikasi sekarang</a>
            </div>
        </div>
    @endunless

    <!-- Analytics Stat Cards Grid (4 Compact Neutral Cards) -->
    <div class="stats-overview-grid" data-aos="fade-up" data-aos-delay="100">
        <!-- Card 1: Total Links -->
        <div class="metric-card">
            <div class="metric-header">
                <span class="metric-label">Total Tautan</span>
                <div class="metric-icon">
                    <i class="fa-solid fa-link"></i>
                </div>
            </div>
            <div class="metric-data">
                <span class="metric-value">{{ number_format($totalLinks) }}</span>
                <span class="metric-trend"><i class="fa-solid fa-circle-check"></i> {{ $activeCount }} Aktif</span>
            </div>
        </div>

        <!-- Card 2: Total Direct Clicks -->
        <div class="metric-card">
            <div class="metric-header">
                <span class="metric-label">Klik Langsung</span>
                <div class="metric-icon">
                    <i class="fa-solid fa-arrow-pointer"></i>
                </div>
            </div>
            <div class="metric-data">
                <span class="metric-value">{{ number_format($totalHits) }}</span>
                <span class="metric-trend trend-green">{{ $hitsPercent }}% rasio klik</span>
            </div>
        </div>

        <!-- Card 3: Total QR Scans -->
        <div class="metric-card">
            <div class="metric-header">
                <span class="metric-label">Scan QR Code</span>
                <div class="metric-icon">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
            </div>
            <div class="metric-data">
                <span class="metric-value">{{ number_format($totalScans) }}</span>
                <span class="metric-trend trend-purple">{{ $scansPercent }}% via kamera</span>
            </div>
        </div>

        <!-- Card 4: Total Interaksi / Aktivitas -->
        <div class="metric-card">
            <div class="metric-header">
                <span class="metric-label">Total Interaksi</span>
                <div class="metric-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="metric-data">
                <span class="metric-value">{{ number_format($totalInteractions) }}</span>
                <span class="metric-trend trend-teal"><i class="fa-solid fa-rotate"></i> Data saat ini</span>
            </div>
        </div>
    </div>

    <!-- Visual Traffic Ratio Breakdown Bar -->
    @if($totalInteractions > 0)
    <div class="traffic-ratio-card" data-aos="fade-up" data-aos-delay="150">
        <div class="ratio-header">
            <div class="ratio-title">
                <i class="fa-solid fa-chart-column"></i>
                <span>Komposisi Sumber Lalu Lintas Pengunjung</span>
            </div>
            <div class="ratio-legends">
                <span class="legend-item"><span class="legend-dot hits"></span> Klik Web ({{ $hitsPercent }}%)</span>
                <span class="legend-item"><span class="legend-dot scans"></span> Scan QR ({{ $scansPercent }}%)</span>
            </div>
        </div>
        <div class="ratio-bar-wrapper">
            <div class="ratio-bar hits-bar" style="width: {{ $hitsPercent }}%;" title="{{ $totalHits }} Klik ({{ $hitsPercent }}%)"></div>
            <div class="ratio-bar scans-bar" style="width: {{ $scansPercent }}%;" title="{{ $totalScans }} Scan QR ({{ $scansPercent }}%)"></div>
        </div>
    </div>
    @endif

    <div class="dashboard-content-card" data-aos="fade-up" data-aos-delay="175">
        <div class="table-toolbar">
            <div>
                <h2 style="margin: 0;">Tren 30 Hari</h2>
                <p style="margin: 6px 0 0;">{{ number_format($uniqueVisitorCount) }} alamat IP unik dalam 30 hari terakhir.</p>
            </div>
        </div>

        @php
            $dailyMax = max(1, max($dailyVisitData ?: [0]));
        @endphp
        <div class="traffic-chart-scroll" role="region" aria-label="Grafik kunjungan 30 hari terakhir" tabindex="0">
            <div class="traffic-chart-bars">
                @foreach($dailyVisitData as $date => $count)
                    <div
                        class="traffic-chart-bar"
                        title="{{ $date }}: {{ $count }} kunjungan"
                        style="height:{{ max(4, round(($count / $dailyMax) * 100)) }}%;"
                    ></div>
                @endforeach
            </div>
        </div>

        @if($topReferrers->isNotEmpty())
            <div style="padding:0 20px 18px;">
                <strong>Sumber rujukan teratas</strong>
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;">
                    @foreach($topReferrers as $host => $count)
                        <span class="badge-metric">{{ $host }}: {{ $count }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Links Management Section -->
    <div class="dashboard-content-card" data-aos="fade-up" data-aos-delay="200">
        <!-- Toolbar: Tabs & Search -->
        <div class="table-toolbar">
            <div class="filter-tabs">
                <a href="{{ route('dashboard') }}" class="tab-item {{ !request('status') ? 'active' : '' }}">
                    Semua ({{ $totalLinks }})
                </a>
                <a href="{{ route('dashboard', ['status' => 'active']) }}" class="tab-item {{ request('status') === 'active' ? 'active' : '' }}">
                    Aktif ({{ $activeCount }})
                </a>
                <a href="{{ route('dashboard', ['status' => 'expired']) }}" class="tab-item {{ request('status') === 'expired' ? 'active' : '' }}">
                    Hangus ({{ $expiredCount }})
                </a>
                <a href="{{ route('dashboard', ['status' => 'one_time']) }}" class="tab-item {{ request('status') === 'one_time' ? 'active' : '' }}">
                    1x Pakai ({{ $oneTimeCount }})
                </a>
                <a href="{{ route('dashboard', ['status' => 'password']) }}" class="tab-item {{ request('status') === 'password' ? 'active' : '' }}">
                    Terkunci Sandi ({{ $protectedCount }})
                </a>
            </div>

            <form action="{{ route('dashboard') }}" method="GET" class="search-form">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tautan..." class="search-input">
                    @if(request('search'))
                        <a href="{{ route('dashboard', request()->except('search')) }}" class="clear-search-btn" title="Hapus pencarian">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>
            </form>

        </div>

        @if($shortLinks->count() > 0)
            <div class="table-responsive">
                <table class="modern-table owner-links-table">
                    <thead>
                        <tr>
                            <th>Tautan Pendek & Alias</th>
                            <th>Tujuan URL Asli</th>
                            <th>Analitik Lalu Lintas</th>
                            <th>Status Masa Aktif</th>
                            <th>QR Code</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shortLinks as $link)
                            @php
                                $isExpired = $link->isExpired();
                                $fullUrl = route('shorten.link', ['code' => $link->code]);
                            @endphp
                            <tr class="{{ $isExpired ? 'row-expired' : '' }}">
                                <!-- Tautan Pendek -->
                                <td>
                                    <div class="short-link-cell">
                                        <a href="{{ $fullUrl }}" target="_blank" class="link-title" title="Buka tautan ini di tab baru">
                                            {{ request()->getHttpHost() }}/{{ $link->code }}
                                            <i class="fa-solid fa-arrow-up-right-from-square icon-ext"></i>
                                        </a>
                                        <button type="button" class="btn-copy-sm" onclick="copyToClipboard('{{ $fullUrl }}')" title="Salin Tautan">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                    <div class="meta-subrow">
                                        <span class="created-meta"><i class="fa-regular fa-clock"></i> {{ $link->created_at->diffForHumans() }}</span>
                                        @if($link->isPasswordProtected())
                                            <span class="badge-lock-pill" title="Tautan ini dilindungi kata sandi">
                                                <i class="fa-solid fa-lock"></i> Sandi Aktif
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Tujuan Asli -->
                                <td>
                                    <div class="destination-cell" title="{{ $link->getDestinationUrl() ?? 'Terkunci / Terenkripsi' }}">
                                        <i class="fa-solid fa-arrow-turn-down icon-sub"></i>
                                        <span>{{ Str::limit($link->getDestinationUrl() ?? 'Tautan Terenkripsi AES-256', 42) }}</span>
                                    </div>
                                </td>

                                <!-- Analitik (Klik vs Scan) -->
                                <td>
                                    <div class="analytics-badges">
                                        <span class="badge-metric badge-hits" title="Total Klik Pengunjung Langsung">
                                            <i class="fa-solid fa-mouse-pointer"></i> <strong>{{ $link->hits }}</strong> Klik
                                        </span>
                                        <span class="badge-metric badge-scans" title="Total Pemindaian Kamera QR Code">
                                            <i class="fa-solid fa-qrcode"></i> <strong>{{ $link->scans }}</strong> Scan
                                        </span>
                                    </div>
                                </td>

                                <!-- Status / Masa Aktif -->
                                <td>
                                    @if($isExpired)
                                        <span class="status-badge badge-expired">
                                            <i class="fa-solid fa-ban"></i> Hangus
                                        </span>
                                    @elseif($link->is_one_time)
                                        <span class="status-badge badge-onetime">
                                            <i class="fa-solid fa-fire"></i> Sekali Pakai
                                        </span>
                                    @elseif($link->expired_at)
                                        <span class="status-badge badge-active" title="Berakhir: {{ $link->expired_at->copy()->timezone($link->timezone ?: config('app.user_timezone'))->translatedFormat('d M Y, H:i') }}">
                                            <span class="pulse-dot-green"></span>
                                            <span>Sisa {{ $link->expired_at->diffForHumans(null, true) }}</span>
                                        </span>
                                    @else
                                        <span class="status-badge badge-permanent">
                                            <i class="fa-solid fa-infinity"></i> Permanen
                                        </span>
                                    @endif
                                </td>

                                <!-- QR Code Thumbnail -->
                                <td>
                                    @if($link->qr_code)
                                        <button type="button" class="btn-qr-preview" onclick="openQrModal('data:image/png;base64,{{ $link->qr_code }}', '{{ $link->code }}')" title="Pratinjau & Unduh QR Code">
                                            <img src="data:image/png;base64,{{ $link->qr_code }}" alt="QR Code" class="qr-thumb">
                                            <span>Lihat QR</span>
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <!-- Action Buttons -->
                                <td class="text-right">
                                    <div class="action-buttons">
                                        <form action="{{ route('dashboard.links.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tautan \'{{ $link->code }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-delete" title="Hapus Tautan">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="table-pagination">
                {{ $shortLinks->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3>Tidak Ada Tautan Ditemukan</h3>
                <p>
                    @if(request('search'))
                        Tidak ada tautan yang cocok dengan kata kunci pencarian "{{ request('search') }}".
                    @else
                        Anda belum memiliki tautan dalam kategori ini. Mulai buat tautan cerdas pertama Anda sekarang!
                    @endif
                </p>
                <a href="{{ route('shorten.index') }}" class="btn-create-new">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Tautan Sekarang</span>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Modal Preview QR Code -->
<div id="qr-modal" class="modal-overlay" onclick="closeQrModal(event)">
    <div class="modal-card">
        <div class="modal-header">
            <h3>QR Code Tautan</h3>
            <button type="button" class="btn-close-modal" onclick="closeQrModal(null, true)">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <img id="modal-qr-img" src="" alt="QR Code" class="modal-qr-preview">
            <p id="modal-qr-code" class="modal-code-text"></p>
            <a id="modal-download-btn" href="#" download="tautin-qr.png" class="btn-primary-auth">
                <i class="fa-solid fa-download"></i>
                <span>Unduh QR Code (PNG)</span>
            </a>
        </div>
    </div>
</div>
@endsection
