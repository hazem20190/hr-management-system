<style>
    :root {
        --bg: #f0f4f8;
        --surface: #ffffff;
        --surface-glass: rgba(255, 255, 255, 0.72);
        --border: #e2e8f0;
        --border-strong: #cbd5e1;
        --text: #0f172a;
        --text-2: #475569;
        --muted: #94a3b8;
        --primary: #10b981;
        --primary-50: #ecfdf5;
        --primary-100: #d1fae5;
        --primary-200: #a7f3d0;
        --primary-dark: #059669;
        --accent: #3b82f6;
        --accent-50: #eff6ff;
        --warning: #f59e0b;
        --warning-50: #fffbeb;
        --danger: #ef4444;
        --danger-50: #fef2f2;
        --purple: #8b5cf6;
        --purple-50: #f5f3ff;
        --radius: 20px;
        --radius-sm: 14px;
        --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
        --shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.04), 0 2px 4px -2px rgba(15, 23, 42, 0.04);
        --shadow-lg: 0 10px 15px -3px rgba(15, 23, 42, 0.06), 0 4px 6px -4px rgba(15, 23, 42, 0.04);
        --shadow-xl: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        --shadow-glow: 0 0 20px rgba(16, 185, 129, 0.12);
    }

    * {
        box-sizing: border-box;
    }

    html,
    body {
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #f0f4f8 0%, #e8f0f8 50%, #f0f9f6 100%);
        color: var(--text);
        font-size: 14px;
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
        min-height: 100vh;
    }

    /* Animated background particles */
    .bg-particles {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
        animation: float 20s infinite ease-in-out;
    }

    .particle:nth-child(1) {
        width: 400px;
        height: 400px;
        top: -100px;
        left: -100px;
        animation-delay: 0s;
    }

    .particle:nth-child(2) {
        width: 300px;
        height: 300px;
        top: 40%;
        right: -50px;
        animation-delay: -5s;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.06) 0%, transparent 70%);
    }

    .particle:nth-child(3) {
        width: 250px;
        height: 250px;
        bottom: 10%;
        left: 20%;
        animation-delay: -10s;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.06) 0%, transparent 70%);
    }

    .particle:nth-child(4) {
        width: 350px;
        height: 350px;
        top: 60%;
        right: 20%;
        animation-delay: -15s;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, transparent 70%);
    }

    @keyframes float {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        25% {
            transform: translate(30px, -30px) scale(1.05);
        }

        50% {
            transform: translate(-20px, 20px) scale(0.95);
        }

        75% {
            transform: translate(20px, 10px) scale(1.02);
        }
    }

    /* Top bar */
    .topbar {
        background: var(--surface-glass);
        backdrop-filter: blur(20px) saturate(1.8);
        -webkit-backdrop-filter: blur(20px) saturate(1.8);
        border-bottom: 1px solid rgba(226, 232, 240, 0.6);
        padding: 10px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        font-size: 16px;
        color: var(--text);
        text-decoration: none;
    }

    .brand-icon {
        width: 34px;
        height: 34px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.3);
    }

    .nav-links {
        display: flex;
        gap: 6px;
    }

    .nav-link {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-2);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .nav-link:hover {
        background: var(--primary-50);
        color: var(--primary-dark);
    }

    .nav-link.active {
        background: var(--primary-50);
        color: var(--primary);
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .icon-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-2);
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 13px;
    }

    .icon-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }

    .avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #10b981, #059669);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        border: 2px solid #fff;
        box-shadow: var(--shadow);
    }

    /* Container */
    .wrap {
        position: relative;
        z-index: 1;
        max-width: 1400px;
        margin: 0 auto;
        padding: 2px 10px;
    }

    /* Header section */
    .page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .page-title-wrap {}

    .page-subtitle {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--primary);
        margin-bottom: 6px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--text);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .page-title span {
        color: var(--primary);
    }

    .header-actions {
        display: flex;
        gap: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-ghost {
        background: var(--surface);
        color: var(--text-2);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
    }

    .btn-ghost:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-1px);
        box-shadow: var(--shadow);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: #fff;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
    }

    /* Stats Row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: var(--surface);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        padding: 18px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: var(--shadow-sm);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--primary-200));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-200);
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .stat-icon.green {
        background: var(--primary-50);
        color: var(--primary);
    }

    .stat-icon.blue {
        background: var(--accent-50);
        color: var(--accent);
    }

    .stat-icon.orange {
        background: var(--warning-50);
        color: var(--warning);
    }

    .stat-icon.purple {
        background: var(--purple-50);
        color: var(--purple);
    }

    .stat-value {
        font-size: 22px;
        font-weight: 800;
        color: var(--text);
        margin-bottom: 2px;
        letter-spacing: -0.02em;
    }

    .stat-label {
        font-size: 12px;
        color: var(--muted);
        font-weight: 500;
    }

    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11px;
        font-weight: 600;
        margin-top: 8px;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .stat-trend.up {
        background: var(--primary-50);
        color: var(--primary-dark);
    }

    .stat-trend.down {
        background: var(--danger-50);
        color: var(--danger);
    }

    /* Value Summary Row */
    .value-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .value-card {
        background: var(--surface);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        padding: 18px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
    }

    .value-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .value-card.accent-green {
        border-left: 4px solid var(--primary);
    }

    .value-card.accent-blue {
        border-left: 4px solid var(--accent);
    }

    .value-card.accent-purple {
        border-left: 4px solid var(--purple);
    }

    .value-card .bg-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 52px;
        opacity: 0.04;
        transition: all 0.3s ease;
    }

    .value-card:hover .bg-icon {
        opacity: 0.08;
        transform: scale(1.1);
    }

    .value-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .value-amount {
        font-size: 20px;
        font-weight: 800;
        color: var(--text);
        letter-spacing: -0.02em;
    }

    .value-amount.negative {
        color: var(--danger);
    }

    .value-amount.positive {
        color: var(--primary);
    }

    /* Progress section */
    .progress-section {
        background: var(--surface);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .progress-section::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.06) 0%, transparent 70%);
        pointer-events: none;
    }

    .progress-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .progress-title {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .progress-title .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary);
        box-shadow: 0 0 8px rgba(16, 185, 129, 0.5);
    }

    .progress-badge {
        font-size: 11px;
        font-weight: 700;
        color: var(--primary);
        background: var(--primary-50);
        padding: 4px 12px;
        border-radius: 8px;
    }

    .progress-bar-wrap {
        height: 10px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--primary-200), var(--primary), var(--primary-dark));
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.3);
        position: relative;
        animation: fillProgress 1.5s ease-out forwards;
        width: 0;
    }

    @keyframes fillProgress {
        to {
            width: var(--progress);
        }
    }

    .progress-bar-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }

    .progress-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        font-size: 11px;
        color: var(--muted);
        font-weight: 500;
    }

    .progress-meta .pct {
        color: var(--primary);
        font-weight: 700;
    }

    /* Bento Grid */
    .bento-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .bento-card {
        background: var(--surface);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .bento-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .bento-card-header {
        padding: 16px 20px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .bento-card-title {
        font-size: 13px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .bento-card-title .icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .bento-card-title .icon.green {
        background: var(--primary-50);
        color: var(--primary);
    }

    .bento-card-title .icon.blue {
        background: var(--accent-50);
        color: var(--accent);
    }

    .bento-card-title .icon.orange {
        background: var(--warning-50);
        color: var(--warning);
    }

    .bento-card-title .icon.purple {
        background: var(--purple-50);
        color: var(--purple);
    }

    .bento-link {
        font-size: 11px;
        font-weight: 600;
        color: var(--primary);
        cursor: pointer;
        padding: 5px 8px;
        border-radius: 6px;
        transition: background 0.2s;
        border: none;
        background: none;
    }

    .bento-link:hover {
        background: var(--primary-50);
    }

    .bento-card-body {
        padding: 12px 20px 18px;
    }

    /* List items */
    .list-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
        transition: all 0.2s ease;
    }

    .list-item:last-child {
        border-bottom: none;
    }

    .list-item:hover {
        padding-left: 4px;
    }

    .list-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .list-avatar.green {
        background: var(--primary-50);
        color: var(--primary);
    }

    .list-avatar.blue {
        background: var(--accent-50);
        color: var(--accent);
    }

    .list-avatar.orange {
        background: var(--warning-50);
        color: var(--warning);
    }

    .list-avatar.purple {
        background: var(--purple-50);
        color: var(--purple);
    }

    .list-info {
        flex: 1;
        min-width: 0;
    }

    .list-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .list-sub {
        font-size: 11px;
        color: var(--muted);
        margin-top: 2px;
    }

    .list-meta {
        text-align: right;
        flex-shrink: 0;
    }

    .list-meta .date {
        font-size: 11px;
        color: var(--muted);
    }

    .list-meta .badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        margin-top: 4px;
    }

    .badge-green {
        background: var(--primary-50);
        color: var(--primary);
    }

    .badge-blue {
        background: var(--accent-50);
        color: var(--accent);
    }

    .badge-orange {
        background: var(--warning-50);
        color: var(--warning);
    }

    .badge-red {
        background: var(--danger-50);
        color: var(--danger);
    }

    /* Bar Chart */
    .bar-chart {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .bar-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .bar-label {
        width: 120px;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-2);
        text-align: right;
        flex-shrink: 0;
    }

    .bar-track {
        flex: 1;
        height: 8px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
        position: relative;
    }

    .bar-fill {
        height: 100%;
        border-radius: 999px;
        position: relative;
        animation: growBar 1s ease-out forwards;
        width: 0;
    }

    @keyframes growBar {
        to {
            width: var(--width);
        }
    }

    .bar-fill.green {
        background: linear-gradient(90deg, #34d399, #10b981);
    }

    .bar-fill.blue {
        background: linear-gradient(90deg, #60a5fa, #3b82f6);
    }

    .bar-fill.orange {
        background: linear-gradient(90deg, #fbbf24, #f59e0b);
    }

    .bar-fill.purple {
        background: linear-gradient(90deg, #a78bfa, #8b5cf6);
    }

    .bar-fill.red {
        background: linear-gradient(90deg, #f87171, #ef4444);
    }

    .bar-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        animation: shimmer 2.5s infinite;
    }

    .bar-value {
        width: 36px;
        font-size: 12px;
        font-weight: 700;
        color: var(--text);
        text-align: right;
        flex-shrink: 0;
    }

    /* Bottom row */
    .bottom-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .value-row {
            grid-template-columns: 1fr;
        }

        .bento-grid {
            grid-template-columns: 1fr;
        }

        .bottom-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .stats-row {
            grid-template-columns: 1fr;
        }

        .wrap {
            padding: 20px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
            justify-content: center;
        }

        .bar-label {
            width: 100px;
            font-size: 11px;
        }
    }

    /* Entrance animations */
    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeIn 0.6s ease-out forwards;
    }

    .fade-in-d1 {
        animation-delay: 0.1s;
    }

    .fade-in-d2 {
        animation-delay: 0.2s;
    }

    .fade-in-d3 {
        animation-delay: 0.3s;
    }

    .fade-in-d4 {
        animation-delay: 0.4s;
    }

    .fade-in-d5 {
        animation-delay: 0.5s;
    }

    .fade-in-d6 {
        animation-delay: 0.6s;
    }

    .fade-in-d7 {
        animation-delay: 0.7s;
    }

    .fade-in-d8 {
        animation-delay: 0.8s;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<!-- Background particles -->
<div class="bg-particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<!-- Top Bar -->
{{-- <header class="topbar">
    <div class="topbar-left">
        <a href="#" class="brand">
            <div class="brand-icon"><i class="fas fa-cubes"></i></div>
            AssetPro
        </a>
        <nav class="nav-links">
            <a href="#" class="nav-link active">Dashboard</a>
            <a href="#" class="nav-link">Assets</a>
            <a href="#" class="nav-link">Maintenance</a>
            <a href="#" class="nav-link">Reports</a>
        </nav>
    </div>
    <div class="topbar-right">
        <button class="icon-btn" title="Search"><i class="fas fa-magnifying-glass"></i></button>
        <button class="icon-btn" title="Notifications"><i class="fas fa-bell"></i></button>
        <div class="avatar">JD</div>
    </div>
</header> --}}

<div class="wrap">

    <!-- Page Header -->
    <div class="page-header fade-in">
        <div class="page-title-wrap">
            <div class="page-subtitle">{{ translate('Overview') }}</div>
            <h1 class="page-title">{{ translate('Asset') }} <span>{{ translate('Dashboard') }}</span></h1>
        </div>
        <div class="header-actions">
            {{-- <button class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
            <button class="btn btn-ghost"><i class="fas fa-download"></i> Export</button> --}}

            <a class="btn btn-primary" data-module="asset" data-table="#asset_table"
                onclick="open_modal(this, 'modal-lg', '{{ translate('New Asset') }}')" data-fields='["code","title"]'
                data-route-store="{{ route('asset.asset.store') }}" data-route-form="{{ route('asset.asset.form') }}"
                data-route-edit="{{ route('asset.asset.edit', ':id') }}"
                data-route-update="{{ route('asset.asset.update', ':id') }}">
                <i class="fas fa-plus"></i>
                {{ translate('New Asset') }}</a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card fade-in fade-in-d1">
            <div class="stat-icon orange"><i class="fas fa-wrench"></i></div>
            <div class="stat-value">{{ $underMaintenanceCount }}</div>
            <div class="stat-label">{{ translate('Under Maintenance') }}</div>
            <div class="stat-trend up"><i class="fas fa-arrow-trend-up"></i>
                {{ round(($underMaintenanceCount / $totalAssets) * 100) }}% {{ translate('of total') }}</div>
        </div>
        <div class="stat-card fade-in fade-in-d2">
            <div class="stat-icon blue"><i class="fas fa-user-check"></i></div>
            <div class="stat-value">{{ $assignedCount }}</div>
            <div class="stat-label">{{ translate('Assigned') }}</div>
            <div class="stat-trend up"><i class="fas fa-arrow-trend-up"></i>
                {{ round(($assignedCount / $totalAssets) * 100) }}% {{ translate('of total') }}</div>
        </div>
        <div class="stat-card fade-in fade-in-d3">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value">{{ $underAvailable }}</div>
            <div class="stat-label">{{ translate('Available') }}</div>
            <div class="stat-trend up"><i class="fas fa-arrow-trend-up"></i>
                {{ round(($underAvailable / $totalAssets) * 100) }}% {{ translate('of total') }}</div>
        </div>
        <div class="stat-card fade-in fade-in-d4">
            <div class="stat-icon purple"><i class="fas fa-cubes"></i></div>
            <div class="stat-value">{{ $totalAssets }}</div>
            <div class="stat-label">{{ translate('Total Assets') }}</div>
            <div class="stat-trend up"><i class="fas fa-arrow-trend-up"></i>{{ translate('All registered assets') }}
            </div>
        </div>
    </div>

    <!-- Value Summary -->
    <div class="value-row">
        <div class="value-card accent-green fade-in fade-in-d2">
            <i class="fas fa-chart-line bg-icon"></i>
            <div class="value-label">{{ translate('Total Depreciation') }}</div>
            <div class="value-amount negative">${{ $totalDepreciationValue }}</div>
        </div>
        <div class="value-card accent-blue fade-in fade-in-d3">
            <i class="fas fa-wallet bg-icon"></i>
            <div class="value-label">{{ translate('Total Current Value') }}</div>
            <div class="value-amount">${{ $totalCurrentValue }}</div>
        </div>
        <div class="value-card accent-purple fade-in fade-in-d4">
            <i class="fas fa-coins bg-icon"></i>
            <div class="value-label">{{ translate('Total Purchase Value') }}</div>
            <div class="value-amount">${{ $totalPurchaseCost }}</div>
        </div>
    </div>

    <!-- Depreciation Progress -->
    <div class="progress-section fade-in fade-in-d3">
        <div class="progress-header">
            <h3 class="progress-title"><span class="dot"></span> {{ translate('Depreciation Progress') }}</h3>
            <span class="progress-badge">{{ $depreciationPercent }}% {{ translate('Depreciated') }}</span>
        </div>
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" style="--progress: {{ $depreciationPercent }}%"></div>
        </div>
        <div class="progress-meta">
            <span>{{ translate('Total Depreciation:') }} <span
                    class="pct">${{ $totalDepreciationValue }}</span></span>
            <span>{{ translate('Remaining Value:') }} <span class="pct">${{ $totalCurrentValue }}</span></span>
        </div>
    </div>

    <!-- Bento Grid: Recent Assignments + Asset Distribution -->
    <div class="bento-grid">
        <div class="bento-card fade-in fade-in-d4">
            <div class="bento-card-header">
                <h3 class="bento-card-title">
                    <span class="icon green"><i class="fas fa-clock-rotate-left"></i></span>
                    {{ translate('Recent Assignments') }}
                </h3>
                {{-- <button class="bento-link">{{ translate('View All') }}</button> --}}
            </div>
            <div class="bento-card-body">
                @foreach ($depreciation->take(5) as $item)
                    <div class="list-item">
                        <div class="list-info">
                            <div class="list-title">{{ $item->name }}</div>
                            <div class="list-sub">{{ $item->purchase_date . ' . ' . $item->assetType->name }}</div>
                        </div>
                        <div class="list-meta">
                            @if ($item->status == 'available')
                                <div class="badge badge-green">{{ translate('Available') }}</div>
                            @elseif ($item->status == 'assigned')
                                <div class="badge badge-blue">{{ translate('Assigned') }}</div>
                            @elseif ($item->status == 'under_maintenance')
                                <div class="badge badge-warning">{{ translate('Under Maintenance') }}</div>
                            @elseif ($item->status == 'disposed')
                                <div class="badge badge-danger">{{ translate('Disposed') }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bento-card fade-in fade-in-d5">
            <div class="bento-card-header">
                <h3 class="bento-card-title">
                    <span class="icon blue"><i class="fas fa-chart-pie"></i></span>
                    {{ translate('Asset Distribution') }}
                </h3>
                <a href="{{ route('asset.depreciation.list') }}"><button
                        class="bento-link">{{ translate('View Report') }}</button></a>
            </div>
            <div class="bento-card-body">
                <div class="bar-chart">
                    @foreach ($totalAssetTypes as $index => $item)
                        <div class="bar-item">
                            <span class="bar-label">{{ $item->name }}</span>
                            <div class="bar-track">
                                <div class="bar-fill {{ $colors[$index % count($colors)] }}"
                                    style="--width: {{ ($item->assets->count() / $totalAssets) * 100 }}%">
                                </div>
                            </div>
                            <span class="bar-value">{{ $item->assets->count() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Expiring Warranties + Upcoming Maintenance -->
    <div class="bottom-row">
        <div class="bento-card fade-in fade-in-d6">
            <div class="bento-card-header">
                <h3 class="bento-card-title">
                    <span class="icon orange"><i class="fas fa-shield-halved"></i></span>
                    {{ translate('Expiring Warranties') }}
                </h3>
                {{-- <button class="bento-link">{{ translate('View All') }}</button> --}}
            </div>
            <div class="bento-card-body">
                <div class="list-item">
                    @if ($expiring->count())
                        <div class="bento-card-body">
                            @foreach ($expiring as $item)
                                <div class="list-item">
                                    <div class="list-avatar orange"><i class="fas fa-file-contract"></i></div>
                                    <div class="list-info">
                                        <div class="list-title">{{ $item->name }}</div>
                                        <div class="list-sub">
                                            <span class="text-danger">{{ $item->warranty_exp_date }}</span>
                                            {{ ' . ' . $item->assetType->name }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="list-avatar orange"><i class="fas fa-file-contract"></i></div>
                        <div class="list-info">
                            <div class="list-title">{{ translate('No expiring warranties') }}</div>
                            <div class="list-sub">{{ translate('All assets are covered for now') }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="bento-card fade-in fade-in-d7">
            <div class="bento-card-header">
                <h3 class="bento-card-title">
                    <span class="icon purple"><i class="fas fa-calendar-check"></i></span>
                    {{ translate('Under Maintenance') }}
                </h3>
                {{-- <button class="bento-link">View All</button> --}}
            </div>
            <div class="bento-card-body">
                @foreach ($underMaintenance as $item)
                    <div class="list-item">
                        <div class="list-info">
                            <div class="list-title">{{ $item->name }}</div>
                            <div class="list-sub">{{ $item->start_date . ' to ' . $item->expected_return_date }}</div>
                        </div>
                        <div class="list-meta">
                            @if ($item->maintenance_type == 'repair')
                                <div class="badge badge-red">{{ translate('Repair') }}</div>
                            @elseif ($item->maintenance_type == 'preventive')
                                <div class="badge badge-blue">{{ translate('Preventive') }}</div>
                            @elseif ($item->maintenance_type == 'calibration')
                                <div class="badge badge-purple">{{ translate('Calibration') }}</div>
                            @elseif ($item->maintenance_type == 'software_update')
                                <div class="badge badge-green">{{ translate('Software Update') }}</div>
                            @elseif ($item->maintenance_type == 'hardware_upgrade')
                                <div class="badge badge-orange">{{ translate('Hardware Upgrade') }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<script>
    // Animate progress bars on load
    document.addEventListener('DOMContentLoaded', () => {
        const fills = document.querySelectorAll('.progress-bar-fill, .bar-fill');
        fills.forEach(el => {
            el.style.animation = 'none';
            el.offsetHeight; // trigger reflow
            el.style.animation = '';
        });
    });
</script>
