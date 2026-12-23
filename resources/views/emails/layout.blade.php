<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f7fb;color:#1f2937;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;background-color:#f5f7fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;border-collapse:collapse;background-color:#ffffff;">
                    <tr>
                        <td style="border-top:4px solid #2563eb;padding:26px 36px 0;">
                            <div style="color:#111827;font-size:23px;font-weight:700;letter-spacing:-0.5px;">taut.in</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 36px 32px;font-size:15px;line-height:1.65;">
                            <h1 style="margin:0 0 20px;color:#111827;font-size:21px;font-weight:600;line-height:1.35;">
                                @if (!empty($warning))
                                    <span style="display:inline-block;width:22px;height:22px;border-radius:50%;background-color:#fef3c7;color:#d97706;text-align:center;font-size:16px;line-height:22px;vertical-align:1px;">!</span>&nbsp;
                                @endif
                                {{ $title }}
                            </h1>
                            {{ $slot }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border-top:1px solid #e5e7eb;padding:18px 36px;color:#6b7280;font-size:12px;line-height:1.5;">
                            Email otomatis dari taut.in. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
