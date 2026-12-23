@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2>Selamat Datang Kembali</h2>
            <p>Masuk ke akun <strong>taut.in</strong> untuk mengelola tautan dan melihat analitikmu.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" data-aos="shake">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope icon-left"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="kamu@domain.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-key icon-left"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('password')">
                        <i class="fa-regular fa-eye" id="password-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-row-remember">
                <label class="custom-checkbox">
                    <input type="checkbox" name="remember" value="1">
                    <span class="checkmark"></span>
                    <span>Ingat saya di perangkat ini</span>
                </label>
                <a class="forgot-password-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn-primary-auth">
                <span>Masuk Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="auth-footer">
            <p>Belum memiliki akun? <a href="{{ route('register') }}">Daftar Gratis</a></p>
        </div>
    </div>
</div>
@endsection

