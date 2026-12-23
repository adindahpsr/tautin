@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2>Buat Akun taut.in</h2>
            <p>Buat akun untuk mengelola tautan dan melihat statistik interaksi. Verifikasi alamat email diperlukan sebelum tautan dapat dibuat.</p>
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

        <form action="{{ route('register.post') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-user icon-left"></i>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama kamu" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope icon-left"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="kamu@domain.com" required>
                </div>
                <small class="field-hint">Alamat email digunakan untuk verifikasi akun dan notifikasi tautan.</small>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock icon-left"></i>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('password')">
                        <i class="fa-regular fa-eye" id="password-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-shield-halved icon-left"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>
            </div>

            {{-- Honeypot anti-bot: disembunyikan dari manusia, tapi bot tetap mengisinya. --}}
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
            </div>

            @if(\App\Support\Turnstile::isEnabled())
                <div class="form-group">
                    <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                </div>
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
            @endif

            <button type="submit" class="btn-primary-auth">
                <span>Daftar Akun Baru</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection

