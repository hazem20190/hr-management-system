@extends('theme.main')

@section('title', translate('Payroll Run List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    @include('payroll.payroll_run.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="page-title-box">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="page-title ml-2">{{ translate('Payroll Run') }}</h4>
                    </div>

                    <div class="col-md-9">
                        <!-- Can use database-->
                        {{-- @include('theme.other_menu', [
                            'menus' => [
                                ['route' => 'payroll.payroll_run.list', 'label' => 'Training Types'],
                                ['route' => 'training.employee_training.list', 'label' => 'Employee Training'],
                            ],
                        ]) --}}
                        <div class="page-title-right">
                            <div class="titlemenu" style="padding-right:0px">
                                <a class="btn btn-primary" data-module="payrollRun" data-table="#payrollRun_table"
                                    onclick="form_modal(this)" data-fields='["code","title"]'
                                    data-route-store="{{ route('payroll.payroll_run.store') }}"
                                    data-route-form="{{ route('payroll.payroll_run.form') }}"
                                    data-route-edit="{{ route('payroll.payroll_run.edit', ':id') }}"
                                    data-route-update="{{ route('payroll.payroll_run.update', ':id') }}"><i
                                        class="icon-plus"></i>
                                    {{ translate('Add New') }}</a>
                                <a class="btn btn-primary show_all_btn" data-val="1" onclick="list_all(this)">
                                    <i class="fa fa-list"></i> {{ translate('Show All') }}
                                </a>
                                <a href="#" class="btn btn-primary"
                                    data-url="{{ route('payroll.payroll_run.search_form') }}" data-title="Search"
                                    data-modalwidth="50" onclick="return search_form(this)"
                                    data-route="{{ route('payroll.payroll_run.search_results') }}">
                                    <i class="ti-search"></i>{{ translate('Search') }}
                                </a>
                                <a href="#" class="btn btn-primary clearsearch d-none"
                                    style=" background-color: #ff5d48; border-color: #ff5d48;"
                                    data-url="{{ route('payroll.payroll_run.table') }}"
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
                    <div class="card-box ajax-wrapper" id="payrollRun_table_wrapper"
                        data-wrapper="payrollRun_table_wrapper">
                        @include('payroll.payroll_run.table')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
