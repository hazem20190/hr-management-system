@extends('theme.main')

@section('title', translate('Employee Salary List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    @include('payroll.employee_salary.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="page-title-box">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="page-title ml-2">{{ translate('Employee Salary') }}</h4>
                    </div>

                    <div class="col-md-9">
                        <!-- Can use database-->
                        {{-- @include('theme.other_menu', [
                            'menus' => [
                                ['route' => 'payroll.employee_salary.list', 'label' => 'Training Types'],
                                ['route' => 'training.employee_training.list', 'label' => 'Employee Training'],
                            ],
                        ]) --}}
                        <div class="page-title-right">
                            <div class="titlemenu" style="padding-right:0px">
                                <a class="btn btn-primary" data-module="employeeSalary" data-table="#employeeSalary_table"
                                    onclick="form_modal(this)" data-fields='["code","title"]'
                                    data-route-store="{{ route('payroll.employee_salary.store') }}"
                                    data-route-form="{{ route('payroll.employee_salary.form') }}"
                                    data-route-edit="{{ route('payroll.employee_salary.edit', ':id') }}"
                                    data-route-update="{{ route('payroll.employee_salary.update', ':id') }}"><i
                                        class="icon-plus"></i>
                                    {{ translate('Add New') }}</a>
                                <a class="btn btn-primary show_all_btn" data-val="1" onclick="list_all(this)">
                                    <i class="fa fa-list"></i> {{ translate('Show All') }}
                                </a>
                                <a href="#" class="btn btn-primary"
                                    data-url="{{ route('payroll.employee_salary.search_form') }}" data-title="Search"
                                    data-modalwidth="50" onclick="return search_form(this)"
                                    data-route="{{ route('payroll.employee_salary.search_results') }}">
                                    <i class="ti-search"></i>{{ translate('Search') }}
                                </a>
                                <a href="#" class="btn btn-primary clearsearch d-none"
                                    style=" background-color: #ff5d48; border-color: #ff5d48;"
                                    data-url="{{ route('payroll.employee_salary.table') }}"
                                    onclick="return clear_search(this)">
                                    <i class="icon-plus"></i> {{ translate('Clear Search') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-xl-12">
                    <div class="card-box ajax-wrapper" id="employeeSalary_table_wrapper"
                        data-wrapper="employeeSalary_table_wrapper">
                        @include('payroll.employee_salary.table')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
