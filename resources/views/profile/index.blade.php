@extends('mainlayout')

@section('maincontent')
<div class="profile-page-wrapper">
    <!-- Header Page -->
    <div class="profile-header" data-aos="fade-up">
        <div class="header-titles">
            <h1>Kelola Profil Akun</h1>
            <p>Perbarui identitas profil dan jaga keamanan akun taut.in Anda.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('dashboard') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Dasbor</span>
            </a>
        </div>
    </div>

    <!-- Alert / Validation Feedback -->
    @if ($errors->any())
        <div class="alert-box-danger" data-aos="fade-up">
            <div class="alert-icon">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="alert-content">
                <strong>Terjadi kesalahan saat menyimpan data:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="profile-grid" data-aos="fade-up" data-aos-delay="100">
        <!-- Card 1: Informasi Profil -->
        <div class="profile-card">
            <div class="card-header-styled">
                <div class="icon-avatar-badge">
                    <span class="user-large-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <div>
                    <h3>Informasi Pribadi</h3>
                    <p>Ubah nama lengkap dan alamat email utama Anda.</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group-custom">
                    <label for="name" class="custom-label">Nama Lengkap</label>
                    <div class="input-wrap-icon">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" id="name" name="name" class="custom-input" value="{{ old('name', $user->name) }}" required placeholder="Nama Anda...">
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="email" class="custom-label">Alamat Email</label>
                    <div class="input-wrap-icon">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email" class="custom-input" value="{{ old('email', $user->email) }}" required placeholder="email@domain.com">
                    </div>
                    <small class="field-hint">Email ini digunakan untuk notifikasi saat tautan Anda kedaluwarsa.</small>
                </div>

                <div class="form-actions-bar">
                    <button type="submit" class="btn-save-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Card 2: Keamanan / Ganti Password -->
        <div class="profile-card">
            <div class="card-header-styled">
                <div class="icon-lock-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h3>Ganti Kata Sandi</h3>
                    <p>Pastikan menggunakan kata sandi yang kuat dan aman.</p>
                </div>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group-custom">
                    <label for="current_password" class="custom-label">Kata Sandi Saat Ini</label>
                    <div class="input-wrap-icon">
                        <i class="fa-solid fa-key"></i>
                        <input type="password" id="current_password" name="current_password" class="custom-input" required placeholder="Masukkan kata sandi lama...">
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="new_password" class="custom-label">Kata Sandi Baru</label>
                    <div class="input-wrap-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="new_password" name="password" class="custom-input" required placeholder="Minimal 8 karakter...">
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="password_confirmation" class="custom-label">Konfirmasi Kata Sandi Baru</label>
                    <div class="input-wrap-icon">
                        <i class="fa-solid fa-lock-open"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="custom-input" required placeholder="Ulangi kata sandi baru...">
                    </div>
                </div>

                <div class="form-actions-bar">
                    <button type="submit" class="btn-save-security">
                        <i class="fa-solid fa-key"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
