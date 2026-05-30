<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ __('ui.portal_title', ['business' => $business->name]) }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=geist:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent: #2d6a4f;
            --accent-mid: #40916c;
            --accent-light: #d8f3dc;
            --amber: #f59e0b;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --surface: #f8fafc;
            --white: #ffffff;
        }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: var(--surface);
            color: var(--text);
            min-height: 100vh;
        }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, 'Noto Kufi Arabic', Arial, sans-serif; }

        /* ── Header ── */
        .biz-header {
            background: linear-gradient(145deg, var(--accent), var(--accent-mid));
            color: white;
            padding: 36px 24px 48px;
            text-align: center;
            position: relative;
        }
        .biz-emoji { font-size: 44px; margin-bottom: 10px; display: block; }
        .biz-name  { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
        .biz-city  { font-size: 14px; opacity: 0.75; margin-top: 4px; }

        /* ── Main card ── */
        .portal-wrap { max-width: 480px; margin: 0 auto; padding: 0 16px 40px; }

        .main-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.12);
            margin-top: -24px;
            overflow: hidden;
        }

        /* ── Customer identity ── */
        .identity {
            padding: 28px 28px 0;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-mid));
            color: white; font-size: 22px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .identity-info .customer-name { font-size: 20px; font-weight: 700; }
        .tier-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 12px; border-radius: 100px; font-size: 12px; font-weight: 600;
            margin-top: 5px;
        }
        .tier-vip      { background: #fef3c7; color: #92400e; }
        .tier-active   { background: #d1fae5; color: #065f46; }
        .tier-inactive { background: #f1f5f9; color: #64748b; }

        /* ── Points display ── */
        .points-section {
            padding: 24px 28px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }
        .points-value {
            font-size: 64px; font-weight: 800; color: var(--accent);
            line-height: 1; letter-spacing: -3px;
        }
        .points-label { font-size: 15px; color: var(--text-muted); margin-top: 4px; }

        /* ── Progress bar ── */
        .progress-section { padding: 0 28px 24px; }
        .progress-info {
            display: flex; justify-content: space-between;
            font-size: 13px; color: var(--text-muted); margin-bottom: 8px;
        }
        .progress-track {
            height: 8px; background: #e2e8f0; border-radius: 100px; overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--accent-mid));
            border-radius: 100px;
            transition: width 1s ease;
        }
        [dir="rtl"] .progress-fill { background: linear-gradient(270deg, var(--accent), var(--accent-mid)); }
        .progress-hint { font-size: 13px; color: var(--text-muted); margin-top: 8px; text-align: center; }
        .progress-hint strong { color: var(--text); }

        .reward-ready-banner {
            margin: 0 28px 20px;
            background: #d1fae5; color: #065f46;
            border-radius: 12px; padding: 12px 16px; font-size: 14px;
            font-weight: 600; text-align: center;
        }

        /* ── Sections ── */
        .section { padding: 20px 28px; border-top: 1px solid var(--border); }
        .section-title {
            font-size: 13px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.7px; color: var(--text-muted); margin-bottom: 14px;
        }

        /* ── Reward rows ── */
        .reward-row {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 0; border-bottom: 1px solid var(--border);
        }
        .reward-row:last-child { border-bottom: none; }
        .reward-icon { font-size: 26px; flex-shrink: 0; }
        .reward-info { flex: 1; }
        .reward-name { font-size: 14px; font-weight: 600; }
        .reward-pts  { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .reward-status {
            padding: 5px 12px; border-radius: 100px; font-size: 12px; font-weight: 600;
            flex-shrink: 0;
        }
        .reward-unlocked { background: #d1fae5; color: #065f46; }
        .reward-locked   { background: #f1f5f9; color: #94a3b8; }

        /* ── Visit rows ── */
        .visit-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 11px 0; border-bottom: 1px solid var(--border); font-size: 14px;
        }
        .visit-row:last-child { border-bottom: none; }
        .visit-pts { font-weight: 700; color: var(--accent); }
        .visit-time { color: var(--text-muted); font-size: 13px; }

        /* ── Footer ── */
        .portal-footer {
            text-align: center; padding: 24px 16px;
            color: #94a3b8; font-size: 13px;
        }
        .portal-footer strong { color: #64748b; }

        /* ── Stats strip ── */
        .stats-strip {
            display: grid; grid-template-columns: 1fr 1fr;
            border-bottom: 1px solid var(--border);
        }
        .stat-item { padding: 16px 0; text-align: center; }
        .stat-item:first-child { border-right: 1px solid var(--border); }
        [dir="rtl"] .stat-item:first-child { border-right: none; border-left: 1px solid var(--border); }
        .stat-num { font-size: 22px; font-weight: 700; }
        .stat-lbl { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    </style>
</head>
<body>

{{-- Business header --}}
<div class="biz-header">
    <span class="biz-emoji">{{ $business->getCategoryEmoji() }}</span>
    <div class="biz-name">{{ $business->name }}</div>
    @if($business->city)
    <div class="biz-city">📍 {{ $business->city }}</div>
    @endif
</div>

<div class="portal-wrap">
    <div class="main-card">

        {{-- Customer identity --}}
        <div class="identity">
            <div class="avatar">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
            <div class="identity-info">
                <div class="customer-name">{{ $customer->name }}</div>
                <span class="tier-badge tier-{{ $customer->segment }}">
                    @if($customer->segment === 'vip') {{ __('ui.tier_vip') }}
                    @elseif($customer->segment === 'active') {{ __('ui.tier_active') }}
                    @else {{ __('ui.tier_inactive') }}
                    @endif
                </span>
            </div>
        </div>

        {{-- Stats strip --}}
        <div class="stats-strip" style="margin-top:16px;">
            <div class="stat-item">
                <div class="stat-num">{{ number_format($customer->total_visits) }}</div>
                <div class="stat-lbl">{{ __('ui.total_visits') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">{{ number_format($customer->lifetime_points) }}</div>
                <div class="stat-lbl">{{ __('ui.lifetime_points_lbl') }}</div>
            </div>
        </div>

        {{-- Points --}}
        <div class="points-section">
            <div class="points-value">{{ number_format($customer->total_points) }}</div>
            <div class="points-label">{{ __('ui.current_points_lbl') }}</div>
        </div>

        {{-- Progress bar --}}
        @if($nextReward)
        <div class="progress-section">
            <div class="progress-info">
                <span>{{ number_format($customer->total_points) }} pts</span>
                <span>{{ number_format($nextReward->points_required) }} pts</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>
            <div class="progress-hint">
                <strong>{{ $pointsToNext }}</strong> {{ __('ui.more_points_until', ['points' => '', 'reward' => $nextReward->name]) }}
            </div>
        </div>
        @else
        <div class="reward-ready-banner">
            {{ __('ui.reward_ready') }}
        </div>
        @endif

        {{-- Available rewards --}}
        @if($availableRewards->isNotEmpty())
        <div class="section">
            <div class="section-title">{{ __('ui.available_rewards') }}</div>
            @foreach($availableRewards as $reward)
            <div class="reward-row">
                <div class="reward-icon">{{ $reward->type_emoji }}</div>
                <div class="reward-info">
                    <div class="reward-name">{{ $reward->name }}</div>
                    <div class="reward-pts">{{ __('ui.points_required_lbl', ['points' => number_format($reward->points_required)]) }}</div>
                </div>
                @if($customer->total_points >= $reward->points_required)
                    <span class="reward-status reward-unlocked">{{ __('ui.show_cashier_check') }}</span>
                @else
                    <span class="reward-status reward-locked">{{ __('ui.pts_away', ['pts' => number_format($reward->points_required - $customer->total_points)]) }}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Visit history --}}
        @if($recentVisits->isNotEmpty())
        <div class="section">
            <div class="section-title">{{ __('ui.recent_visits') }}</div>
            @foreach($recentVisits as $visit)
            <div class="visit-row">
                <div>
                    <span class="visit-pts">+{{ $visit->points }} pts</span>
                    <span style="font-size:13px;color:var(--text-muted);margin-left:8px;">{{ $visit->note ?? __('ui.visit_default') }}</span>
                </div>
                <span class="visit-time">{{ $visit->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
        @endif

    </div>{{-- /.main-card --}}

    {{-- How to earn more --}}
    <div style="background:white;border-radius:16px;padding:20px 24px;margin-top:16px;border:1px solid var(--border);">
        <div style="font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:0.7px;color:var(--text-muted);margin-bottom:12px;">{{ __('ui.how_to_earn') }}</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;align-items:center;gap:12px;font-size:14px;">
                <span style="font-size:20px;">📱</span>
                <span>{{ __('ui.earn_step_1') }}</span>
            </div>
            <div style="display:flex;align-items:center;gap:12px;font-size:14px;">
                <span style="font-size:20px;">⭐</span>
                <span>{{ __('ui.earn_points_per_visit', ['points' => $business->points_per_purchase]) }}</span>
            </div>
            <div style="display:flex;align-items:center;gap:12px;font-size:14px;">
                <span style="font-size:20px;">🎁</span>
                <span>{{ __('ui.redeem_starting_at', ['min' => $availableRewards->min('points_required') ?? '—']) }}</span>
            </div>
        </div>
    </div>

</div>{{-- /.portal-wrap --}}

<div class="portal-footer">
    Powered by <strong>GrowthLoop</strong>
</div>

</body>
</html>
