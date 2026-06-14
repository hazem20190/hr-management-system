<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<style>
    body {
        background: #f5f7fb;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 13px;
        color: #333;
        direction: ltr;
        text-align: left;
    }

    .page-wrap {
        padding: 2px;
    }

    .btn-green {
        background: #1abc7b;
        border-color: #1abc7b;
        color: #fff;
        font-weight: 500;
    }

    .btn-green:hover {
        background: #159e67;
        border-color: #159e67;
        color: #fff;
    }

    .btn-outline-soft {
        background: #fff;
        border: 1px solid #e3e6ec;
        color: #333;
        font-weight: 500;
    }

    .page-title {
        font-weight: 700;
        font-size: 18px;
    }

    .card-soft {
        background: #fff;
        border: 1px solid #eceff5;
        border-radius: 6px;
        padding: 10px 12px;
        margin-bottom: 10px;
    }

    .filter-bar {
        background: #f7f9fc;
        border: 1px solid #eceff5;
        border-radius: 6px;
        padding: 5px 7px;
    }

    .legend-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 14px;
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
    }

    .legend-bar .item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .search-input {
        border: 1px solid #e3e6ec;
        border-radius: 4px;
        padding-left: 30px;
        height: 34px;
        font-size: 13px;
    }

    .search-wrap {
        position: relative;
    }

    .search-wrap .fa-search {
        position: absolute;
        left: 10px;
        top: 10px;
        color: #9aa1ad;
        font-size: 12px;
    }

    .per-page {
        width: 60px;
        height: 30px;
        font-size: 13px;
    }

    .form-control-sm-soft {
        height: 32px;
        font-size: 13px;
        border: 1px solid #e3e6ec;
        border-radius: 4px;
        background: #fff;
    }

    table.att-table {
        background: #fff;
        border: 1px solid #eceff5;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 0;
        width: 100%;
        table-layout: fixed;
    }

    table.att-table thead th {
        background: #f7f9fc;
        font-weight: 600;
        font-size: 12px;
        color: #4b5563;
        text-align: center;
        vertical-align: middle;
        padding: 8px 4px;
        border: none;
        border-bottom: 1px solid #eceff5;
        white-space: nowrap;
    }

    table.att-table thead th.month-row {
        font-weight: 700;
        color: #1f2937;
        font-size: 13px;
        background: #f7f9fc;
        padding: 10px;
    }

    table.att-table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 10px 4px;
        font-size: 12px;
        border-top: 1px solid #f0f2f6;
        color: #4b5563;
        min-width: 34px;
    }

    table.att-table tbody td.total-cell {
        font-weight: 600;
        color: #374151;
    }

    table.att-table tbody td.emp-cell {
        text-align: left;
        padding: 8px 12px;
        white-space: nowrap;
        position: sticky;
        left: 0;
        background: #fff;
        z-index: 10;
        border-right: 2px solid #eceff5;
    }

    .emp-name {
        font-weight: 600;
        color: #1f2937;
        font-size: 13px;
    }

    .emp-role {
        color: #9aa1ad;
        font-size: 11px;
    }

    .emp-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
        margin-left: 8px;
    }

    .ico-present {
        color: #1abc7b;
    }

    .ico-absent {
        color: #ef4444;
    }

    .ico-half {
        color: #f59e0b;
        font-weight: 600;
    }

    .ico-off {
        color: #cbd5e1;
    }

    .ico-flag {
        color: #ef4444;
    }

    .ico-holiday {
        color: #fbbf24;
    }

    .ico-sub {
        font-size: 9px;
        color: #9aa1ad;
        display: block;
        line-height: 1;
        margin-top: 2px;
    }

    .cell-off {
        background: #f7f9fc;
    }

    .pager {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pager .btn {
        font-size: 12px;
        padding: 4px 10px;
    }

    .pagination-info {
        color: #9aa1ad;
        font-size: 12px;
    }

    .table-scroll {
        overflow-x: auto;
        position: relative;
    }

    .filters-row label {
        font-size: 14px;
        color: #6b7280;
        display: block;
        margin-bottom: 2px;
        font-weight: 500;
    }

    .top-actions .btn {
        font-size: 13px;
        padding: 6px 14px;
        margin-right: 6px;
    }

    .top-actions .btn i {
        margin-left: 4px;
    }

    /* Fix first column */
    table.att-table tr td:first-child,
    table.att-table tr th:first-child {
        position: sticky;
        left: 0;
        z-index: 11;
        background: #fff;
    }

    table.att-table thead tr:first-child th:first-child {
        z-index: 12;
    }
</style>

<div class="page-wrap">
    <!-- Filters card -->
    <div class="card-soft">
        <div class="filter-bar">
            <form action="{{ route('attendance.attendance_record.list') }}" method="GET">

                <div class="row align-items-end filters-row">
                    <div class="col-md-4">
                        <label>Employee</label>
                        <select name="employee_id" class="form-control form-control-sm-soft">
                            <option value="">All Employees</option>
                            @foreach ($filter_employees as $employee)
                                <option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Month</label>
                        <select name="month" class="form-control form-control-sm-soft">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected((request('month') ?? $digitMonth) == $m)>
                                    {{ Illuminate\Support\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Year</label>
                        <select name="year" class="form-control form-control-sm-soft">
                            @for ($y = date('Y'); $y > date('Y') - 5; $y--)
                                <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <button type="submit" class="btn btn-green mr-3" style="height:34px;">
                            {{ translate('Apply Filters') }}
                        </button>
                        <a href="{{ route('attendance.attendance_record.list') }}" class="btn btn-danger mr-2"
                            style="height:34px;">
                            {{ translate('Reset Filters') }}
                        </a>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <!-- Legend -->
    <div class="card-soft">
        <div class="legend-bar" style="justify-content: flex-start;">
            <span class="item">Overtime <i class="fas fa-tint" style="color:#3b82f6;"></i></span>
            <span class="item">Early Departure <i class="fas fa-sign-out-alt" style="color:#ef4444;"></i></span>
            <span class="item">Late <i class="fas fa-clock" style="color:#f59e0b;"></i></span>
            <span class="item">Attendance Not Added <i class="far fa-square" style="color:#9aa1ad;"></i></span>
            <span class="item">Future <i class="fas fa-minus" style="color:#cbd5e1;"></i></span>
            <span class="item">Day Off <i class="far fa-circle" style="color:#cbd5e1;"></i></span>
            <span class="item">Holiday <i class="fas fa-star" style="color:#fbbf24;"></i></span>
            <span class="item">On Leave <i class="fas fa-flag" style="color:#ef4444;"></i></span>
            <span class="item">Half Day <span style="color:#f59e0b; font-weight:700;">½</span></span>
            <span class="item">Absent <i class="fas fa-times" style="color:#ef4444;"></i></span>
            <span class="item">Present <i class="fas fa-check" style="color:#1abc7b;"></i></span>
        </div>
    </div>


    @if ($attendanceRecord->count())

        <!-- Table -->
        <div class="card-soft p-0">
            <div class="table-scroll" style="overflow-x: auto; max-width: 100%; position: relative;">
                <table class="att-table table mb-0" style="min-width: 1800px; width: max-content;"
                    id="attendanceRecord_table" data-route="{{ route('attendance.attendance_record.table') }}">
                    <thead>
                        <tr>
                            <th class="month-row" colspan="32">
                                {{ $year . ' ' . $month }}
                            </th>
                        </tr>
                        <tr>

                            <th
                                style="text-align:left; padding-left:12px; min-width:240px; width:240px;
                               position: sticky; left: 0; z-index: 12; background: #f7f9fc;
                               border-right: 3px solid #d1d5db;">
                                Employee
                            </th>

                            @foreach ($getMonthDays as $day)
                                <th>
                                    <div>{{ $day['day'] }}</div>
                                    <div style="font-weight:400; color:#9aa1ad;">{{ $day['day_name'] }}</div>
                                </th>
                            @endforeach
                            <th
                                style="text-align:center; min-width:90px; width:90px;
                               position: sticky; left: 240px; z-index: 11; background: #f7f9fc;
                               border-right: 2px solid #d1d5db;">
                                Total
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($employees as $employee)
                            <tr>
                                <td class="emp-cell">
                                    <span class="emp-name">{{ $employee->name }}</span>
                                    <div class="emp-role">{{ $employee->code }}</div>
                                    {{-- <img class="emp-avatar" src="{{ $employee?->profile ?? '' }} "alt="" /> --}}
                                </td>

                                @foreach ($getMonthDays as $day)
                                    @php
                                        $attendance = App\Models\attendance\AttendnceRecord::employeeAttendance(
                                            $employee->id,
                                            $day['date']->toDateString(),
                                        );
                                    @endphp
                                    <td class="{{ $day['is_weekend'] ? 'cell-off' : '' }}"
                                        @if ($attendance['id'] != null && !$day['is_weekend'] && !$day['date']->isFuture()) style="cursor:pointer;"
                                            @if ($attendance['source'] === 'biometric')
                                                onclick="alert('{{ translate('Cannot edit biometric attendance') }}')"
                                            @else
                                                data-module="Regularization"
                                                data-id="{{ $attendance['regularization_id'] ?? '' }}"
                                                data-route-store="{{ route('attendance.regularization.store') }}"
                                                data-route-form="{{ route('attendance.regularization.form') }}"
                                                data-route-edit="{{ route('attendance.regularization.edit', ':id') }}"
                                                data-route-update="{{ route('attendance.regularization.update', ':id') }}"
                                                onclick="form_modal(this)" @endif
                                        @endif>
                                        {{-- @php
                                            dump($attendance['late']);
                                            dump($attendance['shiftIn']);
                                            dump($attendance['attendanceIn']);
                                        @endphp --}}
                                        @if ($day['is_weekend'])
                                            <i class="fas fa-ban ico-off"></i>
                                        @elseif (!$attendance['is_leaving'] && $day['date']->isFuture() && !$day['is_weekend'])
                                            {{ '--' }}
                                        @elseif ($attendance['is_leaving'] && $attendance['attendanceIn'] == null)
                                            <i class="fas fa-flag ico-flag"></i>
                                        @elseif (!$attendance['is_leaving'] && $attendance['attendanceIn'] == null && $day['date']->isPast())
                                            <i class="fas fa-times ico-absent"></i>
                                        @elseif ($attendance['late'] <= 0 && $attendance['early'] <= 0)
                                            <i class="fas fa-check ico-present"></i>
                                        @elseif ($attendance['late'] > $policy->late_grace)
                                            <span class="ico-half">½</span>
                                            <span><i class="fas fa-clock" style="color:#f59e0b;"></i></span>
                                        @elseif ($attendance['early'] > $policy->early_grace)
                                            <span class="ico-half">½</span>
                                            <span><i class="fas fa-sign-out-alt" style="color:#ef4444;"></i></span>
                                        @elseif ($attendance['late'] > 1 && $attendance['late'] <= $policy->late_grace)
                                            <span><i class="fas fa-clock" style="color:#f59e0b;"></i></span>
                                        @elseif ($attendance['early'] > 1 && $attendance['early'] <= $policy->early_grace)
                                            <span><i class="fas fa-sign-out-alt" style="color:#ef4444;"></i></span>
                                        @endif

                                        @if ($attendance['overtime'] > 1)
                                            <i class="fas fa-tint" style="color:#3b82f6;"></i>
                                        @endif

                                    </td>
                                @endforeach
                                @php
                                    $workingDays = App\Models\attendance\AttendnceRecord::getWorkingDays(
                                        $year,
                                        $digitMonth,
                                        $employee->id,
                                    );
                                @endphp
                                <td class="total-cell">
                                    {{ $workingDays['attendance_days'] . '/' . $workingDays['working_days'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (method_exists($attendanceRecord, 'links'))
                    <div class="pagination-wrapper">
                        {{ $attendanceRecord->appends(['wrapper' => 'attendanceRecord_table_wrapper'])->links() }}
                    </div>
                @endif
            @else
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
            </div>
        </div>
    @endif
</div>
