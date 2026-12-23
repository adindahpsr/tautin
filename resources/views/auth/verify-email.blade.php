@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge">
                <i class="fa-solid fa-envelope-circle-check"></i>
            </div>
            <h2>Verifikasi Alamat Email</h2>
            @if($user)
                <p>Untuk membuat tautan, verifikasi alamat <strong>{{ $user->email }}</strong> melalui tautan yang dikirim ke email tersebut. Jika belum menerima pesan, periksa folder spam atau kirim ulang.</p>
            @else
                <p>Jika pendaftaran dapat diproses, instruksi selanjutnya akan dikirim ke alamat email yang diberikan. Silakan masuk untuk melihat status akun atau meminta pengiriman ulang.</p>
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
                    Tautan verifikasi berlaku selama 60 menit. Jika kedaluwarsa, minta tautan baru.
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
                    <p>Sudah memverifikasi email? <a href="{{ route('dashboard') }}">Kembali ke dasbor</a></p>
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
