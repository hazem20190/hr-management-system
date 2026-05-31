@extends('theme.main')

@section('title', translate('Training Program List'))
@section('css')
    <script program="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" program="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-programahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" program="text/css" />
@endsection
@section('content')

    @include('training.training_program.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="page-title-box">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="page-title ml-2">{{ translate('Training Program') }}</h4>
                    </div>

                    <div class="col-md-9">
                        <!-- Can use database-->
                        @include('theme.other_menu', [
                            'menus' => [
                                // ['route' => 'employee_master.branch.list', 'label' => 'Branch'],
                                // ['route' => 'employee_master.department.list', 'label' => 'Department'],
                                // ['route' => 'employee_master.designation.list', 'label' => 'Designation'],
                                // ['route' => 'organization_structure.holiday.list', 'label' => 'Holiday'],
                                // ['route' => 'organization_structure.announcement.list', 'label' => 'Announcement'],
                            ],
                        ])
                        <div class="page-title-right">
                            <div class="titlemenu" style="padding-right:0px">
                                <a class="btn btn-primary" data-module="trainingprogram" data-table="#trainingprogram_table"
                                    onclick="form_modal(this)" data-fields='["code","title"]'
                                    data-route-store="{{ route('training.training_program.store') }}"
                                    data-route-form="{{ route('training.training_program.form') }}"
                                    data-route-edit="{{ route('training.training_program.edit', ':id') }}"
                                    data-route-update="{{ route('training.training_program.update', ':id') }}"><i
                                        class="icon-plus"></i>
                                    {{ translate('Add New') }}</a>
                                <a class="btn btn-primary show_all_btn" data-val="1" onclick="list_all(this)">
                                    <i class="fa fa-list"></i> {{ translate('Show All') }}
                                </a>
                                <a href="#" class="btn btn-primary"
                                    data-url="{{ route('training.training_program.search_form') }}" data-title="Search"
                                    data-modalwidth="50" onclick="return search_form(this)"
                                    data-route="{{ route('training.training_program.search_results') }}">
                                    <i class="ti-search"></i>{{ translate('Search') }}
                                </a>
                                <a href="#" class="btn btn-primary clearsearch d-none"
                                    style=" background-color: #ff5d48; border-color: #ff5d48;"
                                    data-url="{{ route('training.training_program.table') }}"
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
                    <div class="card-box ajax-wrapper" id="trainingprogram_table_wrapper"
                        data-wrapper="trainingprogram_table_wrapper">
                        @include('training.training_program.table')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
