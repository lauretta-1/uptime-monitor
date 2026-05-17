<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Site Recovered</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: #fff; border-left: 4px solid #38c172; padding: 24px; border-radius: 4px; max-width: 600px; margin: auto; }
        h2 { color: #38c172; margin-top: 0; }
        .url { font-size: 16px; font-weight: bold; word-break: break-all; }
        .meta { color: #555; font-size: 14px; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🟢 Site Recovered</h2>
        <p>The following monitored site is back <strong>UP</strong>:</p>
        <p class="url"><a href="{{ $monitor->url }}">{{ $monitor->url }}</a></p>
        <div class="meta">
            <p>Recovered at: <strong>{{ now()->toDateTimeString() }} UTC</strong></p>
        </div>
        <p style="color:#888;font-size:13px;margin-top:20px;">
            You are receiving this alert because this URL is registered in your Uptime Monitor.
        </p>
    </div>
</body>
</html>
