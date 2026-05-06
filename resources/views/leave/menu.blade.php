@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">
                    <li>
                        <a href="{{ route('leave.type.list') }}" class="nav_link">
                            {{ translate('Leave Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('leave.policy.list') }}" class="nav_link">
                            {{ translate('Leave Policy') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('leave.application.list') }}" class="nav_link">
                            {{ translate('Leave Application') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('leave.balance.list') }}" class="nav_link">
                            {{ translate('Leave Balance') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

    </div>
@endsection
