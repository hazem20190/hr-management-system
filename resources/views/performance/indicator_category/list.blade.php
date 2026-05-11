@extends('theme.main')

@section('title', translate('Indicator Category List'))
@section('css')
    <script type="text/javascript" src="{{ asset(main_path() . 'js/bootstrap-multiselect.js') }}"></script>
    <link rel="stylesheet" href="{{ asset(main_path() . 'css/bootstrap-multiselect.css') }}" type="text/css" />
    <script src="{{ asset(main_path() . 'js/bootstrap3-typeahead.js') }}"></script>
    <script src="{{ asset(main_path() . 'asset/room-reservation/js.js') }}"></script>
    <link href="{{ asset(main_path() . 'asset/room-reservation/style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    @include('performance.indicator_category.modal')
    <div class="content">
        <div class="container-fluid">

            <div class="page-title-box">
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="page-title ml-2">{{ translate('Indicator Category') }}</h4>
                    </div>

                    <div class="col-md-9">
                        <!-- Can use database-->
                        @include('theme.other_menu', [
                            'menus' => [
                                    ['route' => 'performance.employee_review.list', 'label' => 'employee_review'],
                                    ['route' => 'performance.review_cycle.list', 'label' => 'review_cycle'],
                                    ['route' => 'performance.goal_type.list', 'label' => 'goal_type'],
                                    ['route' => 'performance.indicator.list', 'label' => 'indicator'],
                                    ['route' => 'performance.goal.list', 'label' => 'goal'],
                            ],
                        ])
                        <div class="page-title-right">
                            <div class="titlemenu" style="padding-right:0px">
                                <a class="btn btn-primary" data-module="IndicatorCategory"
                                    data-table="#IndicatorCategory_table" onclick="form_modal(this)"
                                    data-fields='["code","title"]'
                                    data-route-store="{{ route('performance.indicator_category.store') }}"
                                    data-route-form="{{ route('performance.indicator_category.form') }}"
                                    data-route-edit="{{ route('performance.indicator_category.edit', ':id') }}"
                                    data-route-update="{{ route('performance.indicator_category.update', ':id') }}"><i
                                        class="icon-plus"></i>
                                    {{ translate('Add New') }}</a>
                                <a class="btn btn-primary show_all_btn" data-val="1" onclick="list_all(this)">
                                    <i class="fa fa-list"></i> {{ translate('Show All') }}
                                </a>
                                <a href="#" class="btn btn-primary"
                                    data-url="{{ route('performance.indicator_category.search_form') }}"
                                    data-title="Search" data-modalwidth="50" onclick="return search_form(this)"
                                    data-route="{{ route('performance.indicator_category.search_results') }}">
                                    <i class="ti-search"></i>{{ translate('Search') }}
                                </a>
                                <a href="#" class="btn btn-primary clearsearch d-none"
                                    style=" background-color: #ff5d48; border-color: #ff5d48;"
                                    data-url="{{ route('performance.indicator_category.table') }}"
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
                    <div class="card-box ajax-wrapper" id="IndicatorCategory_table_wrapper"
                        data-wrapper="IndicatorCategory_table_wrapper">
                        @include('performance.indicator_category.table')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection
