<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: -apple-system, 'Outfit', sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px 20px;
        }

        .wrap {
            max-width: 580px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .header {
            background: #0f172a;
            padding: 24px 32px;
        }

        .header-title {
            color: white;
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .header-sub {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.8rem;
            margin: 4px 0 0;
        }

        .body {
            padding: 32px;
        }

        .field {
            margin-bottom: 20px;
        }

        .label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .value {
            font-size: 0.95rem;
            color: #1e293b;
            line-height: 1.6;
        }

        .message-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            white-space: pre-wrap;
            font-size: 0.9rem;
            color: #334155;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            background: #0f172a;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 24px;
        }

        .footer {
            padding: 20px 32px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">
            <div class="header">
                <p class="header-title">📬 New Contact Message</p>
                <p class="header-sub">Submitted via contact form</p>
            </div>

            <div class="body">
                <div class="field">
                    <div class="label">From</div>
                    <div class="value"><strong>{{ $msg->name }}</strong> &lt;{{ $msg->email }}&gt;</div>
                </div>

                <div class="field">
                    <div class="label">Subject</div>
                    <div class="value">{{ $msg->subject }}</div>
                </div>

                <div class="field">
                    <div class="label">Received</div>
                    <div class="value">{{ $msg->created_at->format('M j, Y \a\t g:i A') }}</div>
                </div>

                <hr class="divider">

                <div class="field">
                    <div class="label">Message</div>
                    <div class="message-box">{{ $msg->body }}</div>
                </div>

                <a href="{{ $adminUrl }}" class="btn">View in Admin Panel →</a>
            </div>

            <div class="footer">
                Sent by your Laravel 12 Contact Form App ·
                IP: {{ $msg->ip_address ?? 'unknown' }}
            </div>
        </div>
    </div>
</body>

</html>