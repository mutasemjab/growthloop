<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrowthLoop – Turn First-Time Customers Into Loyal Regulars</title>
    <meta name="description"
        content="GrowthLoop helps local businesses keep customers coming back with a smart loyalty program. No apps, no hardware. Live in 60 seconds.">
    <meta name="keywords" content="loyalty program, customer retention, local business, points program, repeat customers">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="GrowthLoop – Turn First-Time Customers Into Loyal Regulars">
    <meta property="og:description"
        content="A smart loyalty program built for cafés, restaurants, salons, and gyms. Launch in 60 seconds.">
    <meta property="og:image" content="{{ url('/og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Schema.org -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "GrowthLoop",
      "applicationCategory": "BusinessApplication",
      "description": "Smart loyalty program platform for local businesses",
      "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
      }
    }
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=geist:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @if(app()->getLocale() === 'ar')
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @endif

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --green: #2d6a4f;
            --green-mid: #40916c;
            --green-lt: #d8f3dc;
            --green-xlt: #f0fdf4;
            --bg: #f8fafc;
            --white: #ffffff;
            --text: #0f172a;
            --text2: #475569;
            --text3: #94a3b8;
            --border: #e2e8f0;
            --radius: 16px;
            --radius-sm: 10px;
            --radius-lg: 24px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06), 0 1px 2px rgba(0, 0, 0, .04);
            --shadow: 0 4px 16px rgba(0, 0, 0, .08);
            --shadow-lg: 0 12px 40px rgba(0, 0, 0, .12);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: {{ app()->getLocale() === 'ar' ? "'Cairo', 'Geist'" : "'Geist'" }}, system-ui, -apple-system, sans-serif;
            background: var(--white);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Utilities ─────────────────────────────────────────────────────── */
        .container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .container-sm {
            max-width: 760px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green-lt);
            color: var(--green);
            font-size: 13px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            letter-spacing: -.1px;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            background: var(--green-mid);
            border-radius: 50%;
            display: inline-block;
        }

        .section {
            padding: 96px 0;
        }

        .section-sm {
            padding: 64px 0;
        }

        .section-tag {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--green-mid);
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            letter-spacing: -.03em;
            line-height: 1.15;
            color: var(--text);
        }

        .section-sub {
            font-size: 18px;
            color: var(--text2);
            margin-top: 14px;
            line-height: 1.6;
        }

        .text-center {
            text-align: center;
        }

        /* ── Buttons ───────────────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 28px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            border-radius: var(--radius-sm);
            cursor: pointer;
            text-decoration: none;
            border: 2px solid transparent;
            transition: all .15s;
            letter-spacing: -.2px;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--green);
            color: white;
        }

        .btn-primary:hover {
            background: #235c41;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(45, 106, 79, .3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-outline:hover {
            border-color: var(--green);
            color: var(--green);
            background: var(--green-xlt);
        }

        .btn-lg {
            padding: 16px 36px;
            font-size: 16px;
            border-radius: 12px;
        }

        .btn-xl {
            padding: 18px 44px;
            font-size: 17px;
            border-radius: 12px;
        }

        /* ── Nav ───────────────────────────────────────────────────────────── */
        .nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
        }

        .nav-logo-icon {
            width: 32px;
            height: 32px;
            display: flex;
        }

        .nav-logo-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.4px;
            display: inline-flex;
            align-items: baseline;
            gap: 0;
        }

        .nav-logo-name .logo-growth {
            font-weight: 700;
            color: #2d6a4f;
            letter-spacing: -.6px;
            font-size: 18px;
        }

        .nav-logo-name .logo-loop {
            font-weight: 400;
            color: #40916c;
            letter-spacing: -.4px;
            font-size: 18px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: var(--text2);
            text-decoration: none;
            transition: color .15s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-cta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ── Lang switcher ─────────────────────────────────────────────────── */
        .lang-switcher {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .lang-btn {
            padding: 5px 11px;
            font-size: 13px;
            font-weight: 600;
            border: 1.5px solid var(--border);
            border-radius: 999px;
            background: transparent;
            color: var(--text2);
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
        }

        .lang-btn.active,
        .lang-btn:hover {
            border-color: var(--green);
            color: var(--green);
            background: var(--green-xlt);
        }

        /* ── Hero ──────────────────────────────────────────────────────────── */
        .hero {
            background: linear-gradient(160deg, #f0fdf4 0%, #f8fafc 60%, #fff 100%);
            padding: 80px 0 96px;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(45, 106, 79, .06) 0%, transparent 65%);
            pointer-events: none;
        }

        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }

        .hero-badge {
            margin-bottom: 20px;
        }

        .hero-headline {
            font-size: clamp(34px, 4.5vw, 54px);
            font-weight: 900;
            letter-spacing: -.04em;
            line-height: 1.08;
            color: var(--text);
            margin-bottom: 20px;
        }

        .hero-headline em {
            font-style: normal;
            color: var(--green);
        }

        .hero-sub {
            font-size: 18px;
            color: var(--text2);
            line-height: 1.65;
            margin-bottom: 32px;
            max-width: 480px;
        }

        .hero-cta {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .hero-trust {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text3);
        }

        .hero-trust-icons {
            display: flex;
            gap: 4px;
        }

        .hero-trust-icon {
            width: 28px;
            height: 28px;
            background: var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            border: 2px solid white;
            margin-left: -6px;
        }

        .hero-trust-icon:first-child {
            margin-left: 0;
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
        }

        .dashboard-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .dash-header {
            background: var(--green);
            padding: 20px 24px;
            color: white;
        }

        .dash-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .dash-header-title {
            font-size: 15px;
            font-weight: 700;
            opacity: .9;
        }

        .dash-live {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            opacity: .85;
        }

        .dash-live-dot {
            width: 6px;
            height: 6px;
            background: #86efac;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .4
            }
        }

        .dash-metrics {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .dash-metric {
            background: rgba(255, 255, 255, .12);
            border-radius: 10px;
            padding: 10px 12px;
        }

        .dash-metric-val {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .dash-metric-lbl {
            font-size: 11px;
            opacity: .75;
            margin-top: 2px;
        }

        .dash-body {
            padding: 20px 24px;
        }

        .dash-section-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text3);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .dash-customers {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .dash-customer {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: var(--bg);
            border-radius: var(--radius-sm);
        }

        .dash-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--green-lt);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: var(--green);
            flex-shrink: 0;
        }

        .dash-cust-name {
            font-size: 13px;
            font-weight: 600;
        }

        .dash-cust-meta {
            font-size: 11px;
            color: var(--text3);
            margin-top: 1px;
        }

        .dash-pts {
            margin-inline-start: auto;
            background: var(--green-lt);
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .dash-notification {
            position: absolute;
            top: -16px;
            inset-inline-end: -20px;
            background: white;
            border-radius: 12px;
            padding: 10px 14px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .dash-notification-icon {
            font-size: 18px;
        }

        .dash-notification-text {
            font-weight: 600;
        }

        .dash-notification-sub {
            font-size: 11px;
            color: var(--text3);
            margin-top: 1px;
        }

        .dash-badge2 {
            position: absolute;
            bottom: 24px;
            inset-inline-start: -24px;
            background: white;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .dash-badge2-icon {
            font-size: 22px;
        }

        .dash-badge2-val {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .dash-badge2-lbl {
            font-size: 11px;
            color: var(--text3);
            margin-top: 1px;
        }

        /* ── Logos bar ─────────────────────────────────────────────────────── */
        .logos-bar {
            background: var(--bg);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 24px 0;
        }

        .logos-label {
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: var(--text3);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .logos-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .logo-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text3);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -.2px;
        }

        .logo-pill-icon {
            font-size: 20px;
        }

        /* ── Problem ───────────────────────────────────────────────────────── */
        .problem {
            background: #0f172a;
            color: white;
        }

        .problem .section-title {
            color: white;
        }

        .problem .section-sub {
            color: #94a3b8;
        }

        .problem .section-tag {
            color: #86efac;
        }

        .problem-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .problem-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: var(--radius);
            padding: 28px;
        }

        .problem-icon {
            font-size: 32px;
            margin-bottom: 14px;
        }

        .problem-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
            color: white;
        }

        .problem-text {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.6;
        }

        .problem-stat {
            font-size: 36px;
            font-weight: 900;
            letter-spacing: -.04em;
            color: #f87171;
            margin-top: 16px;
        }

        .problem-stat-lbl {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        /* ── Solution ──────────────────────────────────────────────────────── */
        .solution {
            background: var(--green-xlt);
        }

        .solution-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
            margin-top: 56px;
        }

        .solution-features {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .feature-item {
            display: flex;
            gap: 16px;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            background: var(--green-lt);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .feature-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .feature-text {
            font-size: 14px;
            color: var(--text2);
            line-height: 1.6;
        }

        .solution-visual {
            background: white;
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
        }

        .sol-vis-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text2);
        }

        .sol-progress-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .sol-progress-item {}

        .sol-progress-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .sol-name {
            font-size: 13px;
            font-weight: 600;
        }

        .sol-pts {
            font-size: 12px;
            color: var(--text3);
        }

        .sol-bar-bg {
            width: 100%;
            height: 6px;
            background: var(--border);
            border-radius: 999px;
            overflow: hidden;
        }

        .sol-bar-fill {
            height: 100%;
            background: var(--green);
            border-radius: 999px;
        }

        .sol-reward-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            margin-top: 4px;
        }

        /* ── How It Works ──────────────────────────────────────────────────── */
        .how {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 56px;
            position: relative;
        }

        .steps-grid::before {
            content: '';
            position: absolute;
            top: 28px;
            left: calc(16.66% + 28px);
            right: calc(16.66% + 28px);
            height: 2px;
            background: linear-gradient(90deg, var(--green-lt), var(--green-lt));
            border-top: 2px dashed var(--border);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .step-num {
            width: 56px;
            height: 56px;
            background: var(--green-xlt);
            border: 2px solid var(--green-lt);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 900;
            color: var(--green);
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            background: white;
        }

        .step-icon-bg {
            width: 56px;
            height: 56px;
            background: var(--green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .step-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .step-text {
            font-size: 14px;
            color: var(--text2);
            line-height: 1.6;
        }

        .step-time {
            margin-top: 12px;
            font-size: 12px;
            font-weight: 700;
            color: var(--green);
            background: var(--green-lt);
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* ── Smart Growth Engine ───────────────────────────────────────────── */
        .engine {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            overflow: hidden;
            position: relative;
        }

        .engine::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(45, 106, 79, .2) 0%, transparent 60%);
            pointer-events: none;
        }

        .engine .section-tag {
            color: #86efac;
        }

        .engine .section-title {
            color: white;
        }

        .engine .section-sub {
            color: #94a3b8;
        }

        .engine-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
            margin-top: 56px;
        }

        .engine-features {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .engine-feature {
            display: flex;
            gap: 14px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: var(--radius);
            padding: 20px;
            transition: all .2s;
        }

        .engine-feature:hover {
            background: rgba(255, 255, 255, .07);
            border-color: rgba(45, 106, 79, .4);
        }

        .engine-feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(45, 106, 79, .25);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .engine-feature-title {
            font-size: 15px;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
        }

        .engine-feature-text {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.5;
        }

        .engine-visual {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: var(--radius-lg);
            padding: 24px;
        }

        .engine-vis-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .engine-vis-dot {
            width: 8px;
            height: 8px;
            background: #86efac;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        .engine-vis-title {
            font-size: 13px;
            font-weight: 700;
            color: #94a3b8;
        }

        .insight-card {
            background: #0f172a;
            border-radius: var(--radius-sm);
            padding: 16px;
            margin-bottom: 12px;
            border-inline-start: 3px solid var(--green-mid);
        }

        .insight-card:last-child {
            margin-bottom: 0;
        }

        .insight-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--green-mid);
            margin-bottom: 6px;
        }

        .insight-text {
            font-size: 13px;
            color: #cbd5e1;
            line-height: 1.5;
        }

        .insight-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        .insight-impact {
            font-size: 11px;
            background: rgba(45, 106, 79, .2);
            color: #86efac;
            padding: 2px 8px;
            border-radius: 999px;
            font-weight: 600;
        }

        .insight-time {
            font-size: 11px;
            color: #475569;
        }

        /* ── Social Proof ──────────────────────────────────────────────────── */
        .proof {
            background: var(--bg);
        }

        .metrics-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 64px;
        }

        .metric-card {
            background: white;
            border-radius: var(--radius);
            padding: 28px 24px;
            border: 1px solid var(--border);
            text-align: center;
            box-shadow: var(--shadow-sm);
        }

        .metric-val {
            font-size: 42px;
            font-weight: 900;
            letter-spacing: -.05em;
            color: var(--green);
            line-height: 1;
            margin-bottom: 6px;
        }

        .metric-lbl {
            font-size: 13px;
            color: var(--text2);
            font-weight: 500;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .testimonial {
            background: white;
            border-radius: var(--radius);
            padding: 28px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
        }

        .stars {
            color: #f59e0b;
            font-size: 16px;
            margin-bottom: 14px;
            letter-spacing: 2px;
        }

        .testimonial-text {
            font-size: 15px;
            color: var(--text);
            line-height: 1.6;
            flex: 1;
            margin-bottom: 20px;
        }

        .testimonial-text strong {
            color: var(--green);
            font-weight: 700;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .testimonial-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--green-lt);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: var(--green);
            flex-shrink: 0;
        }

        .testimonial-name {
            font-size: 14px;
            font-weight: 700;
        }

        .testimonial-biz {
            font-size: 12px;
            color: var(--text3);
            margin-top: 1px;
        }

        /* ── Pricing ───────────────────────────────────────────────────────── */
        .pricing {
            background: white;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 56px;
            align-items: stretch;
        }

        .pricing-card {
            background: white;
            border: 2px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .pricing-card.featured {
            border-color: var(--green);
            background: var(--green-xlt);
            box-shadow: 0 0 0 4px rgba(45, 106, 79, .1);
        }

        .pricing-popular {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--green);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 999px;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        .pricing-plan {
            font-size: 13px;
            font-weight: 700;
            color: var(--text3);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .pricing-price {
            font-size: 48px;
            font-weight: 900;
            letter-spacing: -.05em;
            color: var(--text);
            line-height: 1;
            margin-bottom: 4px;
        }

        .pricing-price sup {
            font-size: 22px;
            font-weight: 700;
            vertical-align: super;
        }

        .pricing-price span {
            font-size: 16px;
            font-weight: 500;
            color: var(--text2);
        }

        .pricing-desc {
            font-size: 14px;
            color: var(--text2);
            margin-bottom: 24px;
        }

        .pricing-divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 24px;
        }

        .pricing-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
            margin-bottom: 28px;
        }

        .pricing-feature {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            color: var(--text);
        }

        .pricing-check {
            color: var(--green);
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .pricing-x {
            color: var(--text3);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .pricing-feature.off {
            color: var(--text3);
        }

        /* ── Final CTA ─────────────────────────────────────────────────────── */
        .cta-section {
            background: linear-gradient(135deg, var(--green) 0%, #40916c 100%);
            color: white;
            padding: 96px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .cta-section .section-title {
            color: white;
            font-size: clamp(30px, 4vw, 48px);
        }

        .cta-section .section-sub {
            color: rgba(255, 255, 255, .8);
            font-size: 18px;
        }

        .cta-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-top: 36px;
            flex-wrap: wrap;
        }

        .btn-white {
            background: white;
            color: var(--green);
            border-color: white;
        }

        .btn-white:hover {
            background: var(--green-xlt);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .15);
        }

        .btn-ghost-white {
            background: rgba(255, 255, 255, .12);
            color: white;
            border-color: rgba(255, 255, 255, .3);
        }

        .btn-ghost-white:hover {
            background: rgba(255, 255, 255, .2);
        }

        .cta-guarantee {
            margin-top: 24px;
            font-size: 13px;
            color: rgba(255, 255, 255, .7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* ── Footer ────────────────────────────────────────────────────────── */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 56px 0 32px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }

        .footer-brand-name {
            font-size: 18px;
            font-weight: 800;
            color: white;
            margin-bottom: 10px;
        }

        .footer-brand-desc {
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-col-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #e2e8f0;
            margin-bottom: 16px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-links a {
            font-size: 14px;
            color: #94a3b8;
            text-decoration: none;
            transition: color .15s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            padding-top: 32px;
            border-top: 1px solid #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-copy {
            font-size: 13px;
        }

        .footer-legal {
            display: flex;
            gap: 20px;
        }

        .footer-legal a {
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
        }

        .footer-legal a:hover {
            color: #94a3b8;
        }

        /* ── Mobile nav toggle ─────────────────────────────────────────────── */
        .nav-mobile-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            color: var(--text);
        }

        /* ── Responsive ────────────────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .dash-notification {
                display: none;
            }

            .dash-badge2 {
                inset-inline-start: 0;
            }

            .engine-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .section {
                padding: 64px 0;
            }

            .nav-links,
            .nav-cta .btn-outline {
                display: none;
            }

            .nav-mobile-btn {
                display: block;
            }

            .hero {
                padding: 56px 0 72px;
            }

            .hero-headline {
                font-size: 32px;
            }

            .problem-grid {
                grid-template-columns: 1fr;
            }

            .solution-grid {
                grid-template-columns: 1fr;
            }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .steps-grid::before {
                display: none;
            }

            .metrics-row {
                grid-template-columns: 1fr 1fr;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 420px;
                margin-left: auto;
                margin-right: auto;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero-cta {
                flex-direction: column;
                align-items: flex-start;
            }

            .metrics-row {
                grid-template-columns: 1fr;
            }

            .cta-actions {
                flex-direction: column;
            }

            .container {
                padding: 0 16px;
            }
        }
    </style>
</head>

<body>

    <!-- ══════════════════════════════════════════════════════════════
     NAV
══════════════════════════════════════════════════════════════ -->
    <nav class="nav">
        <div class="container">
            <div class="nav-inner">
                <a href="{{ url('/') }}" class="nav-logo">
                    <div class="nav-logo-icon"><img src="{{ asset('assets_front/images/logo.png') }}" alt=""></div>
                    <span class="nav-logo-name">
                        <span class="logo-growth">Growth</span><span class="logo-loop">Loop</span>
                    </span>
                </a>
                <ul class="nav-links">
                    <li><a href="#how-it-works">{{ __('front.nav_how_it_works') }}</a></li>
                    <li><a href="#features">{{ __('front.nav_features') }}</a></li>
                    <li><a href="#pricing">{{ __('front.nav_pricing') }}</a></li>
                    <li><a href="#testimonials">{{ __('front.nav_reviews') }}</a></li>
                </ul>
                @php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp
                <div class="nav-cta">
                    <div class="lang-switcher">
                        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                               class="lang-btn {{ app()->getLocale() === $localeCode ? 'active' : '' }}"
                               hreflang="{{ $localeCode }}">
                                {{ strtoupper($localeCode) }}
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-outline">{{ __('front.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('front.nav_start_free') }}</a>
                </div>
                <button class="nav-mobile-btn" aria-label="Menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════════════════ -->
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-content">
                    <div class="hero-badge">
                        <span class="badge"><span class="badge-dot"></span> {{ __('front.hero_badge') }}</span>
                    </div>
                    <h1 class="hero-headline">
                        {{ __('front.hero_headline_1') }}<br>
                        <em>{{ __('front.hero_headline_em') }}</em> {{ __('front.hero_headline_2') }}
                    </h1>
                    <p class="hero-sub">{{ __('front.hero_sub') }}</p>
                    <div class="hero-cta">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">{{ __('front.hero_cta_primary') }}</a>
                        <a href="#how-it-works" class="btn btn-outline btn-lg">{{ __('front.hero_cta_secondary') }}</a>
                    </div>
                    <div class="hero-trust">
                        <div class="hero-trust-icons">
                            <div class="hero-trust-icon">☕</div>
                            <div class="hero-trust-icon">🍽️</div>
                            <div class="hero-trust-icon">💅</div>
                            <div class="hero-trust-icon">💪</div>
                            <div class="hero-trust-icon">+</div>
                        </div>
                        <span>{{ __('front.hero_trust_label') }}</span>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="dash-notification">
                        <div class="dash-notification-icon">🎉</div>
                        <div>
                            <div class="dash-notification-text">{{ __('front.dash_notif_title') }}</div>
                            <div class="dash-notification-sub">{{ __('front.dash_notif_sub') }}</div>
                        </div>
                    </div>
                    <div class="dashboard-card">
                        <div class="dash-header">
                            <div class="dash-header-top">
                                <div class="dash-header-title">{{ __('front.dash_biz_name') }}</div>
                                <div class="dash-live"><span class="dash-live-dot"></span> {{ __('front.dash_live') }}</div>
                            </div>
                            <div class="dash-metrics">
                                <div class="dash-metric">
                                    <div class="dash-metric-val">248</div>
                                    <div class="dash-metric-lbl">{{ __('front.dash_metric_members') }}</div>
                                </div>
                                <div class="dash-metric">
                                    <div class="dash-metric-val">+34%</div>
                                    <div class="dash-metric-lbl">{{ __('front.dash_metric_retention') }}</div>
                                </div>
                                <div class="dash-metric">
                                    <div class="dash-metric-val">$4.2k</div>
                                    <div class="dash-metric-lbl">{{ __('front.dash_metric_revenue') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="dash-body">
                            <div class="dash-section-title">{{ __('front.dash_recent_activity') }}</div>
                            <div class="dash-customers">
                                <div class="dash-customer">
                                    <div class="dash-avatar">S</div>
                                    <div>
                                        <div class="dash-cust-name">Sarah M.</div>
                                        <div class="dash-cust-meta">{{ __('front.dash_sarah_meta') }}</div>
                                    </div>
                                    <div class="dash-pts">90 pts</div>
                                </div>
                                <div class="dash-customer">
                                    <div class="dash-avatar">J</div>
                                    <div>
                                        <div class="dash-cust-name">James K.</div>
                                        <div class="dash-cust-meta">{{ __('front.dash_james_meta') }}</div>
                                    </div>
                                    <div class="dash-pts">{{ __('front.dash_reward_pts') }}</div>
                                </div>
                                <div class="dash-customer">
                                    <div class="dash-avatar">L</div>
                                    <div>
                                        <div class="dash-cust-name">Lina H.</div>
                                        <div class="dash-cust-meta">{{ __('front.dash_lina_meta') }}</div>
                                    </div>
                                    <div class="dash-pts">60 pts</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dash-badge2">
                        <div class="dash-badge2-icon">📈</div>
                        <div>
                            <div class="dash-badge2-val">{{ __('front.dash_badge2_val') }}</div>
                            <div class="dash-badge2-lbl">{{ __('front.dash_badge2_lbl') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     LOGOS / BUSINESS TYPES
══════════════════════════════════════════════════════════════ -->
    <div class="logos-bar">
        <div class="container">
            <div class="logos-label">{{ __('front.logos_label') }}</div>
            <div class="logos-row">
                <div class="logo-pill"><span class="logo-pill-icon">☕</span> {{ __('front.logo_coffee') }}</div>
                <div class="logo-pill"><span class="logo-pill-icon">🍽️</span> {{ __('front.logo_restaurant') }}</div>
                <div class="logo-pill"><span class="logo-pill-icon">💅</span> {{ __('front.logo_salon') }}</div>
                <div class="logo-pill"><span class="logo-pill-icon">💪</span> {{ __('front.logo_gym') }}</div>
                <div class="logo-pill"><span class="logo-pill-icon">🛍️</span> {{ __('front.logo_retail') }}</div>
                <div class="logo-pill"><span class="logo-pill-icon">🥗</span> {{ __('front.logo_food_truck') }}</div>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════
     PROBLEM
══════════════════════════════════════════════════════════════ -->
    <section class="section problem">
        <div class="container">
            <div class="text-center container-sm">
                <div class="section-tag">{{ __('front.problem_tag') }}</div>
                <h2 class="section-title">{{ __('front.problem_title') }}</h2>
                <p class="section-sub">{{ __('front.problem_sub') }}</p>
            </div>
            <div class="problem-grid">
                <div class="problem-card">
                    <div class="problem-icon">🚪</div>
                    <div class="problem-title">{{ __('front.problem1_title') }}</div>
                    <div class="problem-text">{{ __('front.problem1_text') }}</div>
                    <div class="problem-stat">68%</div>
                    <div class="problem-stat-lbl">{{ __('front.problem1_stat_lbl') }}</div>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">💸</div>
                    <div class="problem-title">{{ __('front.problem2_title') }}</div>
                    <div class="problem-text">{{ __('front.problem2_text') }}</div>
                    <div class="problem-stat">5-7×</div>
                    <div class="problem-stat-lbl">{{ __('front.problem2_stat_lbl') }}</div>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">🤷</div>
                    <div class="problem-title">{{ __('front.problem3_title') }}</div>
                    <div class="problem-text">{{ __('front.problem3_text') }}</div>
                    <div class="problem-stat">82%</div>
                    <div class="problem-stat-lbl">{{ __('front.problem3_stat_lbl') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     SOLUTION
══════════════════════════════════════════════════════════════ -->
    <section class="section solution" id="features">
        <div class="container">
            <div class="text-center container-sm">
                <div class="section-tag">{{ __('front.solution_tag') }}</div>
                <h2 class="section-title">{{ __('front.solution_title') }}</h2>
                <p class="section-sub">{{ __('front.solution_sub') }}</p>
            </div>
            <div class="solution-grid">
                <div class="solution-features">
                    <div class="feature-item">
                        <div class="feature-icon">📱</div>
                        <div>
                            <div class="feature-title">{{ __('front.feat1_title') }}</div>
                            <div class="feature-text">{{ __('front.feat1_text') }}</div>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">⭐</div>
                        <div>
                            <div class="feature-title">{{ __('front.feat2_title') }}</div>
                            <div class="feature-text">{{ __('front.feat2_text') }}</div>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📊</div>
                        <div>
                            <div class="feature-title">{{ __('front.feat3_title') }}</div>
                            <div class="feature-text">{{ __('front.feat3_text') }}</div>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🔗</div>
                        <div>
                            <div class="feature-title">{{ __('front.feat4_title') }}</div>
                            <div class="feature-text">{{ __('front.feat4_text') }}</div>
                        </div>
                    </div>
                </div>
                <div class="solution-visual">
                    <div class="sol-vis-title">{{ __('front.sol_vis_title') }}</div>
                    <div class="sol-progress-list">
                        <div class="sol-progress-item">
                            <div class="sol-progress-top">
                                <span class="sol-name">Sarah M. — 8 visits</span>
                                <span class="sol-pts">90 / 100 pts</span>
                            </div>
                            <div class="sol-bar-bg"><div class="sol-bar-fill" style="width:90%"></div></div>
                            <div><span class="sol-reward-chip">{{ __('front.sol_almost') }}</span></div>
                        </div>
                        <div class="sol-progress-item">
                            <div class="sol-progress-top">
                                <span class="sol-name">James K. — 12 visits</span>
                                <span class="sol-pts">60 / 100 pts</span>
                            </div>
                            <div class="sol-bar-bg"><div class="sol-bar-fill" style="width:60%"></div></div>
                        </div>
                        <div class="sol-progress-item">
                            <div class="sol-progress-top">
                                <span class="sol-name">Lina H. — 5 visits</span>
                                <span class="sol-pts">40 / 100 pts</span>
                            </div>
                            <div class="sol-bar-bg"><div class="sol-bar-fill" style="width:40%"></div></div>
                        </div>
                        <div class="sol-progress-item">
                            <div class="sol-progress-top">
                                <span class="sol-name">Omar A. — 3 visits</span>
                                <span class="sol-pts">20 / 100 pts</span>
                            </div>
                            <div class="sol-bar-bg"><div class="sol-bar-fill" style="width:20%"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════════════════════════════ -->
    <section class="section how" id="how-it-works">
        <div class="container">
            <div class="text-center container-sm">
                <div class="section-tag">{{ __('front.how_tag') }}</div>
                <h2 class="section-title">{{ __('front.how_title') }}</h2>
                <p class="section-sub">{{ __('front.how_sub') }}</p>
            </div>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-icon-bg">🏪</div>
                    <h3 class="step-title">{{ __('front.step1_title') }}</h3>
                    <p class="step-text">{{ __('front.step1_text') }}</p>
                    <div class="step-time">{{ __('front.step1_time') }}</div>
                </div>
                <div class="step">
                    <div class="step-icon-bg">📲</div>
                    <h3 class="step-title">{{ __('front.step2_title') }}</h3>
                    <p class="step-text">{{ __('front.step2_text') }}</p>
                    <div class="step-time">{{ __('front.step2_time') }}</div>
                </div>
                <div class="step">
                    <div class="step-icon-bg">🔁</div>
                    <h3 class="step-title">{{ __('front.step3_title') }}</h3>
                    <p class="step-text">{{ __('front.step3_text') }}</p>
                    <div class="step-time">{{ __('front.step3_time') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     SMART GROWTH ENGINE
══════════════════════════════════════════════════════════════ -->
    <section class="section engine">
        <div class="container">
            <div class="engine-grid">
                <div>
                    <div class="section-tag">{{ __('front.engine_tag') }}</div>
                    <h2 class="section-title" style="color:white">{{ __('front.engine_title') }}</h2>
                    <p class="section-sub">{{ __('front.engine_sub') }}</p>
                    <div style="margin-top:36px">
                        <div class="engine-features">
                            <div class="engine-feature">
                                <div class="engine-feature-icon">🔍</div>
                                <div>
                                    <div class="engine-feature-title">{{ __('front.engine_feat1_title') }}</div>
                                    <div class="engine-feature-text">{{ __('front.engine_feat1_text') }}</div>
                                </div>
                            </div>
                            <div class="engine-feature">
                                <div class="engine-feature-icon">💡</div>
                                <div>
                                    <div class="engine-feature-title">{{ __('front.engine_feat2_title') }}</div>
                                    <div class="engine-feature-text">{{ __('front.engine_feat2_text') }}</div>
                                </div>
                            </div>
                            <div class="engine-feature">
                                <div class="engine-feature-icon">📅</div>
                                <div>
                                    <div class="engine-feature-title">{{ __('front.engine_feat3_title') }}</div>
                                    <div class="engine-feature-text">{{ __('front.engine_feat3_text') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="engine-visual">
                    <div class="engine-vis-header">
                        <div class="engine-vis-dot"></div>
                        <div class="engine-vis-title">{{ __('front.engine_vis_title') }}</div>
                    </div>
                    <div class="insight-card">
                        <div class="insight-label">{{ __('front.insight1_label') }}</div>
                        <div class="insight-text">{{ __('front.insight1_text') }}</div>
                        <div class="insight-meta">
                            <span class="insight-impact">{{ __('front.insight1_impact') }}</span>
                            <span class="insight-time">{{ __('front.insight1_time') }}</span>
                        </div>
                    </div>
                    <div class="insight-card" style="border-inline-start-color:#f59e0b">
                        <div class="insight-label" style="color:#f59e0b">{{ __('front.insight2_label') }}</div>
                        <div class="insight-text">{{ __('front.insight2_text') }}</div>
                        <div class="insight-meta">
                            <span class="insight-impact" style="background:rgba(245,158,11,.15);color:#fbbf24">{{ __('front.insight2_impact') }}</span>
                            <span class="insight-time">{{ __('front.insight2_time') }}</span>
                        </div>
                    </div>
                    <div class="insight-card" style="border-inline-start-color:#60a5fa">
                        <div class="insight-label" style="color:#60a5fa">{{ __('front.insight3_label') }}</div>
                        <div class="insight-text">{{ __('front.insight3_text') }}</div>
                        <div class="insight-meta">
                            <span class="insight-impact" style="background:rgba(96,165,250,.15);color:#93c5fd">{{ __('front.insight3_impact') }}</span>
                            <span class="insight-time">{{ __('front.insight3_time') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     SOCIAL PROOF
══════════════════════════════════════════════════════════════ -->
    <section class="section proof" id="testimonials">
        <div class="container">
            <div class="text-center container-sm" style="margin-bottom:48px">
                <div class="section-tag">{{ __('front.proof_tag') }}</div>
                <h2 class="section-title">{{ __('front.proof_title') }}</h2>
                <p class="section-sub">{{ __('front.proof_sub') }}</p>
            </div>
            <div class="metrics-row">
                <div class="metric-card">
                    <div class="metric-val">{{ __('front.metric1_val') }}</div>
                    <div class="metric-lbl">{{ __('front.metric1_lbl') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val">{{ __('front.metric2_val') }}</div>
                    <div class="metric-lbl">{{ __('front.metric2_lbl') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val">{{ __('front.metric3_val') }}</div>
                    <div class="metric-lbl">{{ __('front.metric3_lbl') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val">{{ __('front.metric4_val') }}</div>
                    <div class="metric-lbl">{{ __('front.metric4_lbl') }}</div>
                </div>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">{!! __('front.test1_text') !!}</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">R</div>
                        <div>
                            <div class="testimonial-name">{{ __('front.test1_name') }}</div>
                            <div class="testimonial-biz">{{ __('front.test1_biz') }}</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">{!! __('front.test2_text') !!}</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">N</div>
                        <div>
                            <div class="testimonial-name">{{ __('front.test2_name') }}</div>
                            <div class="testimonial-biz">{{ __('front.test2_biz') }}</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">{!! __('front.test3_text') !!}</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">K</div>
                        <div>
                            <div class="testimonial-name">{{ __('front.test3_name') }}</div>
                            <div class="testimonial-biz">{{ __('front.test3_biz') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     PRICING
══════════════════════════════════════════════════════════════ -->
    <section class="section pricing" id="pricing">
        <div class="container">
            <div class="text-center container-sm">
                <div class="section-tag">{{ __('front.pricing_tag') }}</div>
                <h2 class="section-title">{{ __('front.pricing_title') }}</h2>
                <p class="section-sub">{{ __('front.pricing_sub') }}</p>
            </div>
            <div class="pricing-grid">
                <!-- Starter -->
                <div class="pricing-card">
                    <div class="pricing-plan">{{ __('front.plan_starter') }}</div>
                    <div class="pricing-price"><sup>$</sup>0<span>{{ __('front.plan_per_mo') }}</span></div>
                    <div class="pricing-desc">{{ __('front.starter_desc') }}</div>
                    <div class="pricing-divider"></div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_100_customers') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_unlimited_checkins') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_qr') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_basic_rewards') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_portal') }}</li>
                        <li class="pricing-feature off"><span class="pricing-x">–</span> {{ __('front.feat_engine') }}</li>
                        <li class="pricing-feature off"><span class="pricing-x">–</span> {{ __('front.feat_analytics') }}</li>
                        <li class="pricing-feature off"><span class="pricing-x">–</span> {{ __('front.feat_support') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline" style="width:100%;justify-content:center">{{ __('front.btn_get_started') }}</a>
                </div>

                <!-- Growth (featured) -->
                <div class="pricing-card featured">
                    <div class="pricing-popular">{{ __('front.plan_popular') }}</div>
                    <div class="pricing-plan">{{ __('front.plan_growth') }}</div>
                    <div class="pricing-price"><sup>$</sup>29<span>{{ __('front.plan_per_mo') }}</span></div>
                    <div class="pricing-desc">{{ __('front.growth_desc') }}</div>
                    <div class="pricing-divider"></div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_1000_customers') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_unlimited_checkins') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_qr') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_custom_rewards') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_portal') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> <strong>{{ __('front.feat_engine') }}</strong></li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_analytics') }}</li>
                        <li class="pricing-feature off"><span class="pricing-x">–</span> {{ __('front.feat_support') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="width:100%;justify-content:center">{{ __('front.btn_start_trial') }}</a>
                </div>

                <!-- Pro -->
                <div class="pricing-card">
                    <div class="pricing-plan">{{ __('front.plan_pro') }}</div>
                    <div class="pricing-price"><sup>$</sup>79<span>{{ __('front.plan_per_mo') }}</span></div>
                    <div class="pricing-desc">{{ __('front.pro_desc') }}</div>
                    <div class="pricing-divider"></div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_unlimited_customers') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_unlimited_checkins') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_locations') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_custom_rewards') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_portal') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_engine') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_analytics') }}</li>
                        <li class="pricing-feature"><span class="pricing-check">✓</span> {{ __('front.feat_support') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-outline" style="width:100%;justify-content:center">{{ __('front.btn_contact_sales') }}</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     FINAL CTA
══════════════════════════════════════════════════════════════ -->
    <section class="cta-section">
        <div class="container-sm">
            <h2 class="section-title">{!! __('front.cta_title') !!}</h2>
            <p class="section-sub" style="margin-top:14px">{{ __('front.cta_sub') }}</p>
            <div class="cta-actions">
                <a href="{{ route('register') }}" class="btn btn-white btn-xl">{{ __('front.cta_primary') }}</a>
                <a href="{{ route('login') }}" class="btn btn-ghost-white btn-xl">{{ __('front.cta_secondary') }}</a>
            </div>
            <div class="cta-guarantee">
                <span>🔒</span>
                <span>{{ __('front.cta_guarantee') }}</span>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════════════ -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
                        <div style="width:32px;height:32px;background:var(--green);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px">🌱</div>
                        <div class="footer-brand-name">GrowthLoop</div>
                    </div>
                    <div class="footer-brand-desc">{{ __('front.footer_desc') }}</div>
                </div>
                <div>
                    <div class="footer-col-title">{{ __('front.footer_col_product') }}</div>
                    <ul class="footer-links">
                        <li><a href="#how-it-works">{{ __('front.footer_link_how') }}</a></li>
                        <li><a href="#features">{{ __('front.footer_link_features') }}</a></li>
                        <li><a href="#pricing">{{ __('front.footer_link_pricing') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_signup') }}</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">{{ __('front.footer_col_business') }}</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_cafes') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_restaurants') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_salons') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_gyms') }}</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">{{ __('front.footer_col_account') }}</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('login') }}">{{ __('front.footer_link_login') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('front.footer_link_register') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-copy">{{ __('front.footer_copy', ['year' => date('Y')]) }}</div>
                <div class="footer-legal">
                    <a href="#">{{ __('front.footer_privacy') }}</a>
                    <a href="#">{{ __('front.footer_terms') }}</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>