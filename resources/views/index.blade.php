@extends('mainlayout')

@section('maincontent')

<!-- =============================================
     1. Hero Section
     ============================================= -->
<section class="hero-section" data-aos="fade-up">
    <div class="hero-container">
        <!-- New Feature Badge -->
        <div class="hero-badge-pill">
            <span class="pulse-dot"></span>
            <span>Platform Tautan Cerdas Generasi Baru</span>
            <span class="badge-accent-tag">v2.0</span>
        </div>

        <h1 class="hero-title">
            Kendali penuh atas setiap <span class="highlight-lime">tautan</span><br>
            yang Anda <span class="highlight-lilac">bagikan ke dunia.</span>
        </h1>

        <p class="hero-subtitle">
            Lebih dari sekadar pemendek URL. Lengkapi tautanmu dengan proteksi kata sandi, batas waktu kedaluwarsa otomatis, mode sekali pakai (burn-after-reading), QR Code instan, dan pelacakan analitik klik vs pemindaian QR secara real-time.
        </p>

        <!-- Fast Alias Claim Bar -->
        <div class="hero-claim-bar">
            <span class="claim-prefix">taut.in/</span>
            <input type="text" id="hero-alias-input" class="claim-input" placeholder="masukkan-alias-impianmu..." spellcheck="false">
            @auth
                <a href="{{ route('shorten.index') }}" id="hero-claim-btn" class="btn-claim-action">
                    <span>Buat Tautan</span>
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </a>
            @else
                <a href="{{ route('register') }}" id="hero-claim-btn" class="btn-claim-action">
                    <span>Mulai Gratis</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endauth
        </div>

        <!-- Trust Features Row -->
        <div class="trust-tags-row">
            <span class="trust-tag"><i class="fa-solid fa-shield-halved"></i> Enkripsi AES-256</span>
            <span class="trust-tag"><i class="fa-solid fa-lock"></i> Proteksi Sandi / PIN</span>
            <span class="trust-tag"><i class="fa-solid fa-fire"></i> Mode Sekali Pakai</span>
            <span class="trust-tag"><i class="fa-solid fa-qrcode"></i> QR Code Terintegrasi</span>
            <span class="trust-tag"><i class="fa-solid fa-envelope"></i> Notifikasi Email</span>
        </div>

        <!-- Interactive Hero Demo Card (Live Interactive Element) -->
        <div class="hero-demo-preview" data-aos="zoom-in" data-aos-delay="150">
            <div class="demo-card-frame">
                <div class="demo-card-topbar">
                    <div class="demo-dots">
                        <span class="demo-dot red"></span>
                        <span class="demo-dot yellow"></span>
                        <span class="demo-dot green"></span>
                    </div>
                    <div class="demo-address-bar">
                        <i class="fa-solid fa-lock text-success"></i>
                        <span>taut.in/preview-rahasia-bisnis</span>
                    </div>
                    <span class="demo-status-pill"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                </div>

                <div class="demo-card-body">
                    <div class="demo-meta-grid">
                        <div class="demo-meta-item">
                            <span class="meta-label">Tujuan URL Asli</span>
                            <span class="meta-val">https://internal.company.com/pitch-deck-q4-2026.pdf</span>
                        </div>
                        <div class="demo-meta-item">
                            <span class="meta-label">Proteksi Keamanan</span>
                            <span class="meta-val text-accent"><i class="fa-solid fa-key"></i> Terkunci Sandi &bull; PIN Aktif</span>
                        </div>
                    </div>

                    <div class="demo-analytics-preview">
                        <div class="demo-stat-col">
                            <span class="demo-stat-num" id="demo-counter-hits">142</span>
                            <span class="demo-stat-desc"><i class="fa-solid fa-mouse-pointer"></i> Klik Langsung</span>
                        </div>
                        <div class="demo-stat-divider"></div>
                        <div class="demo-stat-col">
                            <span class="demo-stat-num" id="demo-counter-scans">87</span>
                            <span class="demo-stat-desc"><i class="fa-solid fa-qrcode"></i> Scan Kamera QR</span>
                        </div>
                        <div class="demo-stat-divider"></div>
                        <div class="demo-stat-action">
                            <button type="button" class="btn-demo-test" id="btn-simulate-click">
                                <i class="fa-solid fa-bolt"></i> Simulasikan Klik
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     2. Stats Bar
     ============================================= -->
<section class="stats-bar-section" data-aos="fade-up">
    <div class="stats-bar-inner">
        <div class="stat-bar-item">
            <span class="stat-bar-value">100%</span>
            <span class="stat-bar-label">Gratis Tanpa Iklan</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">AES-256</span>
            <span class="stat-bar-label">Enkripsi Tingkat Militer</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">&lt; 40ms</span>
            <span class="stat-bar-label">Pengalihan Berkecepatan Tinggi</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">0 Pelacak</span>
            <span class="stat-bar-label">Privasi Terjamin Penuh</span>
        </div>
    </div>
</section>

<!-- =============================================
     3. Comprehensive Features Grid (6 Core Features)
     ============================================= -->
<section class="compact-features-section" id="fitur" data-aos="fade-up">
    <div class="section-label">Solusi Lengkap</div>
    <h2 class="section-title">Fitur lengkap untuk setiap kebutuhan tautan</h2>
    <p class="section-subtitle">Dibuat khusus untuk pengembang, profesional, pemasar, dan siapa saja yang peduli akan privasi dan performa tautan.</p>

    <div class="features-hex-grid">
        <!-- Feature 1: Password Protection -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="50">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h3>Proteksi Sandi / PIN</h3>
            <p>Kunci tautan dengan sandi. Hanya yang punya kunci yang bisa buka.</p>
        </div>

        <!-- Feature 2: One-Time Burn -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="100">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-fire"></i>
            </div>
            <h3>Sekali Pakai (Burn)</h3>
            <p>Tautan langsung hangus otomatis setelah 1 kali dibuka.</p>
        </div>

        <!-- Feature 3: Expiry Control -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="150">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-clock"></i>
            </div>
            <h3>Batas Kedaluwarsa</h3>
            <p>Atur masa aktif tautan dari hitungan jam hingga tanggal tertentu.</p>
        </div>

        <!-- Feature 4: High-Res QR Code -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="200">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h3>QR Code Otomatis</h3>
            <p>Dapatkan QR code siap scan dan unduh format PNG.</p>
        </div>

        <!-- Feature 5: Real-Time Analytics -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="250">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
            <h3>Analitik Real-Time</h3>
            <p>Pantau jumlah klik tautan dan scan QR secara terpisah.</p>
        </div>

        <!-- Feature 6: Email Notifications -->
        <div class="compact-feature-card" data-aos="fade-up" data-aos-delay="300">
            <div class="card-icon-wrap">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <h3>Notifikasi Email</h3>
            <p>Pemberitahuan instan saat tautan diakses atau kedaluwarsa.</p>
        </div>
    </div>
</section>

<!-- =============================================
     4. Comparison Section (taut.in vs Others)
     ============================================= -->
<section class="comparison-section" data-aos="fade-up">
    <div class="comparison-container">
        <div class="section-label">Mengapa taut.in?</div>
        <h2 class="section-title">Bandingkan dengan pemendek tautan biasa</h2>
        <p class="section-subtitle">Lihat mengapa pengguna beralih ke taut.in untuk keamanan dan fungsionalitas terbaik.</p>

        <div class="comparison-table-wrapper">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th class="feature-col">Fitur & Kemampuan</th>
                        <th class="competitor-col">Pemendek URL Umum</th>
                        <th class="tautin-col">
                            <span class="highlight-badge">taut.in</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="feature-cell">
                            <strong>Proteksi Kata Sandi / PIN</strong>
                            <small>Mengunci URL dengan kata sandi sebelum dibuka</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-xmark text-danger"></i> Berbayar mahal / Tidak ada</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>Gratis Selamanya</strong></td>
                    </tr>
                    <tr>
                        <td class="feature-cell">
                            <strong>Mode Sekali Pakai (One-Time Burn)</strong>
                            <small>Tautan otomatis hangus setelah pertama kali diklik</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-xmark text-danger"></i> Tidak Tersedia</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>Tersedia Bawaan</strong></td>
                    </tr>
                    <tr>
                        <td class="feature-cell">
                            <strong>Pemisahan Analitik Klik vs QR Code</strong>
                            <small>Mengetahui asal interaksi pengunjung secara akurat</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-xmark text-danger"></i> Dicampur menjadi 1 metrik</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>Terpisah Jelas</strong></td>
                    </tr>
                    <tr>
                        <td class="feature-cell">
                            <strong>Batas Waktu Kedaluwarsa Kustom</strong>
                            <small>Pilihan jam tertentu atau tanggal via kalender</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-xmark text-danger"></i> Terbatas / Paket Enterprise</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>Bebas & Presisi</strong></td>
                    </tr>
                    <tr>
                        <td class="feature-cell">
                            <strong>Notifikasi Email Saat Hangus</strong>
                            <small>Pemberitahuan otomatis ke kotak masuk</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-xmark text-danger"></i> Tidak Ada</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>Otomatis Terkirim</strong></td>
                    </tr>
                    <tr>
                        <td class="feature-cell">
                            <strong>Iklan Antara & Pelacak Pengunjung</strong>
                            <small>Kenyamanan pengunjung saat membuka tautan</small>
                        </td>
                        <td class="competitor-cell"><i class="fa-solid fa-triangle-exclamation text-warning"></i> Seringkali ada iklan lambat</td>
                        <td class="tautin-cell"><i class="fa-solid fa-circle-check text-success"></i> <strong>0 Iklan & Pengalihan Instan</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- =============================================
     5. How It Works (3 Steps)
     ============================================= -->
<section class="how-section" data-aos="fade-up">
    <div class="how-container">
        <div class="section-label">Alur Sederhana</div>
        <h2 class="section-title">Tiga langkah mudah membuat tautan cerdas</h2>
        <p class="section-subtitle">Didesain dengan antarmuka yang intuitif dan cepat digunakan tanpa perlu tutorial rumit.</p>

        <div class="how-steps">
            <div class="how-step">
                <div class="how-step-num">01</div>
                <div class="how-step-body">
                    <h3>Tempelkan URL & Atur Proteksi</h3>
                    <p>Masukkan tautan tujuan Anda. Pilih alias kustom, tentukan durasi masa aktif atau mode sekali pakai, dan pasang kata sandi jika diperlukan.</p>
                </div>
            </div>
            <div class="how-step">
                <div class="how-step-num">02</div>
                <div class="how-step-body">
                    <h3>Bagikan Link & QR Code</h3>
                    <p>Dapatkan tautan pendek taut.in dan QR Code resolusi tinggi instan. Salin dengan satu klik atau unduh gambar QR untuk media cetak.</p>
                </div>
            </div>
            <div class="how-step">
                <div class="how-step-num">03</div>
                <div class="how-step-body">
                    <h3>Pantau Performa di Dasbor</h3>
                    <p>Lihat perkembangan klik dan pemindaian secara transparan. Jika tautan kedaluwarsa, kami langsung memberi kabar lewat email Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     6. FAQ Accordion Section
     ============================================= -->
<section class="faq-section" id="faq" data-aos="fade-up">
    <div class="faq-container">
        <div class="section-label">Pusat Tanya Jawab</div>
        <h2 class="section-title">Pertanyaan yang sering diajukan</h2>
        <p class="section-subtitle">Semua yang perlu Anda ketahui tentang layanan taut.in.</p>

        <div class="faq-accordion-list">
            <!-- FAQ 1 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah taut.in benar-benar gratis digunakan?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Ya, taut.in 100% gratis untuk seluruh fitur utama termasuk pemendekan link, pembuatan QR Code, proteksi kata sandi, pengaturan masa aktif, dan analitik lengkap tanpa biaya tersembunyi.</p>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana cara kerja Tautan Sekali Pakai (One-Time Burn)?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Ketika opsi Sekali Pakai diaktifkan, tautan hanya dapat dibuka tepat satu kali. Setelah pengunjung pertama diarahkan ke URL tujuan, tautan tersebut langsung ditandai hangus (status HTTP 410) dan pemilik tautan akan menerima email konfirmasi.</p>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Apakah URL asli saya aman dan terlindungi dari kebocoran data?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Sangat aman. taut.in menggunakan enkripsi AES-256 untuk mengenkripsi URL asli Anda sebelum disimpan ke basis data kami. Data didekripsi secara aman hanya pada saat pengguna yang sah melakukan akses.</p>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana sistem membedakan antara klik biasa dan scan QR?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>QR Code yang digenerate otomatis menyematkan parameter pelacak aman saat dipindai kamera ponsel. Sistem secara akurat memisahkan statistik klik dari tautan teks dengan interaksi fisik dari pemindaian QR.</p>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Bisakah saya mengunduh rekap analitik tautan saya?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Tentu saja. Di halaman Dasbor Analitik Anda terdapat tombol "Ekspor CSV" yang langsung mengunduh seluruh data tautan, jumlah klik, scan, status masa aktif, dan tanggal pembuatan ke dalam spreadsheet Excel.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     7. High-Converting CTA Box
     ============================================= -->
<section class="simple-cta-section" data-aos="fade-up">
    <div class="simple-cta-box">
        <div class="cta-left">
            <span class="cta-tag"><i class="fa-solid fa-rocket"></i> Siap Melangkah?</span>
            <h2>Mulai amankan dan ukur tautan Anda hari ini.</h2>
            <p>Bergabunglah sekarang. Gratis, tanpa biaya bulanan, dan privasi Anda selalu terlindungi 100%.</p>
        </div>
        <div class="cta-right">
            @auth
                <a href="{{ route('shorten.index') }}" class="btn-simple-cta">
                    <span>Buka Pembuat Tautan</span>
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-simple-cta">
                    <span>Daftar Akun Gratis</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endauth
        </div>
    </div>
</section>

<script>
// Demo interactive click simulator
document.getElementById('btn-simulate-click')?.addEventListener('click', function() {
    const hitsEl = document.getElementById('demo-counter-hits');
    let currentHits = parseInt(hitsEl.innerText) || 142;
    hitsEl.innerText = currentHits + 1;
    hitsEl.classList.add('pulse-number');
    setTimeout(() => hitsEl.classList.remove('pulse-number'), 400);

    if (typeof showToast === 'function') {
        showToast("Klik pengunjung berhasil disimulasikan! (+1 Klik Langsung)", "#2563eb");
    }
});

// FAQ Accordion Toggle
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const wasOpen = item.classList.contains('active');
    
    // Close all other items
    document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('active'));
    
    if (!wasOpen) {
        item.classList.add('active');
    }
}
</script>

@endsection
