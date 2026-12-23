@extends('mainlayout')

@section('maincontent')
<div class="profile-page-wrapper profile-settings-page">
    <div class="profile-header">
        <div class="header-titles">
            <h1>Kelola Profil Akun</h1>
            <p>Kelola informasi profil, kata sandi, dan akun Anda.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert-box-danger">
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

    <div class="profile-settings-layout">
        <nav class="profile-settings-nav" aria-label="Pengaturan profil">
            <a id="profile-section-link-profile"
               data-profile-section="profile"
               class="profile-settings-link {{ $activeSection === 'profile' ? 'active' : '' }}"
               href="{{ route('profile', ['section' => 'profile']) }}"
               @if ($activeSection === 'profile') aria-current="page" @endif>
                Informasi profil
            </a>
            <a id="profile-section-link-password"
               data-profile-section="password"
               class="profile-settings-link {{ $activeSection === 'password' ? 'active' : '' }}"
               href="{{ route('profile', ['section' => 'password']) }}"
               @if ($activeSection === 'password') aria-current="page" @endif>
                Kata sandi
            </a>
            <a id="profile-section-link-delete"
               data-profile-section="delete"
               class="profile-settings-link profile-settings-link-danger {{ $activeSection === 'delete' ? 'active' : '' }}"
               href="{{ route('profile', ['section' => 'delete']) }}"
               @if ($activeSection === 'delete') aria-current="page" @endif>
                Hapus akun
            </a>
        </nav>

        <div class="profile-settings-content">
            <section id="profile-section-profile" class="profile-card profile-panel" aria-labelledby="profile-section-link-profile" @if ($activeSection !== 'profile') hidden @endif>
                <div class="profile-panel-heading">
                    <div>
                        <h2>Informasi profil</h2>
                        <p>Nama dan email yang digunakan pada akun Anda.</p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="profile_section" value="profile">

                    <div class="form-group-custom">
                        <label for="name" class="custom-label">Nama lengkap</label>
                        <input type="text" id="name" name="name" class="custom-input" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    </div>

                    <div class="form-group-custom">
                        <label for="email" class="custom-label">Alamat email</label>
                        <input type="email" id="email" name="email" class="custom-input" value="{{ old('email', $user->email) }}" required autocomplete="email">
                        <small class="field-hint">Email ini digunakan untuk masuk dan menerima notifikasi akun.</small>
                    </div>

                    <div class="form-actions-bar">
                        <button type="submit" class="btn-save-primary">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </section>

            <section id="profile-section-password" class="profile-card profile-panel" aria-labelledby="profile-section-link-password" @if ($activeSection !== 'password') hidden @endif>
                <div class="profile-panel-heading">
                    <div>
                        <h2>Ganti kata sandi</h2>
                        <p>Pilih kata sandi baru yang belum pernah Anda gunakan sebelumnya.</p>
                    </div>
                </div>

                <form action="{{ route('profile.password') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="profile_section" value="password">

                    <div class="form-group-custom">
                        <label for="current_password" class="custom-label">Kata sandi saat ini</label>
                        <input type="password" id="current_password" name="current_password" class="custom-input" required autocomplete="current-password">
                    </div>

                    <div class="form-group-custom">
                        <label for="new_password" class="custom-label">Kata sandi baru</label>
                        <input type="password" id="new_password" name="password" class="custom-input" required autocomplete="new-password">
                    </div>

                    <div class="form-group-custom">
                        <label for="password_confirmation" class="custom-label">Ulangi kata sandi baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="custom-input" required autocomplete="new-password">
                    </div>

                    <div class="form-actions-bar">
                        <button type="submit" class="btn-save-security">
                            Perbarui kata sandi
                        </button>
                    </div>
                </form>
            </section>

            <section id="profile-section-delete" class="profile-card profile-card-danger profile-panel" aria-labelledby="profile-section-link-delete" @if ($activeSection !== 'delete') hidden @endif>
                <div class="profile-panel-heading">
                    <div>
                        <h2>Hapus akun</h2>
                        <p>Penghapusan akun bersifat permanen. Tautan dan data kunjungan Anda juga akan dihapus.</p>
                    </div>
                </div>

                <form action="{{ route('profile.destroy') }}" method="POST" class="profile-form"
                      onsubmit="return confirm('Hapus akun dan seluruh tautan Anda secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="profile_section" value="delete">

                    <div class="form-group-custom">
                        <label for="delete_account_password" class="custom-label">Konfirmasi dengan kata sandi</label>
                        <input type="password" id="delete_account_password" name="password" class="custom-input" required autocomplete="current-password">
                    </div>

                    <div class="form-actions-bar">
                        <button type="submit" class="btn-action-delete">
                            Hapus akun secara permanen
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
