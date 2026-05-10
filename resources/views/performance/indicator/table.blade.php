@if ($Indicators->count())
    <table class="table table-bordered center" id="Indicator_table"
        data-route="{{ route('performance.indicator.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('name') }}</th>
                <th>{{ translate('Category') }}</th>
                <th>{{ translate('Measurement Unit') }}</th>
                <th>{{ translate('Target Value') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($Indicators as $item)
                <tr>
                    @if (method_exists($Indicators, 'currentPage'))
                        <td>{{ ($Indicators->currentPage() - 1) * $Indicators->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->indicatorCategory->name }}</td>
                    <td>{{ $item->measure_unit }}</td>
                    <td>{{ $item->target_value }}</td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->createdAt }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Indicator"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('performance.indicator.store') }}"
                                    data-route-form="{{ route('performance.indicator.form') }}"
                                    data-route-edit="{{ route('performance.indicator.edit', ':id') }}"
                                    data-route-update="{{ route('performance.indicator.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="Indicator"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('performance.indicator.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Indicators, 'links'))
        <div class="pagination-wrapper">
            {{ $Indicators->appends(['wrapper' => 'Indicator_table_wrapper'])->links() }}
        </div>
    @endif
@else
    <div class="col-md-12 col-md-12-padding">
        <div class="box ">
            <div class="box-body">

                <div class="intro text-center">
                    <div class="videoimg"> </div>
                    <h3>{{ translate('Empty List') }}</h3>
                    <p class="text-muted">{{ translate('No Data Found') }}</p>

                </div>
            </div>

            <div class="box-footer clearfix">

            </div>
        </div>
    </div>


@endif
