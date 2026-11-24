<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خوش آمدید</title>
    <style>
        body {
            font-family: 'Tahoma', 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: #3b82f6;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .features {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .features h3 {
            color: #333;
            margin-top: 0;
        }
        .features ul {
            color: #666;
            padding-right: 20px;
        }
        .cta-button {
            display: inline-block;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $appName }}</h1>
        </div>

        <div class="content">
            <div class="greeting">سلام {{ $user->name }} عزیز،</div>

            <div class="message">
                خوش آمدید! از عضویت شما در {{ $appName }} بسیار خوشحالیم. حالا می‌توانید از تمامی امکانات پلتفرم ما استفاده کنید.
            </div>

            <div class="features">
                <h3>امکانات پلتفرم:</h3>
                <ul>
                    <li>ورود امن با کد تایید</li>
                    <li>مدیریت حساب کاربری</li>
                    <li>دسترسی به تمامی خدمات</li>
                    <li>پشتیبانی 24 ساعته</li>
                </ul>
            </div>

            <div class="message">
                برای شروع، روی دکمه زیر کلیک کنید و وارد داشبورد خود شوید:
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/dashboard" class="cta-button">ورود به داشبورد</a>
            </div>

            <div class="message">
                اگر سوالی دارید، تیم پشتیبانی ما آماده کمک به شما است.
            </div>
        </div>

        <div class="footer">
            <p>این ایمیل به صورت خودکار ارسال شده است. لطفاً به آن پاسخ ندهید.</p>
            <p>&copy; {{ date('Y') }} {{ $appName }}. تمامی حقوق محفوظ است.</p>
        </div>
    </div>
</body>
</html>
