<style>
    body {
        background: #f3f4f6;
        font-family:
            -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #111827;
    }

    .wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 2px;
    }

    /* Header */
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .page-head h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        color: #111827;
    }

    .page-head form,
    .head-form {
        margin-left: auto;
    }

    .btn-generate {
        background: #378add;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .btn-generate:hover {
        background: #2c74bf;
        color: #fff;
    }

    /* Filter bar */
    .filter-bar {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        justify-content: space-between;
    }

    .filter-left {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-left select {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 13px;
        min-width: 200px;
        background: #fff;
        cursor: pointer;
    }

    .btn-apply {
        background: #10b981;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-apply:hover {
        background: #059669;
    }

    .btn-reset {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-reset:hover {
        background: #e5e7eb;
    }

    .period-info {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        font-size: 13px;
        color: #4b5563;
        align-items: center;
    }

    .period-info i {
        color: #6b7280;
        margin-right: 5px;
    }

    .freq-badge {
        background: #eff6ff;
        color: #2563eb;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Status */
    .status-completed {
        background-color: #d1fae5;
        color: #10b981;
        padding: 6px 18px;
        border-radius: 30px;
        font-weight: 500;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
    }

    /* Summary cards */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 18px;
    }

    .summary-card {
        border-radius: 12px;
        border: none;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .net-pay-card {
        background: #f0fdf4;
    }

    .deductions-card {
        background: #fef2f2;
    }

    .gross-pay-card {
        background: #ecfdf5;
    }

    .employees-card {
        background: #f0f9ff;
    }

    .summary-card .label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .amount {
        font-size: 1.85rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.1;
    }

    .summary-card .icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .net-pay-card .icon {
        background: #d1fae5;
        color: #10b981;
    }

    .deductions-card .icon {
        background: #fee2e2;
        color: #ef4444;
    }

    .gross-pay-card .icon {
        background: #a7f3d0;
        color: #059669;
    }

    .employees-card .icon {
        background: #dbeafe;
        color: #3b82f6;
    }

    /* Calculation reference */
    .calc-reference {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 18px;
    }

    .calc-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 1rem;
    }

    .calc-icon {
        font-size: 16px;
        color: #378add;
    }

    .calc-title {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
    }

    .calc-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .calc-card {
        border-radius: 8px;
        padding: 14px 16px;
    }

    .calc-card-header {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        font-size: 11px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .calc-formula {
        font-size: 12px;
        color: #1f2937;
        line-height: 1.8;
        display: block;
    }

    .calc-lop {
        background: #eff6ff;
        border-left: 3px solid #378add;
    }

    .calc-lop .calc-card-header i {
        color: #378add;
    }

    .calc-gross {
        background: #f0fdf4;
        border-left: 3px solid #10b981;
    }

    .calc-gross .calc-card-header i {
        color: #10b981;
    }

    .calc-net {
        background: #f5f3ff;
        border-left: 3px solid #7f77dd;
    }

    .calc-net .calc-card-header i {
        color: #7f77dd;
    }

    .entries-head {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px 12px 0 0;
        padding: 14px 18px;
        border-bottom: none;
    }

    .entries-head h5 {
        font-size: 15px;
        font-weight: 600;
        margin: 0 0 2px;
        color: #111827;
    }

    .entries-head small {
        font-size: 12px;
        color: #6b7280;
    }

    .entries-body {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 0 0 12px 12px;
        padding: 0;
    }

    .emp-row {
        border: 1px solid #e5e7eb;
        border-radius: 0;
        background: #fff;
        margin-bottom: 0;
        overflow: hidden;
        position: relative;
    }

    .emp-row:last-child {
        margin-bottom: 0;
    }

    .emp-row-summary {
        list-style: none;
        cursor: pointer;
        padding: 0;
    }

    .emp-row-summary::-webkit-details-marker {
        display: none;
    }

    .emp-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        transition: background 0.2s ease, transform 0.15s ease;
    }

    .emp-header:hover {
        background: #f8fafc;
        transform: translateX(2px);
    }

    .emp-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .emp-info {
        flex: 1;
        min-width: 0;
    }

    .emp-name {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }

    .emp-basic {
        font-size: 12px;
        color: #6b7280;
        margin: 0;
    }

    .emp-stats {
        display: flex;
        gap: 20px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-label {
        font-size: 11px;
        color: #9ca3af;
        display: block;
        margin-bottom: 2px;
        white-space: nowrap;
    }

    .stat-val {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        font-family: monospace;
    }

    .stat-val.green {
        color: #16a34a;
    }

    .stat-val.red {
        color: #dc2626;
    }

    .stat-val.indigo {
        color: #4f46e5;
    }

    .emp-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .btn-toggle {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        border: none;
        background: none;
        color: #10b981;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .btn-toggle:hover {
        background: #f0fdf4;
    }

    .btn-toggle .lbl-less,
    .emp-row-details-open .btn-toggle .lbl-more {
        display: none;
    }

    .emp-row-details-open .btn-toggle .lbl-less {
        display: inline;
    }

    .btn-toggle i {
        transition: transform 0.25s ease;
    }

    .emp-row-details-open .btn-toggle i {
        transform: rotate(180deg);
    }

    .btn-del {
        border: none;
        background: none;
        color: #f87171;
        cursor: pointer;
        padding: 6px;
        border-radius: 6px;
        transition: background 0.15s;
    }

    .btn-del:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .emp-detail {
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
        padding: 0;
        opacity: 0;
        clip-path: inset(0 0 100% 0);
        transition: opacity 0.35s ease-out, clip-path 0.35s ease-out;
        max-height: 0;
        overflow: hidden;
    }

    .emp-row-details-open .emp-detail {
        opacity: 1;
        clip-path: inset(0 0 0 0);
        padding: 16px;
        max-height: 1000px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 12px;
    }

    .detail-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 14px;
    }

    .detail-card.earn {
        border-left: 4px solid #10b981;
        border-radius: 0;
    }

    .detail-card.deduct {
        border-left: 4px solid #ef4444;
        border-radius: 0;
    }

    .detail-title {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }

    .detail-title.earn {
        color: #10b981;
    }

    .detail-title.deduct {
        color: #ef4444;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        padding: 3px 0;
    }

    .detail-row span:first-child {
        color: #6b7280;
    }

    .detail-row span:last-child {
        font-family: monospace;
        font-weight: 500;
        color: #111827;
    }

    .detail-row.total {
        border-top: 1px solid #f3f4f6;
        margin-top: 6px;
        padding-top: 6px;
    }

    .detail-row.total span:first-child {
        font-weight: 600;
        color: #374151;
    }

    .detail-row.total span:last-child {
        color: #10b981;
        font-weight: 700;
    }

    .attend-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 14px;
    }

    .attend-title {
        font-size: 11px;
        font-weight: 600;
        color: #9ca3af;
        letter-spacing: 0.06em;
        margin: 0 0 10px;
    }

    .attend-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
    }

    .attend-item {
        text-align: center;
        padding: 12px 8px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 72px;
    }

    .attend-item.neutral {
        background: #f3f4f6;
    }

    .attend-item.success {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .attend-item.danger {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .attend-item.warning {
        background: #fff7ed;
        border-color: #fed7aa;
    }

    .attend-item.info {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .attend-lbl {
        font-size: 11px;
        color: #6b7280;
        display: block;
        margin-bottom: 6px;
    }

    .attend-val {
        font-size: 14px;
        font-weight: 700;
        font-family: monospace;
        display: block;
        background: transparent !important;
        line-height: 1.2;
        width: auto;
        height: auto;
        padding: 0;
        margin: 0;
    }

    .attend-val.neutral {
        color: #374151;
    }

    .attend-val.success {
        color: #16a34a;
    }

    .attend-val.danger {
        color: #dc2626;
    }

    .attend-val.warning {
        color: #d97706;
    }

    .attend-val.info {
        color: #2563eb;
    }

    .emp-cnt-badge {
        background: #eff6ff;
        color: #2563eb;
        padding: 2px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-right: 6px;
    }

    /* McCarthy utilities */
    .ml-1 {
        margin-left: 0.25rem;
    }

    .mr-1 {
        margin-right: 0.25rem;
    }

    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .emp-stats {
            display: none;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .attend-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .calc-grid {
            grid-template-columns: 1fr;
        }

        .filter-bar {
            justify-content: center;
        }

        .filter-left {
            width: 100%;
            justify-content: center;
        }

        .filter-left select {
            width: 100%;
            min-width: auto;
        }

        .period-info {
            width: 100%;
            justify-content: center;
            text-align: center;
        }


        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
        }

        .page-head form,
        .head-form {
            margin-left: auto;
            display: flex;
            margin-right: 0;
        }

        .btn-generate {
            width: auto;
            justify-content: center;
        }
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="wrap">
    <!-- Header -->
    @if ($payrollRun->status == 'draft')
        <form action="{{ route('payroll.payroll_detail.store') }}" method="post">
            <div class="page-head">
                <h2>{{ $payrollRun->name }}</h2>
                @csrf
                <input type="hidden" name="payroll_run_id" value="{{ $payrollRun->id }}">
                <button class="btn-generate" type="submit" onclick="save_modal_data(this)">
                    <i class="fas fa-cogs"></i> {{ translate('Generate Payroll') }}
                </button>
            </div>
        </form>
    @else
        <div class="page-head">
            <h2>{{ $payrollRun->name }}</h2>
        </div>
    @endif

    <!-- Filter bar -->
    <div class="filter-bar">
        <div class="filter-left">
            <form action="{{ route('payroll.payroll_detail.list') }}" method="GET">
                <select name="id">
                    @foreach ($payrollRuns as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-apply ml-1">
                    {{ translate('Apply') }}
                </button>
            </form>
        </div>

        <div class="period-info">
            <span><i class="far fa-calendar-alt"></i> <strong>{{ translate('Pay Period') }}:</strong>
                {{ $payrollRun->start_date }} —
                {{ $payrollRun->end_date }}</span>
            <span><i class="far fa-money-bill-alt"></i> <strong>{{ translate('Pay Date') }}:</strong>
                {{ $payrollRun->pay_date }}</span>
            <span class="freq-badge">{{ $payrollRun->payroll_frequency }}</span>
        </div>
        <div>
            <span class="status-completed">
                @if ($payrollRun->status == 'completed')
                    <i class="fas fa-check-circle mr-1"></i> {{ translate('Completed') }}
                @else
                    <i class="fas fa-check-circle mr-1"></i> {{ translate('Draft') }}
                @endif
            </span>
        </div>
    </div>

    <!-- Summary cards -->
    <div class="summary-grid">
        <div class="summary-card net-pay-card">
            <div>
                <div class="label">{{ translate('Net Pay') }}</div>
                <div class="amount">${{ $netPay }}</div>
            </div>
            <div class="icon"><i class="fas fa-wallet"></i></div>
        </div>
        <div class="summary-card deductions-card">
            <div>
                <div class="label">{{ translate('Total Deductions') }}</div>
                <div class="amount">${{ $totalDeduction }}</div>
            </div>
            <div class="icon"><i class="fas fa-minus-circle"></i></div>
        </div>
        <div class="summary-card gross-pay-card">
            <div>
                <div class="label">{{ translate('Gross Pay') }}</div>
                <div class="amount">${{ $grossPay }}</div>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
        </div>
        <div class="summary-card employees-card">
            <div>
                <div class="label">{{ translate('Total Employees') }}</div>
                <div class="amount">{{ $totalEmployee }}</div>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>

    <!-- Calculation reference -->
    <div class="calc-reference">
        <div class="calc-header">
            <i class="fas fa-calculator calc-icon"></i>
            <span class="calc-title">{{ translate('Payroll Calculation Reference') }}</span>
        </div>
        <div class="calc-grid">
            <div class="calc-card calc-lop">
                <div class="calc-card-header">
                    <i class="fas fa-minus-circle"></i> {{ translate('LOP Days') }}
                </div>
                <span class="calc-formula">{{ translate('(Basic Salary ÷ Working Days) × LOP Days') }}</span>
            </div>
            <div class="calc-card calc-gross">
                <div class="calc-card-header">
                    <i class="fas fa-plus-circle"></i> {{ translate('Gross Pay') }}
                </div>
                <span class="calc-formula">{{ translate('Basic Salary + Total Earnings + Overtime') }}</span>
            </div>
            <div class="calc-card calc-net">
                <div class="calc-card-header">
                    <i class="fas fa-wallet"></i> {{ translate('Net Pay') }}
                </div>
                <span class="calc-formula">{{ translate('Gross Pay − Deductions − Unpaid Leave − LOP') }}</span>
            </div>
        </div>
    </div>

    <!-- Employee Payroll Entries -->
    <div class="entries-head">
        <h5>{{ translate('Employee Payroll Entries') }}</h5>
        <small><span
                class="emp-cnt-badge">{{ count($employees) }}</span>{{ translate('employees in this payroll run') }}</small>
    </div>
    <div class="entries-body">
        @foreach ($employees as $employee)
            <div class="emp-row" data-employee-id="{{ $employee->id }}">
                <div class="emp-header" role="button" tabindex="0">
                    <img class="emp-avatar" src="https://i.pravatar.cc/80?img={{ $employee->id % 70 }}"
                        alt="{{ $employee->name }}" />
                    <div class="emp-info">
                        <p class="emp-name">{{ $employee->name }}</p>
                        <p class="emp-basic">
                            {{ translate('Basic') }}: ${{ $employee->payroll['basic_salary'] }}
                        </p>
                    </div>
                    <div class="emp-stats">
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('Working Days') }}</span><span
                                class="stat-val">{{ $employee->payroll['working_days'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('Present') }}</span><span
                                class="stat-val green">{{ $employee->payroll['present_days'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('LOP') }}</span><span
                                class="stat-val red">{{ $employee->payroll['lop_days'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('Gross Pay') }}</span><span
                                class="stat-val">${{ $employee->payroll['gross_pay'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('Deductions') }}</span><span
                                class="stat-val red">${{ $employee->payroll['total_deduction'] }}</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">{{ translate('Net Pay') }}</span><span
                                class="stat-val indigo">${{ $employee->payroll['net_pay'] }}</span>
                        </div>
                    </div>

                    <div class="emp-actions">
                        <button class="btn-toggle" type="button">
                            <i class="fas fa-chevron-down"></i>
                            <span class="lbl-more">{{ translate('More') }}</span>
                            <span class="lbl-less">{{ translate('Less') }}</span>
                        </button>
                        {{-- <button class="btn-del" type="button" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button> --}}
                    </div>
                </div>
                <div class="emp-detail">
                    <div class="detail-grid">
                        <div class="detail-card earn">
                            <div class="detail-title earn">{{ translate('EARNINGS') }}</div>
                            <div class="detail-row">
                                <span>{{ translate('Basic Salary') }}</span><span>${{ $employee->payroll['basic_salary'] }}</span>
                            </div>
                            <div class="detail-row">
                                <span>{{ translate('Component Earnings') }}</span><span>${{ $employee->payroll['total_earninig'] }}</span>
                            </div>
                            <div class="detail-row">
                                <span>{{ translate('Overtime') }}</span><span>${{ $employee->payroll['overtime'] }}</span>
                            </div>
                            <div class="detail-row total">
                                <span>{{ translate('Gross Pay') }}</span><span>${{ $employee->payroll['gross_pay'] }}</span>
                            </div>
                        </div>
                        <div class="detail-card deduct">
                            <div class="detail-title deduct">{{ translate('DEDUCTIONS') }}</div>
                            <div class="detail-row">
                                <span>{{ translate('LOP Deduction') }} ({{ $employee->payroll['lop_days'] }}
                                    {{ translate('days') }})</span><span>${{ $employee->payroll['lop_amount'] }}</span>
                            </div>
                            <div class="detail-row">
                                <span>{{ translate('Unpaid Leave') }} ({{ $employee->payroll['unpaid_leaves'] }}
                                    {{ translate('days') }})</span><span>${{ $employee->payroll['unpaid_amount'] }}</span>
                            </div>
                            <div class="detail-row">
                                <span>{{ translate('Component Deductions') }}</span>
                                <span>${{ $employee->payroll['total_deduction'] }}</span>
                            </div>
                            <div class="detail-row total">
                                <span>{{ translate('Net Pay') }}</span><span>${{ $employee->payroll['net_pay'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="attend-card">
                        <p class="attend-title">{{ translate('ATTENDANCE SUMMARY') }}</p>
                        <div class="attend-grid">
                            <div class="attend-item neutral">
                                <span class="attend-lbl">{{ translate('Working Days') }}</span><span
                                    class="attend-val neutral">{{ $employee->payroll['working_days'] }}</span>
                            </div>
                            <div class="attend-item success">
                                <span class="attend-lbl">{{ translate('Present Days') }}</span><span
                                    class="attend-val success">{{ $employee->payroll['present_days'] }}</span>
                            </div>
                            <div class="attend-item danger">
                                <span class="attend-lbl">{{ translate('LOP Days') }}</span><span
                                    class="attend-val danger">{{ $employee->payroll['lop_days'] }}</span>
                            </div>
                            <div class="attend-item warning">
                                <span class="attend-lbl">{{ translate('Unpaid Leave') }}</span><span
                                    class="attend-val warning">{{ $employee->payroll['unpaid_leaves'] }}</span>
                            </div>
                            <div class="attend-item info">
                                <span class="attend-lbl">{{ translate('OT Hours') }}</span><span
                                    class="attend-val info">{{ $employee->payroll['overtimeHours'] }}</span>
                            </div>
                            <div class="attend-item success">
                                <span class="attend-lbl">{{ translate('OT Amount') }}</span><span
                                    class="attend-val success">${{ $employee->payroll['overtime'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
<script>
    // استخدام div بدلاً من details للتحكم الكامل في motion
    document.addEventListener('DOMContentLoaded', function() {
        const empRows = document.querySelectorAll('.emp-row');

        empRows.forEach(empRow => {
            const empHeader = empRow.querySelector('.emp-header');
            const btnToggle = empRow.querySelector('.btn-toggle');
            const empDetail = empRow.querySelector('.emp-detail');

            // toggle function مع motion
            function toggleDetail() {
                const isOpen = empRow.classList.contains('emp-row-details-open');

                if (!isOpen) {
                    // فتح
                    empRow.classList.add('emp-row-details-open');
                } else {
                    // إغلاق
                    empRow.classList.remove('emp-row-details-open');
                }
            }

            // click على الـ header
            empHeader.addEventListener('click', toggleDetail);

            // click على الـ btn-toggle
            btnToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleDetail();
            });

            // keyboard support
            empHeader.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleDetail();
                }
            });
        });
    });

    function erp_msg_show(msg, type) {
        type = type || 'success';
        var $msgDiv = $('.top-msg-2');
        $msgDiv.removeClass('success error').addClass(type);
        $('#top-msg-ajax-content').text(msg);
        $msgDiv.show();
        setTimeout(function() {
            $msgDiv.fadeOut();
        }, 3000);
    }
</script>
