@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">
                    <li>
                        <a href="{{ route('attendance.attendance_record.list') }}" class="nav_link">
                            {{ translate('Attendance Record') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('attendance.timesheet.list') }}" class="nav_link">
                            {{ translate('Timesheet') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('attendance.biometric.list') }}" class="nav_link">
                            {{ translate('Biometric') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('attendance.regularization.list') }}" class="nav_link">
                            {{ translate('Regularization') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('attendance.policy.list') }}" class="nav_link">
                            {{ translate('Policy') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
@endsection
