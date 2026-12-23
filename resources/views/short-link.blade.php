@extends('mainlayout')

@section('maincontent')
<div class="generator-wrapper">
    <div class="generator-header" data-aos="fade-up">
        <span class="badge-pill">Smart Link Generator</span>
        <h1>Buat Tautan Lebih Pintar & Terukur</h1>
        <p>Buat tautan pendek dengan proteksi kata sandi opsional, masa berlaku yang dapat diatur, QR Code, dan statistik interaksi.</p>
    </div>

    <div class="generator-grid" data-aos="fade-up" data-aos-delay="100">
        <!-- Form Generator Card -->
        <div class="generator-card">
            <form id="unified-link-form" action="{{ route('shorten.store') }}" method="POST">
                @csrf

                <!-- Original URL Input -->
                <div class="form-group">
                    <label for="input-url">
                        <span>Tautan Asli</span>
                        <span class="required-star">*</span>
                    </label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-globe icon-left"></i>
                        <input type="url" id="input-url" name="input" class="form-control" placeholder="https://website-kamu.com/halaman-panjang" required autofocus>
                    </div>
                </div>

                <!-- Custom Alias / Slug (Optional) -->
                <div class="form-group">
                    <div class="label-with-hint">
                        <label for="custom_code">Kustom Nama Tautan</label>
                        <span class="optional-tag">Opsional</span>
                    </div>
                    <div class="input-group-prefix">
                        <span class="input-prefix">taut.in/</span>
                        <input type="text" id="custom_code" name="custom_code" class="form-control prefix-input" placeholder="alias-keren" maxlength="50">
                    </div>
                    <small class="field-hint">Hanya huruf, angka, tanda hubung (-), atau garis bawah (_).</small>
                </div>

                <!-- Active Duration (Dropdown) -->
                <div class="form-group">
                    <label id="duration-label">Masa Aktif Tautan</label>
                    <div class="select-wrapper">
                        <input type="hidden" name="duration" id="duration" value="permanent">
                        <details class="duration-dropdown styled-dropdown">
                            <summary class="duration-trigger" aria-labelledby="duration-label duration-value">
                                <span id="duration-value">Permanen (Tanpa Batas Waktu)</span>
                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div class="duration-menu" role="group" aria-labelledby="duration-label">
                                <button type="button" class="duration-option active" data-duration-value="permanent" aria-pressed="true">
                                    <span>Permanen (Tanpa Batas Waktu)</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="one_time" aria-pressed="false">
                                    <span>Sekali pakai (hangus setelah akses pertama)</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="1h" aria-pressed="false">
                                    <span>1 Jam</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="6h" aria-pressed="false">
                                    <span>6 Jam</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="24h" aria-pressed="false">
                                    <span>24 Jam (1 Hari)</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="7d" aria-pressed="false">
                                    <span>7 Hari (1 Minggu)</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="duration-option" data-duration-value="custom" aria-pressed="false">
                                    <span><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> Kustom Waktu</span>
                                    <i class="fa-solid fa-check duration-option-check" aria-hidden="true"></i>
                                </button>
                            </div>
                        </details>
                    </div>
                    <small class="field-hint">Pemberitahuan tautan kedaluwarsa dikirim ke email akunmu.</small>
                </div>

                <!-- Custom Expiry Datetime (Conditional) -->
                <div class="form-group hidden" id="custom-expiry-wrap">
                    <div class="label-with-hint">
                        <label for="custom_expired_at">Tanggal & Jam Kedaluwarsa</label>
                        <span class="required-star">*</span>
                    </div>
                    <div class="input-with-icon">
                        <i class="fa-regular fa-calendar-days icon-left"></i>
                        <input type="datetime-local" id="custom_expired_at" name="custom_expired_at" class="form-control">
                    </div>
                    <small class="field-hint">Waktu mengikuti zona waktu perangkatmu. Tautan akan otomatis hangus setelah waktu yang Anda tentukan lewat.</small>
                </div>

                <!-- Password Protection (Optional) -->
                <input type="hidden" id="user-timezone" name="timezone">
                <div class="form-group">
                    <div class="label-with-hint">
                        <label for="link_password">Proteksi Kata Sandi / PIN</label>
                        <span class="optional-tag">Opsional</span>
                    </div>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input type="password" id="link_password" name="password" class="form-control" placeholder="Kosongkan jika tautan dibuka bebas..." minlength="6" maxlength="64" autocomplete="new-password">
                        <button type="button" class="btn-input-eye" onclick="togglePassEye()">
                            <i id="pass-eye-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <small class="field-hint">Minimal 6 karakter. Lebih dari 5x coba salah akan mengunci tautan sementara untuk mencegah tebakan.</small>
                </div>

                <!-- Password Confirmation (hanya muncul ketika password diisi) -->
                <div class="form-group hidden" id="password-confirm-wrap">
                    <div class="label-with-hint">
                        <label for="link_password_confirmation">Ulangi Kata Sandi</label>
                        <span class="required-star">*</span>
                    </div>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fa-solid fa-shield-halved icon-left"></i>
                        <input type="password" id="link_password_confirmation" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" maxlength="64" autocomplete="new-password">
                        <button type="button" class="btn-input-eye" onclick="togglePassConfirmEye()">
                            <i id="pass-confirm-eye-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <small class="field-hint" style="color:#ef4444;">Masukkan kata sandi yang sama. Kata sandi tautan tidak dapat dipulihkan jika terlupa.</small>
                </div>

                <!-- Automatic Features Notice -->
                <div class="feature-notice-box">
                    <div class="notice-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span><strong>Enkripsi URL:</strong> URL tujuan disimpan dalam bentuk terenkripsi.</span>
                    </div>
                    <div class="notice-item">
                        <i class="fa-solid fa-qrcode"></i>
                        <span><strong>QR Code:</strong> Kode menyertakan penanda untuk statistik pemindaian.</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btn-submit-link" class="btn-primary-generate">
                    <span class="btn-text">Generate Tautan Pintar</span>
                    <i class="fa-solid fa-wand-magic-sparkles btn-icon"></i>
                    <span class="spinner-border hidden" id="btn-spinner"></span>
                </button>
            </form>
        </div>

        <!-- Result Card Preview -->
        <div class="result-card hidden" id="result-card">
            <div class="result-header">
                <div class="success-badge">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Tautan Siap Digunakan!</span>
                </div>
            </div>

            <div class="result-body">
                <!-- Shortened Link Box -->
                <div class="short-url-box">
                    <a href="#" id="result-link" target="_blank" class="short-url-text"></a>
                    <button type="button" id="btn-copy-result" class="btn-copy-action" title="Salin ke Clipboard">
                        <i class="fa-regular fa-copy"></i>
                        <span id="copy-btn-label">Salin</span>
                    </button>
                </div>

                <!-- Meta Details -->
                <div class="result-details">
                    <div class="detail-row">
                        <span class="detail-label">Masa Aktif:</span>
                        <span class="detail-value" id="result-expiry"></span>
                    </div>
                    <div class="detail-row hidden" id="result-password-row">
                        <span class="detail-label">Proteksi Sandi:</span>
                        <span class="detail-value badge-lock-active"><i class="fa-solid fa-lock"></i> Terpasang</span>
                    </div>
                </div>

                <!-- QR Code Display & Download -->
                <div class="qr-preview-area" id="qr-preview-area">
                    <img id="result-qr-img" src="" alt="QR Code Tautan" class="qr-image">
                    <button type="button" id="btn-download-qr" class="btn-download-qr">
                        <i class="fa-solid fa-download"></i>
                        <span>Unduh QR Code (PNG)</span>
                    </button>
                </div>

                <!-- Dashboard CTA -->
                <div class="result-footer">
                    <a href="{{ route('dashboard') }}" class="btn-secondary-link">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Pantau Analitik di Dasbor</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const userTimezoneInput = document.getElementById('user-timezone');
if (userTimezoneInput && typeof Intl !== 'undefined') {
    userTimezoneInput.value = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
}

function toggleCustomDuration(val) {
    const wrap = document.getElementById('custom-expiry-wrap');
    const input = document.getElementById('custom_expired_at');
    if (val === 'custom') {
        wrap.classList.remove('hidden');
        input.required = true;
    } else {
        wrap.classList.add('hidden');
        input.required = false;
    }
}

const durationInput = document.getElementById('duration');
const durationValue = document.getElementById('duration-value');
const durationDropdown = document.querySelector('.duration-dropdown');

if (durationInput && durationValue && durationDropdown) {
    durationDropdown.querySelectorAll('[data-duration-value]').forEach((option) => {
        option.addEventListener('click', () => {
            const value = option.dataset.durationValue;
            durationInput.value = value;
            durationValue.textContent = option.querySelector('span').textContent.trim();
            durationDropdown.open = false;

            durationDropdown.querySelectorAll('[data-duration-value]').forEach((item) => {
                const isSelected = item === option;
                item.classList.toggle('active', isSelected);
                item.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });

            toggleCustomDuration(value);
        });
    });
}

function togglePassEye() {
    const input = document.getElementById('link_password');
    const icon = document.getElementById('pass-eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function togglePassConfirmEye() {
    const input = document.getElementById('link_password_confirmation');
    const icon = document.getElementById('pass-confirm-eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Tampilkan kolom konfirmasi hanya saat kata sandi sudah diketik.
function syncPasswordConfirm() {
    const input = document.getElementById('link_password');
    const wrap = document.getElementById('password-confirm-wrap');
    const confirmInput = document.getElementById('link_password_confirmation');
    const hasValue = input.value.length > 0;

    wrap.classList.toggle('hidden', !hasValue);
    confirmInput.required = hasValue;
}

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('link_password');
    if (input) {
        input.addEventListener('input', syncPasswordConfirm);
        syncPasswordConfirm();
    }
});
</script>
@endsection
