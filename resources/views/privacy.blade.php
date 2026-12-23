@extends('mainlayout')

@section('maincontent')
<main class="privacy-page-wrapper">
    <header class="privacy-page-header">
        <div class="privacy-page-kicker">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            <span>Privasi &amp; Data</span>
        </div>
        <h1>Privasi dan Data</h1>
        <p>Ringkasan data yang diproses taut.in, masa penyimpanan, dan cara menghapusnya.</p>
    </header>

    <div class="privacy-grid">
        <section class="privacy-card" aria-labelledby="privacy-data-title">
            <div class="privacy-card-heading">
                <span class="privacy-card-icon"><i class="fa-solid fa-database" aria-hidden="true"></i></span>
                <h2 id="privacy-data-title">Data yang digunakan</h2>
            </div>
            <p>Untuk menyediakan akun, taut.in menyimpan nama, alamat email, serta kata sandi dalam bentuk hash. URL tujuan tautan disimpan terenkripsi; kode tautan, masa berlaku, serta statistik klik dan scan digunakan untuk menjalankan fitur layanan.</p>
            <p>Catatan kunjungan berisi jenis kunjungan, waktu, hash IP, user agent, dan referer bila tersedia. IP mentah tidak disimpan dalam catatan kunjungan. IP pembuat tautan juga disimpan sebagai hash.</p>
        </section>

        <section class="privacy-card" aria-labelledby="privacy-retention-title">
            <div class="privacy-card-heading">
                <span class="privacy-card-icon"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                <h2 id="privacy-retention-title">Retensi dan pihak ketiga</h2>
            </div>
            <p>Catatan kunjungan dijadwalkan untuk dihapus setelah 90 hari. Penghapusan otomatis bergantung pada Laravel Scheduler yang harus aktif di lingkungan tempat aplikasi berjalan. Tautan dan statistik terkait tetap disimpan sampai tautan atau akun pemiliknya dihapus.</p>
            <p>Email verifikasi dan notifikasi diproses oleh mailer yang dikonfigurasi. Jika Cloudflare Turnstile diaktifkan, token verifikasi dan informasi permintaan dikirim ke Cloudflare untuk pemeriksaan anti-bot.</p>
            <p>Tautan tujuan dapat membawa Anda ke situs pihak ketiga. taut.in tidak mengendalikan kebijakan privasi atau konten situs tujuan tersebut.</p>
        </section>

        <section class="privacy-card privacy-card-delete" aria-labelledby="privacy-delete-title">
            <div class="privacy-card-heading">
                <span class="privacy-card-icon"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></span>
                <h2 id="privacy-delete-title">Hapus data</h2>
            </div>
            <p>Anda dapat menghapus satu tautan dari Dasbor, atau menghapus akun dari halaman Profil. Penghapusan akun memerlukan kata sandi saat ini dan menghapus tautan serta catatan kunjungan yang terkait.</p>
            <p>Jika akun tidak dapat diakses, hubungi pengelola layanan sebelum aplikasi dipublikasikan dan lengkapi halaman ini dengan alamat kontak resmi.</p>
        </section>
    </div>
</main>
@endsection
