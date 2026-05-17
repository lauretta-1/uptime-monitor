<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Site Down Alert</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: #fff; border-left: 4px solid #e3342f; padding: 24px; border-radius: 4px; max-width: 600px; margin: auto; }
        h2 { color: #e3342f; margin-top: 0; }
        .url { font-size: 16px; font-weight: bold; word-break: break-all; }
        .meta { color: #555; font-size: 14px; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🔴 Site Down Alert</h2>
        <p>The following monitored site is currently <strong>DOWN</strong>:</p>
        <p class="url"><a href="{{ $monitor->url }}">{{ $monitor->url }}</a></p>
        <div class="meta">
            <p>Detected at: <strong>{{ now()->toDateTimeString() }} UTC</strong></p>
            <p>Threshold reached: <strong>{{ $monitor->threshold }}</strong> consecutive failure(s).</p>
        </div>
        <p style="color:#888;font-size:13px;margin-top:20px;">
            You are receiving this alert because this URL is registered in your Uptime Monitor.
        </p>
    </div>
</body>
</html>
