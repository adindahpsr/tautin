@extends('mainlayout')

@section('maincontent')

<!-- =============================================
     1. Hero Section
     ============================================= -->
<section class="hero-section" data-aos="fade-up">
    <div class="hero-container">
        <!-- New Feature Badge -->
        <div class="hero-badge-pill">
            <i class="fa-solid fa-link"></i>
            <span>Pemendek tautan</span>
        </div>

        <h1 class="hero-title">
            Buat dan kelola <span class="highlight-lime">tautan</span><br>
            sesuai kebutuhan.
        </h1>

        <p class="hero-subtitle">
            Buat tautan pendek, atur masa aktif atau kata sandi, lalu lihat jumlah klik dan pemindaian QR.
        </p>

        <div class="hero-primary-action">
            @auth
                @if(Auth::user()->hasVerifiedEmail())
                    <a href="{{ route('shorten.index') }}" id="hero-claim-btn" class="btn-claim-action">
                        <span>Buat Tautan</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('verification.notice') }}" id="hero-claim-btn" class="btn-claim-action">
                        <span>Verifikasi Email</span>
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" id="hero-claim-btn" class="btn-claim-action">
                    <span>Buat Akun</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endauth
        </div>

        <!-- Trust Features Row -->
        <div class="trust-tags-row" id="fitur">
            <span class="trust-tag"><i class="fa-solid fa-shield-halved"></i> URL terenkripsi</span>
            <span class="trust-tag"><i class="fa-solid fa-lock"></i> Kata sandi opsional</span>
            <span class="trust-tag"><i class="fa-solid fa-fire"></i> Sekali pakai</span>
            <span class="trust-tag"><i class="fa-solid fa-qrcode"></i> QR Code</span>
            <span class="trust-tag"><i class="fa-solid fa-envelope"></i> Notifikasi email</span>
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
                    <span class="demo-status-pill"><i class="fa-solid fa-circle-info"></i> Contoh</span>
                </div>

                <div class="demo-card-body">
                    <div class="demo-meta-grid">
                        <div class="demo-meta-item">
                            <span class="meta-label">Tujuan URL Asli</span>
                            <span class="meta-val">https://example.com/dokumen</span>
                        </div>
                        <div class="demo-meta-item">
                            <span class="meta-label">Proteksi Keamanan</span>
                            <span class="meta-val text-accent"><i class="fa-solid fa-key"></i> Terkunci Sandi &bull; PIN Aktif</span>
                        </div>
                    </div>

                    <div class="demo-analytics-preview">
                        <div class="demo-stat-col">
                            <span class="demo-stat-num" id="demo-counter-hits">142</span>
                            <span class="demo-stat-desc"><i class="fa-solid fa-mouse-pointer"></i> Contoh klik</span>
                        </div>
                        <div class="demo-stat-divider"></div>
                        <div class="demo-stat-col">
                            <span class="demo-stat-num" id="demo-counter-scans">87</span>
                            <span class="demo-stat-desc"><i class="fa-solid fa-qrcode"></i> Contoh scan QR</span>
                        </div>
                        <div class="demo-stat-divider"></div>
                        <div class="demo-stat-action">
                            <button type="button" class="btn-demo-test" id="btn-simulate-click">
                                <i class="fa-solid fa-bolt"></i> Simulasi klik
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
            <span class="stat-bar-value">AES-256</span>
            <span class="stat-bar-label">Enkripsi URL tujuan</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">Sekali pakai</span>
            <span class="stat-bar-label">Opsi masa berlaku</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">Klik &amp; QR</span>
            <span class="stat-bar-label">Statistik interaksi terpisah</span>
        </div>
        <div class="stat-bar-divider"></div>
        <div class="stat-bar-item">
            <span class="stat-bar-value">Email</span>
            <span class="stat-bar-label">Notifikasi dengan SMTP</span>
        </div>
    </div>
</section>

<!-- =============================================
     3. How It Works (3 Steps)
     ============================================= -->
<section class="how-section" id="solusi-lengkap" data-aos="fade-up">
    <div class="how-container">
        <div class="section-label">Solusi Lengkap</div>
        <h2 class="section-title">Tiga langkah mudah membuat tautan cerdas</h2>
        <p class="section-subtitle">Ikuti langkah berikut untuk membuat dan mengelola tautan.</p>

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
                    <p>Tautan pendek dan QR Code ditampilkan setelah proses pembuatan selesai.</p>
                </div>
            </div>
            <div class="how-step">
                <div class="how-step-num">03</div>
                <div class="how-step-body">
                    <h3>Pantau Performa di Dasbor</h3>
                    <p>Lihat jumlah klik dan pemindaian QR di dasbor. Pemberitahuan tautan kedaluwarsa dikirim ke email akunmu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     4. FAQ Accordion Section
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
                    <span>Bagaimana cara mengaktifkan akun?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Setelah mendaftar, buka email verifikasi dari taut.in. Jika belum terlihat, periksa folder Spam atau pilih Kirim Ulang di halaman verifikasi.</p>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Apa arti tautan sekali pakai?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Tautan hanya dapat dibuka satu kali. Setelah dibuka, tautan hangus dan tidak dapat digunakan lagi. Pemberitahuan dikirim ke email akun pembuat tautan.</p>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana alamat tujuan tautan disimpan?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Alamat asli disimpan dalam format yang tidak langsung terbaca. Saat tautan dibuka, aplikasi menggunakan alamat itu untuk mengarahkan pengunjung.</p>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Apa bedanya klik dan pindai QR?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Kunjungan melalui tautan pendek dihitung sebagai klik. Kunjungan melalui QR Code yang dibuat aplikasi dihitung sebagai pindai QR.</p>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="faq-item">
                <button type="button" class="faq-question" onclick="toggleFaq(this)">
                    <span>Bagaimana cara mengunduh laporan tautan?</span>
                    <i class="fa-solid fa-chevron-down faq-arrow"></i>
                </button>
                <div class="faq-answer">
                    <p>Buka Dasbor lalu pilih Ekspor CSV. File laporan dapat dibuka dengan Microsoft Excel atau aplikasi spreadsheet lainnya.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     6. CTA Section
     ============================================= -->
<section class="simple-cta-section" data-aos="fade-up">
    <div class="simple-cta-box">
        <div class="cta-left">
            <span class="cta-tag"><i class="fa-solid fa-rocket"></i> Siap Melangkah?</span>
            <h2>Kelola tautan dalam satu dasbor.</h2>
            <p>Buat akun, verifikasi alamat email, lalu atur tautan dan statistik interaksinya.</p>
        </div>
        <div class="cta-right">
            @auth
                @if(Auth::user()->hasVerifiedEmail())
                    <a href="{{ route('shorten.index') }}" class="btn-simple-cta">
                        <span>Buka Pembuat Tautan</span>
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </a>
                @else
                    <a href="{{ route('verification.notice') }}" class="btn-simple-cta">
                        <span>Verifikasi Email</span>
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn-simple-cta">
                    <span>Buat Akun</span>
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
        showToast("Simulasi klik diperbarui.", "#2563eb");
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
