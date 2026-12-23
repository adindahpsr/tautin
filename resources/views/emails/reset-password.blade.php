@component('emails.layout', ['title' => 'Atur ulang kata sandi'])
    <p style="margin:0 0 16px;">Halo,</p>
    <p style="margin:0 0 20px;">Kami menerima permintaan untuk mengatur ulang kata sandi akun taut.in kamu.</p>
    <p style="margin:0 0 20px;">
        <a href="{{ $url }}" style="display:inline-block;padding:11px 16px;border-radius:4px;background-color:#2563eb;color:#ffffff;font-weight:600;text-decoration:none;">Atur ulang kata sandi</a>
    </p>
    <p style="margin:0 0 12px;">Tautan ini berlaku selama {{ $expire }} menit.</p>
    <p style="margin:0;color:#6b7280;font-size:13px;">Jika kamu tidak meminta pengaturan ulang, abaikan email ini. Kata sandimu tidak akan berubah.</p>
@endcomponent
