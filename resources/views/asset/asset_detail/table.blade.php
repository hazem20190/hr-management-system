<style>
    :root {
        --bg: #f4f6fb;
        --surface: #ffffff;
        --border: #eef1f6;
        --border-strong: #e3e8f0;
        --text: #0f172a;
        --text-2: #475569;
        --muted: #94a3b8;
        --label: #94a3b8;
        --primary: #16a34a;
        --primary-50: #f0fdf4;
        --primary-100: #bbf7d0;
        --success: #16a34a;
        --success-50: #ecfdf5;
        --success-100: #d1fae5;
        --warning: #d97706;
        --warning-50: #fffbeb;
        --warning-100: #fef3c7;
        --info: #0ea5e9;
        --info-50: #f0f9ff;
        --info-100: #e0f2fe;
        --radius: 16px;
        --shadow-sm: 0 1px 2px rgba(15, 23, 42, .04);
        --shadow: 0 6px 24px -8px rgba(15, 23, 42, .08), 0 2px 6px -2px rgba(15, 23, 42, .05);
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
        background: var(--bg);
        color: var(--text);
        font-size: 14px;
        line-height: 1.5;
        -webkit-font-smoothing: antialiased;
    }

    /* Top Bar */
    .topbar {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 14px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid var(--border-strong);
        background: var(--surface);
        border-radius: 10px;
        color: var(--text-2);
        font-weight: 500;
        font-size: 13px;
        cursor: pointer;
        text-decoration: none;
        transition: all .15s ease;
    }

    .btn-back:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-50);
    }

    .crumb {
        color: var(--muted);
        font-size: 13px;
    }

    .crumb .sep {
        margin: 0 8px;
        color: var(--border-strong);
    }

    .crumb .current {
        color: var(--text);
        font-weight: 600;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .icon-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid var(--border-strong);
        background: var(--surface);
        color: var(--text-2);
        cursor: pointer;
        transition: all .15s ease;
    }

    .icon-btn:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        background: var(--primary);
        color: #fff;
        border: none;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 4px 12px -2px rgba(22, 163, 74, .35);
    }

    .btn-primary:hover {
        background: #15803d;
    }

    /* Asset Selector Bar */
    .selector-bar {
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #ffffff 100%);
        border-bottom: 1px solid #d1fae5;
        padding: 18px 28px;
    }

    .selector-inner {
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .selector-label {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .selector-label>i {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary);
        color: #fff;
        border-radius: 12px;
        font-size: 18px;
        box-shadow: 0 4px 12px -2px rgba(22, 163, 74, .4);
    }

    .sel-title {
        font-weight: 700;
        color: var(--text);
        font-size: 15px;
    }

    .sel-sub {
        font-size: 12px;
        color: var(--text-2);
        margin-top: 2px;
    }

    .select-wrap {
        position: relative;
        flex: 1;
        max-width: 460px;
        min-width: 260px;
    }

    .select-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 13px;
        pointer-events: none;
    }

    .select-chevron {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary);
        font-size: 12px;
        pointer-events: none;
    }

    .asset-select {
        width: 100%;
        padding: 13px 40px 13px 40px;
        border: 1px solid #bbf7d0;
        background: #fff;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        appearance: none;
        cursor: pointer;
        font-family: inherit;
        box-shadow: 0 2px 8px -2px rgba(22, 163, 74, .12);
        transition: all .15s ease;
    }

    .asset-select:hover {
        border-color: var(--primary);
    }

    .asset-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .15);
    }

    .full-section {
        max-width: 1400px;
        margin: 0 auto 24px;
        padding: 0 24px;
    }

    .container {
        max-width: 1280px;
        margin: 28px auto;
        padding: 0 28px;
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
    }

    /* Sidebar Hero Card */
    .hero-card {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 28px 22px;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 92px;
        height: fit-content;
    }

    .asset-thumb {
        width: 100%;
        aspect-ratio: 1/1;
        border-radius: 14px;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 64px;
        color: var(--primary);
        margin-bottom: 18px;
        position: relative;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: var(--success-50);
        color: var(--success);
        margin-bottom: 12px;
    }

    .status-pill::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success);
    }

    .asset-name {
        font-size: 22px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 4px;
    }

    .asset-cat {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 22px;
    }

    .quick-stats {
        display: grid;
        gap: 14px;
        padding-top: 18px;
        border-top: 1px dashed var(--border-strong);
    }

    .stat-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }

    .stat-row .label {
        color: var(--muted);
    }

    .stat-row .value {
        color: var(--text);
        font-weight: 600;
    }

    /* Main */
    .main {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .card {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .card-head {
        padding: 22px 26px 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title .dot {
        width: 6px;
        height: 22px;
        border-radius: 3px;
        background: var(--primary);
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 4px 0;
        padding: 18px 26px 26px;
    }

    .info-item {
        padding: 14px 18px;
        border-radius: 10px;
        transition: background .15s ease;
    }

    .info-item:hover {
        background: #f8fafc;
    }

    .info-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 14px;
        color: var(--text);
        font-weight: 600;
    }

    .info-value.amount {
        color: var(--primary);
        font-size: 16px;
    }

    .info-sub {
        display: block;
        font-size: 12px;
        color: var(--muted);
        font-weight: 400;
        margin-top: 2px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge.good {
        background: var(--success-50);
        color: var(--success);
    }

    .badge.new {
        background: var(--info-50);
        color: var(--info);
    }

    .badge.warn {
        background: var(--warning-50);
        color: var(--warning);
    }

    .badge.blue {
        background: var(--primary-50);
        color: var(--primary);
    }

    /* Tabs */
    .tabs {
        display: flex;
        gap: 4px;
        padding: 6px;
        background: #f1f5f9;
        border-radius: 12px;
        margin: 0 26px;
    }

    .tab {
        flex: 1;
        padding: 11px 16px;
        border-radius: 8px;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-2);
        cursor: pointer;
        border: none;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .2s ease;
    }

    .tab:hover {
        color: var(--text);
    }

    .tab.active {
        background: var(--surface);
        color: var(--primary);
        box-shadow: 0 2px 6px -1px rgba(15, 23, 42, .08);
    }

    .tab .count {
        background: var(--border-strong);
        color: var(--text-2);
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 11px;
    }

    .tab.active .count {
        background: var(--primary-100);
        color: var(--primary);
    }

    .tab-panel {
        display: none;
        padding: 22px 26px 26px;
    }

    .tab-panel.active {
        display: block;
    }

    /* Depreciation */
    .depreciation-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .dep-cell {
        padding: 16px 18px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid var(--border);
    }

    .dep-cell .info-label {
        margin-bottom: 8px;
    }

    .dep-cell .info-value {
        font-size: 16px;
    }

    .progress-card {
        padding: 20px;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        border: 1px solid #d1fae5;
        border-radius: 12px;
    }

    .progress-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 12px;
    }

    .progress-title {
        font-weight: 700;
        color: var(--text);
        font-size: 14px;
    }

    .progress-pct {
        font-weight: 700;
        color: var(--success);
        font-size: 18px;
    }

    .progress-bar {
        height: 10px;
        background: #fff;
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid #d1fae5;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #22c55e, #16a34a);
        border-radius: 999px;
        box-shadow: 0 1px 4px rgba(22, 163, 74, .4);
    }

    .progress-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        font-size: 12px;
        color: var(--text-2);
    }

    /* Table */
    table.data {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    table.data th {
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--muted);
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        background: #f8fafc;
    }

    table.data th:first-child {
        border-top-left-radius: 10px;
    }

    table.data th:last-child {
        border-top-right-radius: 10px;
        text-align: right;
    }

    table.data td {
        padding: 14px;
        font-size: 13px;
        color: var(--text);
        border-bottom: 1px solid var(--border);
    }

    table.data td:last-child {
        text-align: right;
    }

    table.data tr:last-child td {
        border-bottom: none;
    }

    table.data tr:hover td {
        background: #fafbfc;
    }

    .row-type {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .row-type i {
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-50);
        color: var(--primary);
        border-radius: 8px;
        font-size: 12px;
    }

    .link-btn {
        background: none;
        border: none;
        color: var(--primary);
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        padding: 6px 10px;
        border-radius: 6px;
    }

    .link-btn:hover {
        background: var(--primary-50);
    }

    /* Assignment side card */
    .assign-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #f0f9ff 100%);
        border: 1px solid #dcfce7;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .assign-card .info-label {
        color: var(--primary);
    }

    @media (max-width: 960px) {
        .container {
            grid-template-columns: 1fr;
        }

        .hero-card {
            position: static;
        }

        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .depreciation-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .tabs {
            flex-direction: column;
        }

        .topbar {
            padding: 12px 16px;
        }

        .container {
            padding: 0 16px;
        }
    }
</style>
<!-- Top Bar -->
{{-- <header class="topbar">
    <div class="topbar-left">
        <a href="#" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="crumb">
            Assets <span class="sep">/</span> Vehicles <span class="sep">/</span>
            <span class="current">Honda City 2022</span>
        </div>
    </div>
    <div class="topbar-right">
        <button class="icon-btn" title="Print"><i class="fas fa-print"></i></button>
        <button class="icon-btn" title="Share"><i class="fas fa-share-nodes"></i></button>
        <button class="btn-primary"><i class="fas fa-pen"></i> Edit Asset</button>
    </div>
</header> --}}

<!-- Asset Selector Bar -->
<div class="selector-bar">
    <div class="selector-inner">

        <div class="selector-label">
            <i class="fas fa-boxes-stacked"></i>
            <div>
                <div class="sel-title">{{ translate('Select Asset') }}</div>
                <div class="sel-sub">{{ translate('Choose an asset to view its full details') }}</div>
            </div>
        </div>
        <div class="select-wrap">
            <i class="fas fa-magnifying-glass select-icon"></i>
            <select class="asset-select" id="assetSelect" onchange="window.location.href = this.value">
                @foreach ($asset as $typeId => $group)
                    <optgroup label="{{ $group->first()->assetType->name }}">
                        @foreach ($group as $item)
                            <option value="{{ route('asset.asset_detail.list', ['id' => $item->id]) }}"
                                @selected($assetDetail?->id == $item->id)>
                                {{ $item->name . ' — ' . $item->serial_number }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <i class="fas fa-chevron-down select-chevron"></i>
        </div>
        <div class="topbar-right">
            <button class="icon-btn" title="Print"><i class="fas fa-print"></i></button>
            {{-- <button class="icon-btn" title="Share"><i class="fas fa-share-nodes"></i></button> --}}

            <a href="#" data-id="{{ $asset_id }}" data-module="asset/asset"
                data-route-update="{{ route('asset.asset.update', ':id') }}"
                data-route-form="{{ route('asset.asset.form') }}"
                data-route-edit="{{ route('asset.asset.edit', ':id') }}"
                onclick="open_modal(this, 'modal-lg', '{{ translate('Edit Asset') }}')" class="btn-primary">
                {{ translate('Edit Asset') }} <i class="fas fa-pen"></i>
            </a>
        </div>
        <div class="topbar-left">
            <a href="{{ route('asset.asset.list') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>

<div class="container">

    <!-- Sidebar -->
    <aside class="hero-card">
        {{-- <div class="asset-thumb"><i class="fas fa-car-side"></i></div> --}}
        <span class="status-pill">{{ $assetDetail->status }}</span>
        <h1 class="asset-name">{{ $assetDetail->name }}</h1>
        <div class="asset-cat">{{ $assetDetail->assetType->name . ' . ' . $assetDetail->location }}
        </div>

        <div class="quick-stats">
            <div class="stat-row"><span class="label">{{ translate('Asset Code') }}</span>
                <span class="value">{{ $assetDetail->code }}</span>
            </div>
            <div class="stat-row"><span class="label">{{ translate('Serial #') }}</span>
                <span class="value">{{ $assetDetail->serial_number }}</span>
            </div>
            <div class="stat-row"><span class="label">{{ translate('Condition') }}</span>
                @if ($assetDetail->condition == 'good')
                    <span class="badge good">{{ $assetDetail->condition }}</span>
                @elseif ($assetDetail->condition == 'new')
                    <span class="badge new">{{ $assetDetail->condition }}</span>
                @elseif ($assetDetail->condition == 'fair')
                    <span class="badge blue">{{ $assetDetail->condition }}</span>
                @elseif ($assetDetail->condition == 'poor')
                    <span class="badge warn">{{ $assetDetail->condition }}</span>
                @endif
            </div>
            <div class="stat-row"><span class="label">{{ translate('Current Value') }}</span>
                <span class="value" style="color:var(--primary)">${{ $currentValue }}</span>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main class="main">

        <!-- Overview -->
        <section class="card">
            <div class="card-head">
                <h2 class="card-title"><span class="dot"></span> {{ translate('Asset Overview') }}</h2>
                @if (now()->toDateString() <= $assetDetail->warranty_exp_date)
                    <span class="badge blue">
                        <i class="fas fa-check-circle" style="margin-right:4px"></i>
                        {{ translate('Under Warranty') }}</span>
                @else
                    <span class="badge warn">
                        <i class="fas fa-times-circle" style="margin-right:4px"></i>
                        {{ translate('Warranty Expired') }}
                @endif
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">{{ translate('Serial Number') }}</span>
                    <span class="info-value">{{ $assetDetail->serial_number }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Asset Code') }}</span>
                    <span class="info-value">{{ $assetDetail->code }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Purchase Cost') }}</span>
                    <span class="info-value amount">${{ $assetDetail->purchase_cost }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Purchase Date') }}</span>
                    <span class="info-value">{{ $assetDetail->purchase_date }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Location') }}</span>
                    <span class="info-value"><i class="fas fa-location-dot"
                            style="color:var(--muted);margin-right:6px"></i>{{ $assetDetail->location }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Condition') }}</span>
                    @if ($assetDetail->condition == 'good')
                        <span class="info-value"><span class="badge good">{{ $assetDetail->condition }}</span></span>
                    @elseif ($assetDetail->condition == 'new')
                        <span class="info-value"><span class="badge new">{{ $assetDetail->condition }}</span></span>
                    @elseif ($assetDetail->condition == 'fair')
                        <span class="info-value"><span class="badge blue">{{ $assetDetail->condition }}</span></span>
                    @elseif ($assetDetail->condition == 'poor')
                        <span class="info-value"><span class="badge warn">{{ $assetDetail->condition }}</span></span>
                    @endif
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Warranty') }}</span>
                    <span class="info-value">{{ $assetDetail->warranty_information }}
                        <span class="info-sub">Expires: {{ $assetDetail->warranty_exp_date }}</span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Supplier') }}</span>
                    <span class="info-value">{{ $assetDetail->supplier }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">{{ translate('Description') }}</span>
                    <span class="info-value"
                        style="font-weight:500;color:var(--text-2)">{{ $assetDetail->description }}</span>
                </div>
            </div>
        </section>

    </main>
</div>

<!-- Full-width Tabs -->
<div class="full-section">
    <section class="card">
        <div class="card-head" style="padding-bottom:18px">
            <h2 class="card-title"><span class="dot"></span> {{ translate('Asset Activity') }}</h2>
        </div>
        <div class="tabs" role="tablist">
            <button class="tab active" data-tab="assignments">
                <i class="fas fa-user-check"></i> {{ translate('Assignments') }} <span
                    class="count">{{ $assignments->count() + ($currentAssign ? 1 : 0) }}</span>
            </button>
            <button class="tab" data-tab="maintenance">
                <i class="fas fa-screwdriver-wrench"></i> {{ translate('Maintenance') }} <span
                    class="count">{{ $maintenances->count() }}</span>
            </button>
            <button class="tab" data-tab="depreciation">
                <i class="fas fa-chart-line"></i> {{ translate('Depreciation') }}
            </button>
        </div>

        <!-- Assignments -->
        <div class="tab-panel active" id="tab-assignments">
            @if ($assetDetail->status == 'assigned')
                <div class="assign-card">
                    <div
                        style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
                        <div>
                            <span class="info-label">{{ translate('Currently Assigned To') }}</span>
                            <div style="display:flex;align-items:center;gap:10px;margin-top:6px">
                                <div
                                    style="width:50px;height:50px;border-radius:50%;overflow:hidden;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700">
                                    <img src="{{ main_path() . asset($currentAssign->employee?->profile_image ?? 'images/avatar-1.jpg') }}"
                                        alt="" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                                <div>
                                    <div style="font-weight:700">{{ $currentAssign->employee->name }}</div>
                                    <div style="font-size:12px;color:var(--muted)">Checked out
                                        {{ $currentAssign->checkout_date }}</div>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <span class="badge blue">{{ translate('Assigned') }}</span>
                            <div style="margin-top:8px;font-size:12px;color:var(--text-2);max-width:240px">
                                {{ translate('Asset assigned for regular business use') }}</div>
                        </div>
                    </div>
                </div>
            @endif

            <table class="data">
                <thead>
                    <tr>
                        <th>{{ translate('Employee') }}</th>
                        <th>{{ translate('Check-Out') }}</th>
                        <th>{{ translate('Return') }}</th>
                        <th>{{ translate('Return Condtion') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $item)
                        <tr>
                            <td><span class="row-type"><i class="fas fa-user"></i> {{ $item->employee->name }}</span>
                            </td>
                            <td>{{ $item->checkout_date }}</td>
                            <td>{{ $item->checkin_date }}</td>
                            <td><span class="badge blue">{{ $item->checkin_condition }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Maintenance -->
        <div class="tab-panel" id="tab-maintenance">
            <table class="data">
                <thead>
                    <tr>
                        <th>{{ translate('Type') }}</th>
                        <th>{{ translate('Start Date') }}</th>
                        <th>{{ translate('End Date') }}</th>
                        <th>{{ translate('Status') }}</th>
                        <th>{{ translate('Cost') }}</th>
                        <th>{{ translate('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($maintenances as $item)
                        <tr>
                            <td>
                                <span class="row-type">
                                    @switch($item->maintenance_type)
                                        @case('repair')
                                            <i class="fas fa-wrench"></i>
                                        @break

                                        @case('preventive')
                                            <i class="fas fa-shield"></i>
                                        @break

                                        @case('calibration')
                                            <i class="fas fa-sliders"></i>
                                        @break

                                        @case('software_update')
                                            <i class="fas fa-download"></i>
                                        @break

                                        @case('hardware_upgrade')
                                            <i class="fas fa-microchip"></i>
                                        @break

                                        @default
                                            <i class="fas fa-tools"></i>
                                    @endswitch
                                    {{ $item->maintenance_type }}
                                </span>
                            </td>
                            <td>{{ $item->start_date }}</td>
                            <td>{{ $item->end_date ?? '-' }}</td>
                            @if ($item->end_date)
                                <td><span class="badge good">{{ translate('Completed') }}</span></td>
                            @else
                                <td><span class="badge warn">{{ translate('In Progress') }}</span></td>
                            @endif
                            <td style="font-weight:700;color:var(--text)">${{ $item->cost }}</td>
                            <td>
                                <a href="#" data-id="{{ $item->id }}" data-module="asset/asset-detail"
                                    data-route-update="{{ route('asset.asset_detail.update', ':id') }}"
                                    data-route-form="{{ route('asset.asset_detail.form') }}"
                                    data-route-edit="{{ route('asset.asset_detail.edit', ':id') }}"
                                    onclick="open_modal(this, 'modal-small', '{{ translate('Update Maintenance') }}')"
                                    class="link-btn">
                                    {{ translate('Update') }} <i class="fas fa-arrow-right"
                                        style="font-size:10px"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Depreciation -->
        <div class="tab-panel" id="tab-depreciation">
            <div class="depreciation-grid">
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Depreciation Method') }}</span>
                    <div class="info-value">{{ $assetDetail->depreciation }}</div>
                </div>
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Useful Life') }}</span>
                    <div class="info-value">{{ $assetDetail->useful_life ?? '-' }} {{ translate('Years') }}</div>
                </div>
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Purchase Value') }}</span>
                    <div class="info-value">${{ $assetDetail->purchase_cost }}</div>
                </div>
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Salvage Value') }}</span>
                    <div class="info-value">${{ $assetDetail->salvage_value ?? 0 }}</div>
                </div>
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Current Value') }}</span>
                    <div class="info-value" style="color:var(--primary)">${{ $currentValue }}</div>
                </div>
                <div class="dep-cell">
                    <span class="info-label">{{ translate('Last Calculated') }}</span>
                    <div class="info-value">{{ now()->toDateString() }}</div>
                </div>
            </div>

            <div class="progress-card">
                <div class="progress-head">
                    <div>
                        <div class="progress-title">{{ translate('Depreciation Progress') }}</div>
                        <div style="font-size:12px;color:var(--text-2);margin-top:2px">
                            {{ translate('Based on straight-line over') }}
                            {{ $assetDetail->useful_life }} {{ translate('years') }}</div>
                    </div>
                    <div class="progress-pct">{{ round($depreciationPercentage, 2) }}%</div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:{{ $depreciationPercentage }}%"></div>
                </div>
                <div class="progress-meta">
                    <span>{{ translate('Depreciated') }}: <strong
                            style="color:var(--text)">${{ round($depreciationValue, 2) }}</strong></span>
                    <span>{{ translate('Remaining') }}: <strong
                            style="color:var(--text)">${{ $currentValue }}</strong></span>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.querySelectorAll('.tab').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            document.querySelectorAll('.tab').forEach(b => b.classList.toggle('active', b === btn));
            document.querySelectorAll('.tab-panel').forEach(p => {
                p.classList.toggle('active', p.id === 'tab-' + target);
            });
        });
    });
</script>
