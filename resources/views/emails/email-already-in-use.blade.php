@component('emails.layout', ['title' => 'Pemberitahuan keamanan akun'])
    <p style="margin:0 0 16px;">Halo {{ $name }},</p>
    <p style="margin:0 0 16px;">Ada percobaan pendaftaran taut.in menggunakan alamat email ini.</p>
    <p style="margin:0 0 16px;">Tidak ada akun baru yang dibuat karena alamat email tersebut sudah digunakan.</p>
    <p style="margin:0 0 24px;">Jika kamu tidak mengenali aktivitas ini, sebaiknya perbarui kata sandi akunmu.</p>
    <p style="margin:0;">Regards,<br>taut.in</p>
@endcomponent
