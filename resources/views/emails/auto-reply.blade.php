<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>We received your message</title>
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

        .greeting {
            font-size: 1rem;
            color: #1e293b;
            margin: 0 0 16px;
        }

        .prose {
            font-size: 0.92rem;
            color: #475569;
            line-height: 1.7;
            margin: 0 0 20px;
        }

        .field {
            margin-bottom: 16px;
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
            font-size: 0.9rem;
            color: #1e293b;
            line-height: 1.6;
        }

        .message-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            white-space: pre-wrap;
            font-size: 0.88rem;
            color: #334155;
            line-height: 1.7;
        }

        .divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 24px 0;
        }

        .footer {
            padding: 20px 32px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.75rem;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">
            <div class="header">
                <p class="header-title">✅ Message Received</p>
                <p class="header-sub">{{ config('app.name') }}</p>
            </div>

            <div class="body">
                <p class="greeting">Hi <strong>{{ $msg->name }}</strong>,</p>

                <p class="prose">
                    Thank you for reaching out! We've received your message and will get back to you as soon as
                    possible.
                    For your reference, here's a copy of what you submitted:
                </p>

                <hr class="divider">

                <div class="field">
                    <div class="label">Subject</div>
                    <div class="value">{{ $msg->subject }}</div>
                </div>

                <div class="field">
                    <div class="label">Submitted</div>
                    <div class="value">{{ $msg->created_at->format('M j, Y \a\t g:i A') }}</div>
                </div>

                <div class="field">
                    <div class="label">Your Message</div>
                    <div class="message-box">{{ $msg->body }}</div>
                </div>

                <hr class="divider">

                <p class="prose">
                    Please do not reply to this email directly — it is sent automatically.<br>
                    We'll be in touch shortly.
                </p>
            </div>

            <div class="footer">
                This is an automated confirmation from {{ config('app.name') }}.
            </div>
        </div>
    </div>
</body>

</html>