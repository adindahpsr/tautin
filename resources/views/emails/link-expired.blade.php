<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tautan Telah Hangus</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 24px;
            color: #1e293b;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            padding: 32px 28px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .content {
            padding: 32px 28px;
        }
        .badge-alert {
            display: inline-block;
            background-color: #fee2e2;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 9999px;
            margin-bottom: 16px;
        }
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-label {
            color: #64748b;
        }
        .info-val {
            font-weight: 600;
            color: #0f172a;
            word-break: break-all;
        }
        .stats-grid {
            display: flex;
            gap: 12px;
            margin: 20px 0;
        }
        .stat-box {
            flex: 1;
            background: #f1f5f9;
            padding: 14px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-number {
            font-size: 22px;
            font-weight: 700;
            color: #2563eb;
            margin-top: 4px;
        }
        .stat-title {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
        }
        .cta-btn {
            display: inline-block;
            background: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 10px;
            text-align: center;
            margin-top: 10px;
        }
        .footer {
            padding: 20px 28px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>taut.in</h1>
            <p style="margin: 6px 0 0 0; opacity: 0.9; font-size: 14px;">Notifikasi Masa Aktif Tautan</p>
        </div>

        <div class="content">
            <span class="badge-alert">⚠️ Tautan Kedaluwarsa / Hangus</span>
            <h2 style="font-size: 19px; margin-top: 0; color: #0f172a;">Halo, {{ $shortLink->user ? $shortLink->user->name : 'Pengguna taut.in' }}!</h2>
            <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                Tautan pendek dengan kode <strong>{{ $shortLink->code }}</strong> yang kamu buat di <strong>taut.in</strong> saat ini sudah tidak aktif lagi.
            </p>

            <div class="info-card">
                <div class="info-row">
                    <span class="info-label">Kode Tautan:</span>
                    <span class="info-val">{{ $shortLink->code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alasan:</span>
                    <span class="info-val">{{ $reason }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipe Tautan:</span>
                    <span class="info-val">{{ $shortLink->is_one_time ? 'Sekali Pakai (One-Time Burn)' : 'Berjangka Waktu' }}</span>
                </div>
            </div>

            <p style="font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px;">Ringkasan Analitik Sebelum Hangus:</p>
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-title">Total Klik</div>
                    <div class="stat-number">{{ $shortLink->hits }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-title">Scan QR Code</div>
                    <div class="stat-number">{{ $shortLink->scans }}</div>
                </div>
            </div>

            <p style="font-size: 13px; color: #64748b; line-height: 1.5;">
                Tautan ini sekarang sudah terkunci dan tidak dapat diakses lagi oleh publik demi keamanan dan privasi.
            </p>

            <div style="text-align: center; margin-top: 24px;">
                <a href="{{ url('/dashboard') }}" class="cta-btn">Buka Dasbor Analitik</a>
            </div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} taut.in. Semua hak cipta dilindungi. Privasi & Keamanan adalah prioritas kami.
        </div>
    </div>
</body>
</html>

