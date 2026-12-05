<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Revecart</title>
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
                                    <td style="background-color:#141413;padding:36px 28px;text-align:center;">
                                        <div style="display:inline-block;margin-bottom:12px;padding:6px 12px;border:1px solid rgba(176,141,87,0.45);border-radius:999px;font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.18em;color:#E5C99B;text-transform:uppercase;">Welcome</div>
                                        <h1 style="margin:0;font-size:30px;line-height:1.25;color:#FAF9F6;">Welcome, {{ $firstName }}.</h1>
                                        <p style="margin:14px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.7;color:#C9C4B8;">
                                            Thanks for joining Revecart. Your account is ready — shop, save an address, and follow your orders from one place.
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:28px;font-family:Arial,Helvetica,sans-serif;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:22px;">
                                            <tr>
                                                <td style="padding:14px 16px;background-color:#FAF9F6;border-radius:14px 14px 0 0;border:1px solid #EDE8DE;border-bottom:0;">
                                                    <div style="font-size:13px;font-weight:700;color:#141413;">Faster checkout</div>
                                                    <div style="margin-top:4px;font-size:12px;line-height:1.6;color:#6E6A61;">Save an address once and skip the details next time.</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 16px;background-color:#FAF9F6;border-left:1px solid #EDE8DE;border-right:1px solid #EDE8DE;">
                                                    <div style="font-size:13px;font-weight:700;color:#141413;">Nationwide delivery</div>
                                                    <div style="margin-top:4px;font-size:12px;line-height:1.6;color:#6E6A61;">Cash on delivery across Pakistan, with updates in your inbox.</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 16px;background-color:#FAF9F6;border-radius:0 0 14px 14px;border:1px solid #EDE8DE;border-top:0;">
                                                    <div style="font-size:13px;font-weight:700;color:#141413;">Live order updates</div>
                                                    <div style="margin-top:4px;font-size:12px;line-height:1.6;color:#6E6A61;">We email you as soon as an order is confirmed or shipped.</div>
                                                </td>
                                            </tr>
                                        </table>
                                        <div style="text-align:center;">
                                            <a href="{{ $shopUrl }}" style="display:inline-block;padding:13px 26px;background-color:#B08D57;color:#141413;text-decoration:none;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;">Start shopping</a>
                                        </div>
                                        <p style="margin:16px 0 0;text-align:center;font-size:12px;line-height:1.7;color:#6E6A61;">
                                            Or open your
                                            <a href="{{ $favoritesUrl }}" style="color:#8E6F40;text-decoration:none;">wishlist</a>
                                            and
                                            <a href="{{ $ordersUrl }}" style="color:#8E6F40;text-decoration:none;">orders</a>.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 12px 8px;text-align:center;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.7;color:#6E6A61;">
                            Need help? Write to
                            <a href="mailto:support@revecart.com" style="color:#8E6F40;text-decoration:none;">support@revecart.com</a>
                            or WhatsApp +92 308 4290520.<br>
                            &copy; {{ date('Y') }} Revecart. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
