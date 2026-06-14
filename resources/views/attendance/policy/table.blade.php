@if ($Policies->count())
    <table class="table table-bordered center" id="Policy_table" data-route="{{ route('attendance.policy.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Policy Name') }}</th>
                <th>{{ translate('Description') }}</th>
                <th>{{ translate('Late Arrival Grace') }}</th>
                <th>{{ translate('Early Departure Grace') }}</th>
                <th>{{ translate('Overtime Grace') }}</th>
                <th>{{ translate('Overtime Rate') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($Policies as $item)
                <tr>
                    @if (method_exists($Policies, 'currentPage'))
                        <td>{{ ($Policies->currentPage() - 1) * $Policies->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->late_grace }} minutes</td>
                    <td>{{ $item->early_grace }} minutes</td>
                    <td>{{ $item->overtime_grace }} hr</td>
                    <td>{{ $item->overtime_rate }} $</td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Policy"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('attendance.policy.store') }}"
                                    data-route-form="{{ route('attendance.policy.form') }}"
                                    data-route-edit="{{ route('attendance.policy.edit', ':id') }}"
                                    data-route-update="{{ route('attendance.policy.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="Policy"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('attendance.policy.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Policies, 'links'))
        <div class="pagination-wrapper">
            {{ $Policies->appends(['wrapper' => 'Policy_table_wrapper'])->links() }}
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
