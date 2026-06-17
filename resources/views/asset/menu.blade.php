@extends('theme.main')
@section('css')
@endsection
@section('content')
    <div class="card-box pt-0" id="filter_div">
        <div class="card-body row menu-list" id="sidebar-menu" style="min-height:75vh">
            <div class="col-sm-3 ">
                <ul class="metismenu report_menu" id="side-menu">
                    <li>
                        <a href="{{ route('asset.asset_type.list') }}" class="nav_link">
                            {{ translate('Asset Type') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('asset.asset.list') }}" class="nav_link">
                            {{ translate('Asset') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('asset.asset_detail.list') }}" class="nav_link">
                            {{ translate('Asset Detail') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('asset.depreciation.list') }}" class="nav_link">
                            {{ translate('Asset Depreciation') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('asset.dashboard.list') }}" class="nav_link">
                            {{ translate('Dashboard') }}<span class="menu-arrow"></span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

    </div>
@endsection
