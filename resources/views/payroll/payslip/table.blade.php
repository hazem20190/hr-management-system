<style>
    :root {
        --brand: #18b480;
        --brand-2: #158f68;
        --brand-soft: #ecfdf5;
        --border: #e2e8f0;
        --border-soft: #f1f5f9;
        --text: #0f172a;
        --muted: #64748b;
        --muted-2: #94a3b8;
        --surface: #ffffff;
        --bg: #f1f5f9;
        --radius: 12px;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: var(--bg);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 13px;
        color: #334155;
        margin: 0;
    }

    /* ─── Page ─── */
    .page-wrap {
        padding: 8px 10px;
        max-width: 1320px;
        margin: 0 auto;
    }

    .page-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .page-head h1 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .head-ico {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #dcfce7;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .crumbs {
        font-size: 11.5px;
        color: var(--muted-2);
    }

    .crumbs b {
        color: var(--text);
        font-weight: 600;
    }

    /* ─── KPIs ─── */
    .kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }

    .kpi {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .k-ico {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex: none;
    }

    .k-net .k-ico {
        background: #dcfce7;
        color: #16a34a;
    }

    .k-paid .k-ico {
        background: #dbeafe;
        color: #2563eb;
    }

    .k-pend .k-ico {
        background: #fef3c7;
        color: #d97706;
    }

    .k-emp .k-ico {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .k-lbl {
        font-size: 10px;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .k-val {
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        margin-top: 2px;
    }

    /* ─── Months ─── */
    .months-strip {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        display: flex;
        gap: 4px;
        padding: 5px;
        margin-bottom: 12px;
        overflow-x: auto;
    }

    .month-cell {
        flex: 1;
        text-align: center;
        padding: 8px 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--muted);
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        min-width: 52px;
        transition: background .15s, color .15s;
    }

    .month-cell small {
        display: block;
        font-size: 9px;
        font-weight: 500;
        opacity: .75;
        margin-top: 1px;
    }

    .month-cell:hover {
        background: var(--border-soft);
        color: var(--text);
        text-decoration: none;
    }

    .month-cell.active {
        background: #16a34a;
        color: #fff;
    }

    .month-cell.active:hover {
        background: #15803d;
        color: #fff;
    }

    /* ─── Toolbar ─── */
    .toolbar {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 10px 14px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .per-page {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .per-page .lbl {
        font-size: 12px;
        color: var(--muted-2);
    }

    .per-page select {
        height: 34px;
        font-size: 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 0 10px;
        background: #fff;
        color: #334155;
        cursor: pointer;
    }

    .toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .search-wrap {
        position: relative;
    }

    .search-wrap input {
        border: 1px solid var(--border);
        border-radius: 8px;
        height: 34px;
        padding: 0 32px 0 12px;
        font-size: 12px;
        width: 240px;
        background: #fff;
        color: #334155;
        transition: border-color .2s, box-shadow .2s;
    }

    .search-wrap input:focus {
        outline: none;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(28, 171, 124, .12);
    }

    .search-wrap .fa-search {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #cbd5e1;
        font-size: 11px;
    }

    .btn-filter {
        background: #fff;
        border: 1px solid var(--border);
        color: #334155;
        font-size: 12px;
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        transition: background .15s;
    }

    .btn-filter:hover {
        background: var(--border-soft);
    }

    .btn-search {
        background: #16a34a;
        color: #fff;
        border: none;
        font-size: 12px;
        height: 34px;
        padding: 0 16px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        transition: background .15s;
    }

    .btn-search:hover {
        background: #15803d;
    }

    /* ─── Table ─── */
    .table-wrap {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }

    table.payslip-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    table.payslip-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: .4px;
        text-transform: uppercase;
        padding: 11px 16px;
        border: none;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    table.payslip-table tbody td {
        padding: 11px 16px;
        border-top: 1px solid var(--border-soft);
        vertical-align: middle;
        font-size: 12.5px;
        color: #334155;
    }

    table.payslip-table tbody tr:hover td {
        background: #f8fafc;
    }

    td.num {
        color: var(--muted-2);
        font-size: 11px;
        font-weight: 600;
    }

    td.amount {
        font-weight: 700;
        color: var(--text);
    }

    /* ─── Employee cell ─── */
    .emp-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .emp-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 11.5px;
        flex: none;
    }

    .av-1 {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .av-2 {
        background: linear-gradient(135deg, #10b981, #22c55e);
    }

    .av-3 {
        background: linear-gradient(135deg, #f97316, #ef4444);
    }

    .av-4 {
        background: linear-gradient(135deg, #0ea5e9, #3b82f6);
    }

    .av-5 {
        background: linear-gradient(135deg, #ec4899, #a855f7);
    }

    .emp-cell .name {
        font-weight: 700;
        font-size: 12.5px;
        color: var(--text);
        line-height: 1.2;
    }

    .emp-cell .eid {
        font-size: 10.5px;
        color: var(--muted-2);
        margin-top: 2px;
    }

    /* ─── Badges ─── */
    .badge-status {
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-transform: uppercase;
        letter-spacing: .2px;
    }

    .badge-status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex: none;
    }

    .b-generated {
        color: #2563eb;
        background: #eff6ff;
        border: 1px solid #dbeafe;
    }

    .b-downloaded {
        color: #7c3aed;
        background: #faf5ff;
        border: 1px solid #e9d5ff;
    }

    .b-pending {
        color: #d97706;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .b-approved {
        color: #16a34a;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .b-paid {
        color: #7c3aed;
        background: #faf5ff;
        border: 1px solid #e9d5ff;
    }

    /* ─── Action buttons ─── */
    .row-acts {
        display: inline-flex;
        gap: 5px;
    }

    .ibt {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        border: 1px solid var(--border);
        background: #fff;
        color: var(--muted);
        text-decoration: none;
        transition: all .15s;
    }

    .ibt:hover {
        background: var(--border-soft);
        text-decoration: none;
    }

    .ibt.view {
        color: #16a34a;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .ibt.view:hover {
        background: #dcfce7;
        color: #15803d;
    }

    .ibt.dl:hover {
        color: #2563eb;
        background: #eff6ff;
        border-color: #dbeafe;
    }

    /* ─── Table footer ─── */
    .table-footer {
        background: #f8fafc;
        border-top: 1px solid var(--border);
        padding: 11px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .footer-info {
        font-size: 12px;
        color: var(--muted);
    }

    .footer-info b {
        color: var(--text);
        font-weight: 600;
    }

    .pager {
        display: flex;
        gap: 4px;
    }

    .pg-btn {
        background: #fff;
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 12px;
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        text-decoration: none;
        transition: all .15s;
    }

    .pg-btn:hover {
        background: var(--border-soft);
        color: var(--text);
        text-decoration: none;
    }

    .pg-btn.active {
        background: #16a34a;
        color: #fff;
        border-color: #16a34a;
    }

    .pg-btn.disabled {
        opacity: .4;
        pointer-events: none;
    }

    /* ─── Overlay ─── */
    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .4);
        z-index: 1040;
        display: none;
    }

    .overlay.show {
        display: block;
    }

    /* ─── Side Panel ─── */
    .side-panel {
        position: fixed;
        top: 0;
        right: -520px;
        width: 440px;
        max-width: 96%;
        height: 100vh;
        background: #fff;
        border-left: 1px solid var(--border);
        z-index: 1050;
        overflow-y: auto;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        transition: right .32s cubic-bezier(.16, 1, .3, 1);
    }

    .side-panel.open {
        right: 0;
    }

    .sp-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .sp-head h5 {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 2px;
    }

    .sp-head small {
        font-size: 11px;
        color: var(--muted-2);
    }

    .sp-acts {
        display: flex;
        gap: 6px;
    }

    .sp-acts a {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 12px;
        cursor: pointer;
        text-decoration: none;
        transition: all .15s;
    }

    .sp-acts a:hover {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
        text-decoration: none;
    }

    .sp-acts a.dl:hover {
        background: #eff6ff;
        color: #2563eb;
        border-color: #dbeafe;
    }

    .sp-acts a.pr:hover {
        background: var(--border-soft);
        color: var(--text);
    }

    /* ─── Emp card in panel ─── */
    .emp-card {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .emp-card .left {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .emp-card .ename {
        font-weight: 700;
        font-size: 13px;
        color: var(--text);
    }

    .emp-card .eid {
        font-size: 10.5px;
        color: var(--muted-2);
        margin-top: 2px;
    }

    .emp-card .rlbl {
        font-size: 9.5px;
        color: var(--muted-2);
        text-transform: uppercase;
        letter-spacing: .3px;
        font-weight: 600;
        text-align: right;
    }

    .emp-card .rval {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text);
        margin-top: 2px;
        text-align: right;
    }

    /* ─── Section in panel ─── */
    .sec-title {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-bottom: none;
        border-radius: 8px 8px 0 0;
        padding: 8px 12px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        color: #64748b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sec-title .fa {
        color: #16a34a;
        font-size: 12px;
    }

    .sec-body {
        border: 1px solid var(--border);
        border-top: none;
        border-radius: 0 0 8px 8px;
        background: #fff;
        overflow: hidden;
    }

    /* ─── Attendance grid ─── */
    .att-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
        padding: 10px;
    }

    .att-cell {
        background: #f8fafc;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        padding: 8px 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
    }

    .att-cell .lbl {
        color: var(--muted);
    }

    .att-cell .val {
        font-weight: 700;
        color: var(--text);
    }

    /* ─── Rows in panel ─── */
    .sp-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 12px;
        border-bottom: 1px solid var(--border-soft);
        font-size: 12px;
    }

    .sp-row:last-child {
        border-bottom: none;
    }

    .sp-row .lbl {
        color: var(--muted);
    }

    .sp-row .val {
        font-weight: 600;
        color: var(--text);
    }

    .sp-row.alt {
        background: #f8fafc;
    }

    .sp-row.tot-g {
        background: #f0fdf4;
    }

    .sp-row.tot-g .lbl,
    .sp-row.tot-g .val {
        color: #16a34a;
        font-weight: 700;
    }

    .sp-row.tot-r {
        background: #fef2f2;
    }

    .sp-row.tot-r .lbl,
    .sp-row.tot-r .val {
        color: #dc2626;
        font-weight: 700;
    }

    .v-g {
        color: #16a34a;
    }

    .v-r {
        color: #dc2626;
    }

    /* ─── Responsive ─── */
    @media (max-width: 900px) {
        .kpis {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .page-wrap {
            padding: 14px;
        }

        .search-wrap input {
            width: 100%;
        }

        .toolbar-right {
            width: 100%;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table.payslip-table {
            min-width: 680px;
        }

        .side-panel {
            width: 95%;
        }

        .ibt.status {
            color: #f59e0b;
            background: #fffbeb;
            border: 1px solid #fde68a;
        }

        .ibt.status:hover {
            background: #fef3c7;
            color: #d97706;
            border-color: #fcd34d;
        }

    }
</style>


<div class="page-wrap">

    <!-- Header -->
    <div class="page-head">
        <h1>
            <span class="head-ico"><i class="fas fa-file-invoice-dollar"></i></span>
            {{ translate('Payslips') }}
        </h1>
        {{-- <div class="crumbs">Payroll &nbsp;/&nbsp; <b>Payslips · May 2026</b></div> --}}
    </div>
    <!-- Months -->
    <div class="months-strip">
        @foreach (range(1, 12) as $m)
            <a class="month-cell {{ (request('month') ?? now()->month) == $m ? 'active' : '' }}"
                href="{{ route('payroll.payslip.list', ['month' => $m]) }}">{{ Illuminate\Support\Carbon::createFromDate(null, $m)->format('F') }}
                @if ((request('month') ?? now()->month) == $m)
                    <small>{{ now()->year }}</small>
                @endif
            </a>
        @endforeach
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <div class="per-page">
            <span class="lbl">Show</span>
            <select>
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
            <span class="lbl">entries</span>
        </div>
        <div class="toolbar-right">
            <div class="search-wrap">
                <input type="text" placeholder="Search employee, ID...">
                <i class="fas fa-search"></i>
            </div>
            <button class="btn-filter"><i class="fas fa-sliders-h"></i> Filters</button>
            <button class="btn-search"><i class="fas fa-search"></i> Search</button>
        </div>
    </div>
    @if ($payslip->count())

        <!-- Table -->
        <div class="table-wrap">
            <table class="payslip-table" id="payslip_table" data-route="{{ route('payroll.payslip.table') }}">
                <thead>
                    <tr>
                        <th style="width:44px">#</th>
                        <th>{{ translate('Employee') }}</th>
                        <th>{{ translate('Pay Date') }} <i class="fas fa-sort" style="color:#cbd5e1;font-size:10px"></i>
                        </th>
                        <th>{{ translate('Net Pay') }}</th>
                        <th>{{ translate('Status') }}</th>
                        <th>{{ translate('Generated On') }} <i class="fas fa-sort"
                                style="color:#cbd5e1;font-size:10px"></i>
                        </th>
                        <th style="width:90px;text-align:right">{{ translate('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payslip as $index => $item)
                        {{-- {{ dd($item->payroll_details) }} --}}
                        <tr>
                            @if ($payslip instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                <td>{{ ($item->currentPage() - 1) * $item->perPage() + $loop->iteration }}
                                </td>
                            @else
                                <td>{{ $loop->iteration }}</td>
                            @endif
                            <td>
                                <div class="emp-cell">
                                    <img src="https://randomuser.me/api/portraits/men/{{ $index }}.jpg"
                                        class="rounded-circle mr-2" width="40" height="40"
                                        alt="Employee {{ $index }}">
                                    <div>
                                        <div class="name">{{ $item->employee_name }}</div>
                                        <div class="eid">{{ $item->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->pay_date }}</td>
                            <td class="amount">${{ $item->payroll_details['net_pay'] ?? '0.00' }}</td>
                            <td>
                                @if (isset($item->payroll_details['status']) && $item->payroll_details['status'] == 'generated')
                                    <span class="badge-status b-generated">
                                        <span class="dot"></span>Generated</span>
                                @elseif (isset($item->payroll_details['status']) && $item->payroll_details['status'] == 'approved')
                                    <span class="badge-status b-approved">
                                        <span class="dot"></span>Approved</span>
                                @else
                                    <span class="badge-status b-paid">
                                        <span class="dot"></span>Paid</span>
                                @endif
                            </td>
                            <td>{{ isset($item->payroll_details['created_at']) ? Illuminate\Support\Carbon::parse($item->payroll_details['created_at'])->format('Y-m-d') : '-' }}
                            </td>

                            <td style="text-align:right">
                                <div class="row-acts">

                                    <a href="#" class="ibt status btn-change-status" title="Change Status"
                                        data-id="{{ $item->payroll_details['id'] ?? '' }}"
                                        data-status="{{ $item->payroll_details['status'] ?? '' }}"
                                        data-route="{{ route('payroll.payslip.update_status', ':id') }}"
                                        onclick="status_modal(this)">
                                        <i class="fas fa-exchange-alt"></i>
                                    </a>

                                    <a href="#" class="ibt view btn-view-payslip"
                                        data-id="{{ $item->employee_id }}">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="#" class="ibt dl" title="Download"><i
                                            class="fas fa-download"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>

            <div class="overlay" id="overlay" onclick="closePanel()"></div>
            @foreach ($payslip as $item)
                <!-- Side Panel -->
                <div class="side-panel" id="panel-{{ $item->employee_id }}">

                    <div class="sp-head">
                        <div>
                            <h5>{{ translate('Pay Stub') }}</h5>
                            <small>{{ ($item->payroll_details['start_period'] ?? 'N/A') . ' -- ' . ($item->payroll_details['end_period'] ?? 'N/A') }}</small>
                        </div>
                        <div class="sp-acts">
                            <a href="#" class="dl" title="Download"><i class="fas fa-download"></i></a>
                            <a href="#" class="pr" title="Print"><i class="fas fa-print"></i></a>
                            <a href="#" onclick="closePanel({{ $item->employee_id }}); return false;"
                                title="Close"><i class="fas fa-times"></i></a>
                        </div>
                    </div>

                    <div class="emp-card">
                        <div class="left">
                            @if ($item->photo)
                                <img class="emp-avatar" src="{{ main_path() . $item->photo }}">
                            @else
                                <img class="emp-avatar" src="{{ main_path() . asset('images/avatar-1.jpg') }}">
                            @endif
                            <div>
                                <div class="ename">{{ $item->employee_name }}</div>
                                <div class="eid">{{ $item->employee_code }}</div>
                            </div>
                        </div>
                        <div>
                            <div class="rlbl">{{ translate('Pay Date') }}</div>
                            <div class="rval">{{ $item->pay_date }}</div>
                        </div>
                    </div>

                    <!-- Attendance -->
                    <div>
                        <div class="sec-title">
                            {{ translate('Attendance') }}
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="sec-body">
                            <div class="att-grid">
                                <div class="att-cell"><span class="lbl">{{ translate('Working Days') }}</span>
                                    <span class="val">{{ $item->payroll_details['working_days'] ?? '-' }}</span>
                                </div>
                                <div class="att-cell"><span class="lbl">{{ translate('Present Days') }}</span>
                                    <span class="val">{{ $item->payroll_details['present_days'] ?? '-' }}</span>
                                </div>
                                <div class="att-cell"><span class="lbl">{{ translate('Absent Days') }}</span>
                                    <span
                                        class="val">{{ isset($item->payroll_details['working_days']) && isset($item->payroll_details['present_days']) ? $item->payroll_details['working_days'] - $item->payroll_details['present_days'] : '-' }}</span>
                                </div>
                                {{-- <div class="att-cell"><span class="lbl">{{ translate('Half Days') }}</span>
                                    <span class="val">5.00</span>
                                </div> --}}
                                <div class="att-cell"><span class="lbl">{{ translate('Paid Leave') }}</span>
                                    <span class="val">{{ $item->payroll_details['paid_leave'] ?? '-' }}</span>
                                </div>
                                <div class="att-cell"><span class="lbl">{{ translate('Unpaid Leave') }}</span>
                                    <span class="val">{{ $item->payroll_details['unpaid_leave'] ?? '-' }}</span>
                                </div>
                                <div class="att-cell"><span class="lbl">{{ translate('LOP Days') }}</span>
                                    <span class="val">{{ $item->payroll_details['lop_days'] ?? '-' }}</span>
                                </div>
                                <div class="att-cell"><span
                                        class="lbl">{{ translate('Effective Paid Days') }}</span>
                                    <span
                                        class="val">{{ isset($item->payroll_details['present_days']) && isset($item->payroll_details['paid_leave']) ? $item->payroll_details['present_days'] + $item->payroll_details['paid_leave'] : '-' }}</span>
                                </div>
                                <div class="att-cell"><span class="lbl">{{ translate('Overtime Hrs') }}</span>
                                    <span class="val">{{ $item->payroll_details['overtime_hours'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gross Pay -->
                    <div>
                        <div class="sec-title">
                            {{ translate('Gross Pay Calculation') }}
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="sec-body">
                            <div class="sp-row"><span class="lbl">{{ translate('Basic Salary') }}</span>
                                <span class="val">${{ $item->payroll_details['basic_salary'] ?? '0.00' }}</span>
                            </div>
                            <div class="sp-row alt"><span class="lbl">{{ translate('Component Earnings') }}</span>
                                <span
                                    class="val v-g">+${{ $item->payroll_details['component_earnings'] ?? '0.00' }}</span>
                            </div>
                            <div class="sp-row"><span class="lbl">{{ translate('Total Earnings') }}</span>
                                <span
                                    class="val">${{ (isset($item->payroll_details['basic_salary']) ? $item->payroll_details['basic_salary'] : 0) + (isset($item->payroll_details['component_earnings']) ? $item->payroll_details['component_earnings'] : 0) }}</span>
                            </div>
                            <div class="sp-row alt"><span class="lbl">{{ translate('LOP Deduction') }}</span>
                                <span class="val v-r">−${{ $item->payroll_details['lop_deduction'] ?? '0.00' }}</span>
                            </div>
                            <div class="sp-row"><span class="lbl">{{ translate('Overtime Earnings') }}</span>
                                <span
                                    class="val v-g">+${{ $item->payroll_details['overtime_amount'] ?? '0.00' }}</span>
                            </div>
                            <div class="sp-row tot-g"><span class="lbl">{{ translate('Gross Pay') }}</span>
                                <span class="val">${{ $item->payroll_details['gross_pay'] ?? '0.00' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings -->
                    <div>
                        <div class="sec-title">
                            {{ translate('Earnings / Allowances') }}
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <div class="sec-body">
                            @foreach ($item->totalEarning as $name => $value)
                                <div class="sp-row"><span class="lbl">{{ translate($name) }}</span>
                                    <span class="val v-g">+${{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Deductions -->
                    <div>
                        <div class="sec-title">
                            {{ translate('Deductions') }}
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <div class="sec-body">
                            @foreach ($item->totalDeduction as $name => $value)
                                <div class="sp-row"><span class="lbl">{{ translate($name) }}</span>
                                    <span class="val v-r">−${{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Net Pay -->
                    <div>
                        <div class="sec-title">
                            {{ translate('Net Pay') }}
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="sec-body">
                            <div class="sp-row tot-g" style="padding: 13px 14px; font-size: 13px;">
                                <span class="lbl">{{ translate('Net Pay (Gross − Deductions)') }}</span>
                                <span class="val">${{ $item->payroll_details['net_pay'] ?? '0.00' }}</span>
                            </div>
                        </div>
                    </div>

                </div><!-- /.side-panel -->
            @endforeach

            <div class="table-footer">
                <div class="footer-info">Showing <b>1</b> to <b>5</b> of <b>10</b> payslips</div>
                <div class="pager">
                    <a href="#" class="pg-btn disabled"><i class="fas fa-chevron-left"></i></a>
                    <a href="#" class="pg-btn active">1</a>
                    <a href="#" class="pg-btn">2</a>
                    <a href="#" class="pg-btn"><i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </div>
    @else
</div><!-- /.page-wrap -->

@if ($payslip instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="pagination-wrapper">
        {{ $payslip->appends(['wrapper' => 'payslip_table_wrapper'])->links() }}
    </div>
@endif

<div class="col-md-12 col-md-12-padding">
    <div class="box ">
        <div class="box-body">

            <div class="intro text-center">
                <div class="videoimg"> </div>
                <h3>{{ translate('Empty List') }}</h3>
                <p class="text-muted">{{ translate('No Data Found') }}</p>

            </div>
        </div>

        <div class="box-footer clearfix">

        </div>
    </div>
</div>

@endif
<script>
    document.querySelectorAll('.btn-view-payslip')
        .forEach(btn => {
            btn.onclick = function(e) {
                e.preventDefault();
                let id = this.dataset.id;
                document.getElementById('panel-' + id).classList.add('open');
                document.getElementById('overlay').classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        });

    function closePanel(id) {
        document.getElementById('panel-' + id).classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.side-panel.open').forEach(panel => {
                panel.classList.remove('open');
            });
            document.getElementById('overlay').classList.remove('show');
            document.body.style.overflow = '';
        }
    });
</script>
