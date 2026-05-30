<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.points_added') }} – {{ $business->name }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap">
    <style>
        :root { --accent: #2d6a4f; --accent-lt: #d8f3dc; --amber: #f4a261; --amber-lt: #fff3e6; --border: #e5e0d8; --bg: #f6f5f3; --text: #1a1714; --text2: #6b6560; --radius: 20px; --radius-sm: 12px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Geist', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 16px; text-align: center; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }
        .success-icon { font-size: 72px; margin-bottom: 20px; animation: pop .4s ease; }
        @keyframes pop { from { transform: scale(.5); opacity: 0; } 60% { transform: scale(1.15); } to { transform: scale(1); opacity: 1; } }
        h1 { font-size: 30px; font-weight: 700; letter-spacing: -.5px; margin-bottom: 6px; }
        .sub { color: var(--text2); font-size: 15px; margin-bottom: 28px; }
        .points-card { background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 24px 32px; max-width: 320px; width: 100%; box-shadow: 0 4px 24px rgba(0,0,0,.06); margin-bottom: 16px; }
        .points-big { font-size: 52px; font-weight: 700; color: var(--accent); line-height: 1; }
        .points-label { font-size: 14px; color: var(--text2); margin-top: 6px; }
        .balance-row { display: flex; align-items: center; justify-content: space-between; margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--border); }
        .balance-label { font-size: 13px; color: var(--text2); }
        .balance-val { font-size: 18px; font-weight: 700; }
        .new-badge { background: var(--accent-lt); color: var(--accent); font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 16px; }
        .biz-name { font-size: 13px; color: var(--text2); margin-top: 24px; }
        .biz-name strong { color: var(--text); }
        .confetti { position: fixed; inset: 0; pointer-events: none; overflow: hidden; }
        .dot { position: absolute; width: 10px; height: 10px; border-radius: 50%; animation: fall linear forwards; }
        @keyframes fall { from { transform: translateY(-20px) rotate(0); opacity: 1; } to { transform: translateY(110vh) rotate(720deg); opacity: 0; } }
    </style>
</head>
<body>

<div class="confetti" id="confetti"></div>

@if($is_new)
<span class="new-badge">{{ __('ui.welcome_new') }}</span>
@endif

<div class="success-icon">✅</div>
<h1>{{ __('ui.points_added') }}</h1>
<p class="sub">{{ __('ui.great_to_see', ['name' => $customer->name]) }}</p>

<div class="points-card">
    <div class="points-big">+{{ $points }}</div>
    <div class="points-label">{{ __('ui.points_earned_today') }}</div>

    <div class="balance-row">
        <span class="balance-label">{{ __('ui.your_balance') }}</span>
        <span class="balance-val">{{ number_format($customer->total_points) }} pts</span>
    </div>
</div>

@if($customer->total_points >= $business->points_to_reward)
<div style="background:var(--amber-lt); border:1.5px solid #ffd596; border-radius:16px; padding:16px 20px; max-width:320px; width:100%;">
    <div style="font-size:22px; margin-bottom:6px;">🎁</div>
    <div style="font-size:15px; font-weight:600; color:#92400e;">{{ __('ui.earned_reward') }}</div>
    <div style="font-size:13px; color:#78350f; margin-top:4px;">{{ __('ui.show_cashier') }}</div>
</div>
@else
@php $needed = $business->points_to_reward - $customer->total_points; @endphp
<div style="max-width:320px; width:100%; background:white; border-radius:12px; padding:12px 16px; border:1px solid var(--border); margin-top:8px; font-size:13px; color:var(--text2);">
    {!! __('ui.more_points_needed', ['needed' => '<strong style="color:var(--accent);">' . $needed . '</strong>']) !!}
</div>
@endif

<p class="biz-name">{{ $business->category_emoji }} <strong>{{ $business->name }}</strong> · Powered by GrowthLoop</p>

<script>
const colors = ['#2d6a4f','#52b788','#f4a261','#e9c46a','#264653'];
const container = document.getElementById('confetti');
for (let i = 0; i < 40; i++) {
    const d = document.createElement('div');
    d.className = 'dot';
    d.style.left = Math.random() * 100 + 'vw';
    d.style.background = colors[Math.floor(Math.random() * colors.length)];
    d.style.animationDuration = (1.5 + Math.random() * 2) + 's';
    d.style.animationDelay = Math.random() * .5 + 's';
    d.style.width = d.style.height = (6 + Math.random() * 8) + 'px';
    container.appendChild(d);
}
</script>
</body>
</html>
