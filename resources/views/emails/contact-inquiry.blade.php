<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOMEOCARE Contact Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F7F5EF; color: #263632; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; padding: 28px; border: 1px solid #d9e2df;">
        <h2 style="color: #123F3B; margin-top: 0;">New Contact Inquiry — HOMEOCARE Pakistan</h2>
        <p style="font-size: 14px; margin-bottom: 16px;">A visitor submitted a message through the HOMEOCARE Pakistan Contact Page:</p>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 18px;">
            <tr>
                <td style="padding: 8px 0; font-weight: bold; width: 120px; color: #123F3B;">Name:</td>
                <td style="padding: 8px 0;">{{ $contactMessage->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; font-weight: bold; color: #123F3B;">Email:</td>
                <td style="padding: 8px 0;">{{ $contactMessage->email }}</td>
            </tr>
            @if($contactMessage->phone)
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; color: #123F3B;">Phone:</td>
                    <td style="padding: 8px 0;">{{ $contactMessage->phone }}</td>
                </tr>
            @endif
            <tr>
                <td style="padding: 8px 0; font-weight: bold; color: #123F3B;">Subject:</td>
                <td style="padding: 8px 0;">{{ $contactMessage->subject }}</td>
            </tr>
        </table>

        <div style="background: #F7F5EF; padding: 16px; border-radius: 10px; font-size: 14px; line-height: 1.6;">
            <strong style="color: #123F3B; display: block; margin-bottom: 6px;">Message:</strong>
            {{ $contactMessage->message }}
        </div>
    </div>
</body>
</html>
