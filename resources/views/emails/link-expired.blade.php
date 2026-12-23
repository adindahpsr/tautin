@component('emails.layout', ['title' => 'Tautanmu sudah tidak aktif', 'warning' => true])
    <p style="margin:0 0 16px;">Halo {{ $shortLink->user ? $shortLink->user->name : 'Pengguna taut.in' }},</p>
    <p style="margin:0 0 16px;">Tautan <strong>{{ $shortLink->code }}</strong> sudah tidak bisa digunakan lagi. Berikut ringkasannya:</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 22px;border:1px solid #e5e7eb;border-collapse:separate;border-spacing:0;border-radius:5px;background-color:#f9fafb;">
        <tr>
            <td width="34%" style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#6b7280;vertical-align:top;">Kode tautan</td>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#1f2937;vertical-align:top;"><strong>{{ $shortLink->code }}</strong></td>
        </tr>
        <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#6b7280;vertical-align:top;">Alasan</td>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#1f2937;vertical-align:top;">{{ $reason }}</td>
        </tr>
        <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#6b7280;vertical-align:top;">Tipe tautan</td>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#1f2937;vertical-align:top;">{{ $shortLink->is_one_time ? 'Sekali pakai' : 'Berjangka waktu' }}</td>
        </tr>
        <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#6b7280;vertical-align:top;">Total klik</td>
            <td style="padding:10px 12px;border-bottom:1px solid #e5e7eb;color:#1f2937;vertical-align:top;">{{ $shortLink->hits }}</td>
        </tr>
        <tr>
            <td style="padding:10px 12px;color:#6b7280;vertical-align:top;">Scan QR Code</td>
            <td style="padding:10px 12px;color:#1f2937;vertical-align:top;">{{ $shortLink->scans }}</td>
        </tr>
    </table>
    <p style="margin:0 0 20px;">Kamu bisa melihat tautan lainnya di dasbor.</p>
    <p style="margin:0 0 24px;">
        <a href="{{ url('/dashboard') }}" style="display:inline-block;padding:11px 16px;border-radius:4px;background-color:#2563eb;color:#ffffff;font-weight:600;text-decoration:none;">Buka dasbor analitik</a>
    </p>
    <p style="margin:0;">Regards,<br>taut.in</p>
@endcomponent
