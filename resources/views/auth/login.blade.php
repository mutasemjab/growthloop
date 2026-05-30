{{-- auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.login_title') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&display=swap">
    <style>
        :root { --accent: #2d6a4f; --accent-lt: #d8f3dc; --border: #e5e0d8; --bg: #f6f5f3; --text: #1a1714; --text2: #6b6560; --red: #e63946; --radius: 16px; --radius-sm: 10px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Geist', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }
        .split-left { flex: 1; background: linear-gradient(135deg, #1a3a2e 0%, #2d6a4f 50%, #52b788 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; color: white; position: relative; overflow: hidden; }
        .split-left::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        .split-tagline { max-width: 320px; position: relative; }
        .split-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 48px; }
        .logo-icon { width: 44px; height: 44px; background: rgba(255,255,255,.2); border-radius: 12px; display: grid; place-items: center; font-size: 22px; backdrop-filter: blur(10px); }
        .logo-name { font-size: 20px; font-weight: 700; }
        .split-tagline h2 { font-size: 32px; font-weight: 700; line-height: 1.2; margin-bottom: 16px; letter-spacing: -.5px; }
        .split-tagline p { font-size: 15px; opacity: .8; line-height: 1.7; }
        .features { margin-top: 36px; display: flex; flex-direction: column; gap: 12px; }
        .feature { display: flex; align-items: center; gap: 10px; font-size: 14px; opacity: .85; }
        .feature-icon { width: 28px; height: 28px; background: rgba(255,255,255,.15); border-radius: 8px; display: grid; place-items: center; flex-shrink: 0; }
        .split-right { width: 440px; background: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 48px; }
        .form-header { text-align: center; margin-bottom: 28px; width: 100%; }
        .form-header h1 { font-size: 22px; font-weight: 700; letter-spacing: -.4px; }
        .form-header p { color: var(--text2); font-size: 14px; margin-top: 4px; }
        .form-group { margin-bottom: 14px; width: 100%; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-family: inherit; font-size: 15px; outline: none; transition: all .15s; }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(45,106,79,.12); }
        .form-hint { font-size: 12px; color: var(--red); margin-top: 4px; }
        .btn-submit { width: 100%; padding: 12px; background: var(--accent); color: white; border: none; border-radius: var(--radius-sm); font-size: 15px; font-weight: 600; cursor: pointer; font-family: inherit; margin-top: 8px; transition: background .15s; }
        .btn-submit:hover { background: #235c41; }
        .form-switch { text-align: center; font-size: 14px; color: var(--text2); margin-top: 20px; }
        .form-switch a { color: var(--accent); font-weight: 500; }
        .divider { display: flex; align-items: center; gap: 12px; margin: 16px 0; color: var(--text2); font-size: 12px; width: 100%; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .alert { padding: 10px 14px; background: #fde8ea; color: var(--red); border-radius: var(--radius-sm); font-size: 13px; margin-bottom: 16px; width: 100%; }
        .lang-bar { position: absolute; top: 16px; right: 16px; display: flex; gap: 4px; }
        [dir="rtl"] .lang-bar { right: auto; left: 16px; }
        .lang-link { padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; background: rgba(255,255,255,.15); color: white; }
        .lang-link.active { background: white; color: var(--accent); }
        @media(max-width:768px) { .split-left { display: none; } .split-right { width: 100%; padding: 32px 24px; } }
    </style>
</head>
<body>
<div class="split-left">
    @php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp
    <div class="lang-bar">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
               class="lang-link {{ app()->getLocale() === $localeCode ? 'active' : '' }}">
                {{ strtoupper($localeCode) }}
            </a>
        @endforeach
    </div>
    <div class="split-tagline">
        <div class="split-logo">
            <div class="logo-icon">🌱</div>
            <div class="logo-name">{{ __('ui.app_name') }}</div>
        </div>
        <h2>{{ __('ui.login_tagline') }}</h2>
        <p>{{ __('ui.login_description') }}</p>
        <div class="features">
            @foreach([__('ui.login_feature_1'), __('ui.login_feature_2'), __('ui.login_feature_3'), __('ui.login_feature_4')] as $f)
            <div class="feature">
                <div class="feature-icon">✓</div>
                {{ $f }}
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="split-right">
    <div class="form-header">
        <h1>{{ __('ui.welcome_back') }}</h1>
        <p>{{ __('ui.sign_in_subtitle') }}</p>
    </div>

    @if ($errors->any())
    <div class="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" style="width:100%;">
        @csrf
        <div class="form-group">
            <label class="form-label">{{ __('ui.email_address') }}</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="you@business.com">
        </div>
        <div class="form-group">
            <label class="form-label">{{ __('ui.password') }}</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-submit">{{ __('ui.sign_in_btn') }}</button>
    </form>

    <div class="form-switch" style="margin-top:20px">
        {{ __('ui.no_account') }} <a href="{{ route('register') }}">→</a>
    </div>
</div>
</body>
</html>
