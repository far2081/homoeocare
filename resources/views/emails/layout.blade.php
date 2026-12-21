<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'HOMEOCARE Pakistan' }}</title>
</head>
<body style="margin:0; padding:0; background-color:#F7F5EF; font-family: Arial, Helvetica, sans-serif; color:#263632;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F7F5EF; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; background-color:#FFFFFF; border-radius:16px; overflow:hidden; border:1px solid #e2dfd5;">
                    <tr>
                        <td style="background-color:#123F3B; padding:24px 28px; text-align:left;">
                            <div style="font-size:20px; font-weight:700; color:#FFFFFF; letter-spacing:0.3px;">HOMEOCARE Pakistan</div>
                            <div style="font-size:11px; font-weight:600; color:#C5A66A; text-transform:uppercase; letter-spacing:1.4px; margin-top:4px;">Find. Connect. Care.</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; font-size:14px; line-height:1.65; color:#263632;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#F7F5EF; padding:18px 28px; font-size:12px; color:#5a6965; border-top:1px solid #e2dfd5;">
                            &copy; {{ date('Y') }} HOMEOCARE Pakistan &bull; Pakistan's Homeopathic Healthcare Network
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
