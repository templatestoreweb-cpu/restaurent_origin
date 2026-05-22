<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Re: {{ $contactMessage->subject ?: 'Your message to us' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f8fafc; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); padding: 36px 40px; text-align: center; }
        .header-logo { display: inline-flex; align-items: center; gap: 10px; }
        .header-logo-icon { width: 40px; height: 40px; background: #f59e0b; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .header h1 { color: #ffffff; font-size: 22px; font-weight: 700; margin-top: 16px; letter-spacing: -0.3px; }
        .header p { color: #94a3b8; font-size: 14px; margin-top: 6px; }
        .body { padding: 40px; }
        .greeting { font-size: 18px; font-weight: 600; color: #1e293b; margin-bottom: 8px; }
        .intro { font-size: 14px; color: #64748b; margin-bottom: 28px; line-height: 1.6; }
        .reply-box { background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #f59e0b; border-radius: 12px; padding: 24px; margin-bottom: 28px; }
        .reply-box p { font-size: 15px; color: #334155; line-height: 1.75; white-space: pre-wrap; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 28px 0; }
        .original-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 12px; }
        .original-box { background: #f1f5f9; border-radius: 10px; padding: 18px 20px; }
        .original-box .meta { font-size: 12px; color: #94a3b8; margin-bottom: 8px; }
        .original-box .meta strong { color: #64748b; }
        .original-box p { font-size: 14px; color: #64748b; line-height: 1.65; white-space: pre-wrap; }
        .footer { background: #f8fafc; padding: 28px 40px; border-top: 1px solid #e2e8f0; text-align: center; }
        .footer p { font-size: 12px; color: #94a3b8; line-height: 1.6; }
        .footer a { color: #f59e0b; text-decoration: none; }
        .footer .restaurant-name { font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 4px; }
        @media (max-width: 600px) {
            .wrapper { margin: 0; border-radius: 0; }
            .header { padding: 28px 24px; }
            .body { padding: 28px 24px; }
            .footer { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="wrapper">

        {{-- Header --}}
        <div class="header">
            <div style="text-align:center;">
                <div style="display:inline-block; background:#f59e0b; border-radius:12px; padding:10px 16px; margin-bottom:16px;">
                    <span style="color:#fff; font-size:20px; font-weight:800; letter-spacing:-0.5px;">{{ config('app.name', 'Restaurant') }}</span>
                </div>
            </div>
            <h1>We've replied to your message</h1>
            <p>Thank you for getting in touch with us</p>
        </div>

        {{-- Body --}}
        <div class="body">
            <p class="greeting">Hello, {{ $contactMessage->name }}!</p>
            <p class="intro">
                Thank you for contacting us. We've reviewed your message and here is our response:
            </p>

            {{-- Reply Content --}}
            <div class="reply-box">
                <p>{{ $replyText }}</p>
            </div>

            <hr class="divider">

            {{-- Original Message --}}
            <p class="original-label">Your original message</p>
            <div class="original-box">
                <p class="meta">
                    <strong>Subject:</strong> {{ $contactMessage->subject ?: '(No subject)' }} &nbsp;&bull;&nbsp;
                    <strong>Sent:</strong> {{ $contactMessage->created_at->format('M d, Y \a\t g:i A') }}
                </p>
                <p>{{ $contactMessage->message }}</p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p class="restaurant-name">{{ config('app.name', 'Restaurant') }}</p>
            <p>
                If you have further questions, simply reply to this email or visit our
                <a href="{{ url('/contact') }}">contact page</a>.
            </p>
            <p style="margin-top:12px; color:#cbd5e1;">
                This email was sent in response to your enquiry. Please do not reply if this was not you.
            </p>
        </div>

    </div>
</body>
</html>
