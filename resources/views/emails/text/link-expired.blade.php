Tautanmu sudah tidak aktif

Halo {{ $shortLink->user ? $shortLink->user->name : 'Pengguna taut.in' }},

Tautan {{ $shortLink->code }} sudah tidak bisa digunakan lagi.

Ringkasan:
- Kode tautan: {{ $shortLink->code }}
- Alasan: {{ $reason }}
- Tipe tautan: {{ $shortLink->is_one_time ? 'Sekali pakai' : 'Berjangka waktu' }}
- Total klik: {{ $shortLink->hits }}
- Scan QR Code: {{ $shortLink->scans }}

Buka dasbor analitik: {{ url('/dashboard') }}

Regards,
taut.in
