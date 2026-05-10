@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">
                    <li>
                        <a href="{{ route('performance.employee_review.list') }}" class="nav_link">
                            {{ translate('Employee Review') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('performance.indicator_category.list') }}" class="nav_link">
                            {{ translate('Indicator Category') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('performance.indicator.list') }}" class="nav_link">
                            {{ translate('Indicator') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('performance.goal_type.list') }}" class="nav_link">
                            {{ translate('Goal Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('performance.goal.list') }}" class="nav_link">
                            {{ translate('Goal') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('performance.review_cycle.list') }}" class="nav_link">
                            {{ translate('Review Cycle') }}<span class="menu-arrow"></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
@endsection
