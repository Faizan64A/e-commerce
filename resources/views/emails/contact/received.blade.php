<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We received your message</title>
</head>
<body style="margin:0;padding:0;background-color:#F3F1EC;font-family:Georgia,'Times New Roman',Times,serif;color:#141413;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F3F1EC;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;">
                    <tr>
                        <td style="padding:0 8px 18px;text-align:center;">
                            <a href="{{ $storeUrl }}" style="text-decoration:none;color:#141413;">
                                <div style="font-size:22px;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;">Revecart</div>
                                <div style="margin-top:4px;font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:0.22em;color:#B08D57;text-transform:uppercase;">Curated Store</div>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FFFFFF;border:1px solid #E7E2D8;border-radius:18px;overflow:hidden;">
                                <tr>
                                    <td style="background-color:#141413;padding:32px 28px;text-align:center;">
                                        <div style="display:inline-block;margin-bottom:12px;padding:6px 12px;border:1px solid rgba(176,141,87,0.45);border-radius:999px;font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.18em;color:#E5C99B;text-transform:uppercase;">Client care</div>
                                        <h1 style="margin:0;font-size:28px;line-height:1.25;color:#FAF9F6;">We received your message</h1>
                                        <p style="margin:12px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:#C9C4B8;">
                                            Hi {{ $inquiry->name }}, thank you for writing to Revecart. Our team will reply within 24 hours.
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:28px;font-family:Arial,Helvetica,sans-serif;">
                                        <p style="margin:0 0 8px;font-size:12px;letter-spacing:0.12em;color:#8E6F40;text-transform:uppercase;">Your message</p>
                                        <p style="margin:0 0 22px;font-size:14px;line-height:1.7;color:#4A4A46;white-space:pre-wrap;">{{ $inquiry->message }}</p>
                                        <div style="text-align:center;">
                                            <a href="{{ $storeUrl }}" style="display:inline-block;padding:13px 26px;background-color:#B08D57;color:#141413;text-decoration:none;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;">Continue shopping</a>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 12px 8px;text-align:center;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.7;color:#6E6A61;">
                            Need help sooner? WhatsApp +92 308 4290520<br>
                            &copy; {{ date('Y') }} Revecart. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
