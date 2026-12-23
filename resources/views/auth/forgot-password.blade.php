@extends('mainlayout')

@section('maincontent')
<div class="auth-wrapper" data-aos="fade-up">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon-badge"><i class="fa-solid fa-envelope"></i></div>
            <h2>Lupa Kata Sandi</h2>
            <p>Masukkan email akunmu. Jika terdaftar, kami akan mengirim tautan reset yang berlaku 60 menit. Jika meminta tautan lagi, gunakan email terbaru karena tautan sebelumnya tidak berlaku.</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope icon-left"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="kamu@domain.com" required autofocus>
                </div>
            </div>

            <button type="submit" class="btn-primary-auth">
                <span>Kirim Tautan Reset</span>
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>

        <div class="auth-footer"><p><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p></div>
    </div>
</div>
@endsection
