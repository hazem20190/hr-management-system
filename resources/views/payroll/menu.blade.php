@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">

                    <li>
                        <a href="{{ route('payroll.payslip.list') }}" class="nav_link">
                            {{ translate('Payslip') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('payroll.payroll_detail.list') }}" class="nav_link">
                            {{ translate('Payroll Detail') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('payroll.payroll_run.list') }}" class="nav_link">
                            {{ translate('Payroll Run') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('payroll.employee_salary.list') }}" class="nav_link">
                            {{ translate('Employee Salary') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('payroll.salary_component.list') }}" class="nav_link">
                            {{ translate('Salary Component') }}<span class="menu-arrow"></span>
                        </a>
                    </li>


                </ul>
            </div>
        </div>

    </div>
@endsection
