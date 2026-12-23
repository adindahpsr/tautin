@component('emails.layout', ['title' => 'Verifikasi alamat email'])
    <p style="margin:0 0 16px;">Halo {{ $name }},</p>
    <p style="margin:0 0 20px;">Terima kasih sudah mendaftar di taut.in. Verifikasi alamat emailmu untuk mulai menggunakan akun.</p>
    <p style="margin:0 0 20px;">
        <a href="{{ $url }}" style="display:inline-block;padding:11px 16px;border-radius:4px;background-color:#2563eb;color:#ffffff;font-weight:600;text-decoration:none;">Verifikasi email</a>
    </p>
    <p style="margin:0 0 12px;">Tautan ini berlaku selama 60 menit.</p>
    <p style="margin:0;color:#6b7280;font-size:13px;">Jika kamu tidak merasa mendaftar di taut.in, abaikan email ini.</p>
@endcomponent
