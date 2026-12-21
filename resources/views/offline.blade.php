<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#16766D">
    <title>Offline — HOMEOCARE Pakistan</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #F7F5EF; color: #263632; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px; }
        .card { max-width: 440px; width: 100%; background: #fff; border-radius: 24px; padding: 36px; text-align: center; border: 1px solid rgba(18, 63, 59, 0.12); box-shadow: 0 8px 24px rgba(18, 63, 59, 0.06); }
        .badge { width: 56px; height: 56px; border-radius: 16px; background: #123F3B; color: #C5A66A; font-weight: 700; font-size: 24px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; }
        h1 { font-size: 22px; color: #123F3B; margin: 0 0 10px; }
        p { font-size: 14px; line-height: 1.6; color: #4a5955; margin: 0 0 24px; }
        button { background: #123F3B; color: #fff; border: 0; border-radius: 12px; padding: 12px 24px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #16766D; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">H</div>
        <h1>You Are Currently Offline</h1>
        <p>HOMEOCARE Pakistan requires an active internet connection for login, appointment booking, consultations, prescriptions, payments, and receipts. Private clinical and financial records are never stored offline.</p>
        <button type="button" onclick="window.location.reload()">Retry Connection</button>
    </div>
    <script>
        window.addEventListener('online', function () {
            window.location.reload();
        });
    </script>
</body>
</html>
