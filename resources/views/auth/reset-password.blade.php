@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge"><i class="fa-solid fa-key"></i></div>
            <h2>Atur Ulang Kata Sandi</h2>
            <p>Buat kata sandi baru minimal 8 karakter.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope icon-left"></i>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi Baru</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-key icon-left"></i>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-key icon-left"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn-primary-auth">
                <span>Simpan Kata Sandi Baru</span>
                <i class="fa-solid fa-check"></i>
            </button>
        </form>
    </div>
</div>
@endsection
