@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge">
                <i class="fa-solid fa-envelope-circle-check"></i>
            </div>
            <h2>Cek Email Kamu</h2>
            @if($user)
                <p>Kami sudah mengirim tautan verifikasi ke <strong>{{ $user->email }}</strong>. Buka tautan itu untuk mengaktifkan pembuatan tautan pintar.</p>
            @else
                <p>Kalau email ini terdaftar di taut.in, email verifikasi sudah dikirim ke alamat tersebut. Silakan cek inbox dan folder spam.</p>
            @endif
        </div>

        @if(session('status'))
            <div class="alert alert-info">
                <i class="fa-solid fa-circle-info"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="auth-form">
            <div class="form-group">
                <div class="field-hint" style="text-align:center;">
                    <i class="fa-solid fa-clock"></i>
                    Tautan verifikasi berlaku 60 menit. Kalau sudah kadaluwarsa, minta yang baru.
                </div>
            </div>

            @if($canResend)
                <form action="{{ route('verification.resend') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary-auth">
                        <span>Kirim Ulang Email Verifikasi</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            @endif

            <div class="auth-footer">
                @if($user)
                    <p>Sudah verifikasi tapi masih di sini? <a href="{{ route('dashboard') }}">Kembali ke Dasbor</a></p>
                    <form action="{{ route('logout') }}" method="POST" style="margin-top:10px;">
                        @csrf
                        <button type="submit" class="btn-toggle-password" style="width:100%;justify-content:center;">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar & Ganti Akun</span>
                        </button>
                    </form>
                @else
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
