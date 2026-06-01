@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">

                    <li>
                        <a href="{{ route('training.training_type.list') }}" class="nav_link">
                            {{ translate('Training Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('training.training_program.list') }}" class="nav_link">
                            {{ translate('Training Program') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('training.training_assessment.list') }}" class="nav_link">
                            {{ translate('Training Assessment') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('training.training_session.list') }}" class="nav_link">
                            {{ translate('Training Session') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('training.employee_training.list') }}" class="nav_link">
                            {{ translate('Employee Training') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

    </div>
@endsection
