<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>کد تأیید</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:Tahoma,Arial,sans-serif;color:#111827;">
<div style="max-width:520px;margin:0 auto;padding:32px 16px;">
    <div style="background-color:#ffffff;border-radius:16px;padding:32px;border:1px solid #e5e7eb;">
        <div style="text-align:center;margin-bottom:24px;">
            <div style="display:inline-block;width:48px;height:48px;line-height:48px;border-radius:12px;background-color:#4f46e5;color:#ffffff;font-size:24px;font-weight:bold;">
                ✓
            </div>
        </div>

        <h1 style="font-size:18px;margin:0 0 12px;text-align:center;">
            {{ $name ? $name . ' عزیز، خوش آمدید' : 'خوش آمدید' }}
        </h1>

        <p style="font-size:14px;line-height:2;color:#4b5563;margin:0 0 24px;text-align:center;">
            کد تأیید حساب شما در {{ setting('site_title', config('app.name')) }}:
        </p>

        <div style="background-color:#eef2ff;border:1px dashed #6366f1;border-radius:12px;padding:18px;text-align:center;">
            <span style="font-family:Consolas,monospace;font-size:32px;font-weight:bold;letter-spacing:10px;color:#4338ca;direction:ltr;display:inline-block;">
                {{ $code }}
            </span>
        </div>

        <p style="font-size:13px;line-height:2;color:#6b7280;margin:24px 0 0;text-align:center;">
            این کد تا ۵ دقیقه دیگر معتبر است. اگر شما این درخواست را ثبت نکرده‌اید، این ایمیل را نادیده بگیرید.
        </p>
    </div>
</div>
</body>
</html>
