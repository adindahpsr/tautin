    </main>

    <!-- =============================================
         Footer — Enterprise SaaS Standard
         ============================================= -->
    <footer class="app-footer">
        <div class="footer-inner">

            <!-- Top Section: Multi-Column Grid -->
            <div class="footer-top">
                <!-- Brand Column -->
                <div class="footer-col footer-col-brand">
                    <a href="{{ route('home') }}" class="brand-logo footer-brand">
                        <div class="logo-mark">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </svg>
                        </div>
                        <div class="logo-text-group">
                            <span class="logo-text">taut<span class="logo-dot">.</span>in</span>
                        </div>
                    </a>
                    <p class="footer-tagline">
                        Aplikasi untuk membuat dan mengelola tautan pendek, masa berlaku, proteksi kata sandi, serta statistik interaksi.
                    </p>

                    <div class="footer-security-tags">
                        <span class="footer-sec-tag"><i class="fa-solid fa-shield-halved"></i> URL tujuan terenkripsi</span>
                        <span class="footer-sec-tag"><i class="fa-solid fa-user-shield"></i> Proteksi kata sandi</span>
                    </div>
                </div>

                <!-- Column 2: Navigasi Cepat -->
                <div class="footer-col">
                    <h4 class="footer-col-title">Navigasi Utama</h4>
                    <ul class="footer-col-links">
                        <li><a href="{{ route('home') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Beranda</a></li>
                        @auth
                            <li><a href="{{ route('shorten.index') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Buat Tautan Baru</a></li>
                            <li><a href="{{ route('dashboard') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Dasbor Analitik</a></li>
                            <li><a href="{{ route('profile') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Kelola Profil & Sandi</a></li>
                        @else
                            <li><a href="{{ route('login') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Pendaftaran Akun</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Column 3: Fitur Unggulan -->
                <div class="footer-col">
                    <h4 class="footer-col-title">Fitur & Solusi</h4>
                    <ul class="footer-col-links">
                        <li><a href="{{ route('home') }}#fitur"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Proteksi Sandi / PIN</a></li>
                        <li><a href="{{ route('home') }}#fitur"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Mode Sekali Pakai (One-Time)</a></li>
                        <li><a href="{{ route('home') }}#fitur"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Batas Waktu & Kustom Jam</a></li>
                        <li><a href="{{ route('home') }}#fitur"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Pembuat QR Code</a></li>
                        <li><a href="{{ route('home') }}#fitur"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Notifikasi email dengan SMTP</a></li>
                    </ul>
                </div>

                <!-- Column 4: Keamanan & Legal -->
                <div class="footer-col">
                    <h4 class="footer-col-title">Keamanan & Bantuan</h4>
                    <ul class="footer-col-links">
                        <li><a href="{{ route('privacy') }}"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Privasi & Data</a></li>
                        <li><a href="{{ route('home') }}#faq"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Pertanyaan Umum (FAQ)</a></li>
                        <li><a href="{{ route('home') }}#solusi-lengkap"><i class="fa-solid fa-chevron-right footer-icon-link"></i> Fitur aplikasi</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Sub-Bar -->
            <div class="footer-bottom">
                <div class="footer-copy-left">
                    <span>&copy; {{ date('Y') }} <strong>taut.in</strong>. Seluruh hak cipta dilindungi.</span>
                </div>
                <div class="footer-copy-right">
                    <span class="footer-made-badge">
                        <i class="fa-solid fa-link"></i> taut.in &bull; Indonesia
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Library Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('assets/script.js') }}?v={{ time() }}"></script>

    <!-- Session Flash Notifications -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            AOS.init({
                once: true,
                duration: 550,
                easing: 'ease-out'
            });

            @if(session('success'))
                showToast("{{ session('success') }}", "#16a34a");
            @endif
            @if(session('error'))
                showToast("{{ session('error') }}", "#dc2626");
            @endif
            @if(session('info'))
                showToast("{{ session('info') }}", "#2563eb");
            @endif
        });
    </script>
</body>
</html>
