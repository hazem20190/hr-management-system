@if ($LeaveTypes->count())
    <table class="table table-bordered center" id="LeaveType_table" data-route="{{ route('leave.type.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Leave Type') }}</th>
                <th>{{ translate('Days/Year') }}</th>
                <th>{{ translate('Carry Leave Forward') }}</th>
                <th>{{ translate('Payment Type') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($LeaveTypes as $item)
                <tr>
                    @if (method_exists($LeaveTypes, 'currentPage'))
                        <td>{{ ($LeaveTypes->currentPage() - 1) * $LeaveTypes->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->days_allowed }}</td>
                    <td>
                        @if ($item->carry_forward)
                            <span class="badge badge-success mr-1">{{ translate('Carry Forward') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('No Carry') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->paid_leave)
                            <span class="badge badge-success mr-1">{{ translate('Paid') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Unpaid') }}</span>
                        @endif
                    </td>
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
                                <a href="#" class="dropdown-item notify-item" data-module="LeaveType"
                                    data-id="{{ $item->id }}" data-route-store="{{ route('leave.type.store') }}"
                                    data-route-form="{{ route('leave.type.form') }}"
                                    data-route-edit="{{ route('leave.type.edit', ':id') }}"
                                    data-route-update="{{ route('leave.type.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="LeaveType"
                                    data-id="{{ $item->id }}" data-route="{{ route('leave.type.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($LeaveTypes, 'links'))
        <div class="pagination-wrapper">
            {{ $LeaveTypes->appends(['wrapper' => 'LeaveType_table_wrapper'])->links() }}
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
