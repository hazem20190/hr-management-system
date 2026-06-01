@extends('theme.main')

@section('title', translate('Employee Training List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    @include('training.employee_training.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="page-title-box">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="page-title ml-2">{{ translate('Employee Training') }}</h4>
                    </div>

                    <div class="col-md-9">
                        <!-- Can use database-->
                        @include('theme.other_menu', [
                            'menus' => [
                                ['route' => 'training.training_type.list', 'label' => 'Training Types'],
                                ['route' => 'training.training_program.list', 'label' => 'Training Programs'],
                                ['route' => 'training.training_session.list', 'label' => 'Training Sessions'],
                                [
                                    'route' => 'training.training_assessment.list',
                                    'label' => 'Training Assessments',
                                ],
                                // ['route' => 'training.employee_training.list', 'label' => 'Employee Training'],
                            ],
                        ])
                        <div class="page-title-right">
                            <div class="titlemenu" style="padding-right:0px">
                                <a class="btn btn-primary" data-module="employeeTraining"
                                    data-table="#employeeTraining_table" onclick="form_modal(this)"
                                    data-fields='["code","title"]'
                                    data-route-store="{{ route('training.employee_training.store') }}"
                                    data-route-form="{{ route('training.employee_training.form') }}"
                                    data-route-edit="{{ route('training.employee_training.edit', ':id') }}"
                                    data-route-update="{{ route('training.employee_training.update', ':id') }}"><i
                                        class="icon-plus"></i>
                                    {{ translate('Add New') }}</a>
                                <a class="btn btn-primary show_all_btn" data-val="1" onclick="list_all(this)">
                                    <i class="fa fa-list"></i> {{ translate('Show All') }}
                                </a>
                                <a href="#" class="btn btn-primary"
                                    data-url="{{ route('training.employee_training.search_form') }}" data-title="Search"
                                    data-modalwidth="50" onclick="return search_form(this)"
                                    data-route="{{ route('training.employee_training.search_results') }}">
                                    <i class="ti-search"></i>{{ translate('Search') }}
                                </a>
                                <a href="#" class="btn btn-primary clearsearch d-none"
                                    style=" background-color: #ff5d48; border-color: #ff5d48;"
                                    data-url="{{ route('training.employee_training.table') }}"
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
                    <div class="card-box ajax-wrapper" id="employeeTraining_table_wrapper"
                        data-wrapper="employeeTraining_table_wrapper">
                        @include('training.employee_training.table')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
