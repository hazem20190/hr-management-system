@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">
                    <li>
                        <a href="{{ route('employee_master.branch.list') }}" class="nav_link">
                            {{ translate('Branch') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('employee_master.department.list') }}" class="nav_link">
                            {{ translate('Department') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('employee_master.designation.list') }}" class="nav_link">
                            {{ translate('Designation') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('employee_master.shift.list') }}" class="nav_link">
                            {{ translate('Shift') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('employee_master.employee.list') }}" class="nav_link">
                            {{ translate('Employee') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
@endsection
