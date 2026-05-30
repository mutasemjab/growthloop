{{-- checkin/form.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.checkin_title', ['business' => $business->name]) }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap">
    <style>
        :root { --accent: #2d6a4f; --accent-lt: #d8f3dc; --border: #e5e0d8; --bg: #f6f5f3; --text: #1a1714; --text2: #6b6560; --radius: 20px; --radius-sm: 12px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Geist', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; align-items: center; padding: 24px 16px; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 28px; padding-top: 20px; }
        .biz-badge { display: inline-block; background: white; border: 1px solid var(--border); border-radius: 40px; padding: 8px 18px; font-size: 15px; font-weight: 600; margin-bottom: 16px; }
        .header h1 { font-size: 28px; font-weight: 700; letter-spacing: -.5px; }
        .header p { color: var(--text2); margin-top: 6px; font-size: 15px; }
        .card { background: white; border-radius: var(--radius); padding: 28px; border: 1px solid var(--border); width: 100%; max-width: 400px; box-shadow: 0 4px 24px rgba(0,0,0,.06); }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 7px; }
        .form-control { width: 100%; padding: 13px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-family: inherit; font-size: 16px; outline: none; background: var(--bg); transition: border-color .15s; }
        .form-control:focus { border-color: var(--accent); background: white; box-shadow: 0 0 0 3px rgba(45,106,79,.1); }
        .btn { width: 100%; padding: 14px; background: var(--accent); color: white; border: none; border-radius: var(--radius-sm); font-size: 16px; font-weight: 600; cursor: pointer; font-family: inherit; transition: background .15s; margin-top: 8px; }
        .btn:hover { background: #235c41; }
        .points-badge { background: var(--accent-lt); border: 1.5px solid #b7e4c7; border-radius: 12px; padding: 14px 18px; text-align: center; margin-bottom: 20px; }
        .points-num { font-size: 32px; font-weight: 700; color: var(--accent); }
        .points-label { font-size: 13px; color: var(--accent); margin-top: 2px; }
        .footer-note { text-align: center; font-size: 12px; color: var(--text2); margin-top: 20px; }
        .footer-note span { color: var(--accent); font-weight: 600; }
    </style>
</head>
<body>
    <div class="header">
        <div class="biz-badge">{{ $business->category_emoji }} {{ $business->name }}</div>
        <h1>{{ __('ui.checkin_heading') }}</h1>
        <p>{{ __('ui.checkin_subtitle') }}</p>
    </div>

    <div class="card">
        <div class="points-badge">
            <div class="points-num">+{{ $business->points_per_purchase }}</div>
            <div class="points-label">{{ __('ui.checkin_points_hint', ['points' => $business->points_per_purchase]) }}</div>
        </div>

        <form action="{{ route('checkin.submit', $qr->token) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('ui.your_name') }}</label>
                <input type="text" name="name" class="form-control" placeholder="{{ __('ui.first_last_name') }}" required autocomplete="name">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.phone_number') }}</label>
                <input type="tel" name="phone" class="form-control" placeholder="+962 79 000 0000" required autocomplete="tel">
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.email_optional') }}</label>
                <input type="email" name="email" class="form-control" placeholder="your@email.com" autocomplete="email">
            </div>
            <button type="submit" class="btn">{{ __('ui.checkin_btn') }}</button>
        </form>
    </div>

    <p class="footer-note">
        {{ __('ui.checkin_footer') }}
    </p>
</body>
</html>
