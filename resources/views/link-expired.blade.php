<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tautan Tidak Aktif — taut.in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            margin: 0;
        }
        .expired-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 48px 36px;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        .icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #fef2f2;
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
        }
        .expired-card h1 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #0f172a;
        }
        .expired-card p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
        }
        .btn-action:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        .footer-note {
            margin-top: 32px;
            font-size: 13px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="expired-card">
        <div class="icon-wrap">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <h1>Tautan Telah Hangus</h1>
        <p>
            {{ $message ?? 'Tautan ini memiliki batas masa aktif yang telah berakhir atau merupakan tautan sekali pakai yang sudah dibuka sebelumnya demi alasan privasi dan keamanan.' }}
        </p>

        <a href="{{ route('home') }}" class="btn-action">
            <i class="fa-solid fa-house"></i>
            <span>Kembali ke Beranda taut.in</span>
        </a>

        <div class="footer-note">
            &copy; {{ date('Y') }} <strong>taut.in</strong> &bull; Privasi & Keamanan Tanpa Kompromi
        </div>
    </div>
</body>
</html>

