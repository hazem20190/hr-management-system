@if ($Regularizations->count())
    <table class="table table-bordered center" id="Regularization_table"
        data-route="{{ route('attendance.regularization.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Clock In') }}</th>
                <th>{{ translate('Clock Out') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Reason') }}</th>
                <th>{{ translate('Requested on') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Regularizations as $item)
                <tr>
                    @if (method_exists($Regularizations, 'currentPage'))
                        <td>{{ ($Regularizations->currentPage() - 1) * $Regularizations->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                    <td style="color: green">{{ $item->clockin }}</td>
                    <td style="color: red">{{ $item->clockout }}</td>
                    <td>
                        @if ($item->status == 'pending')
                            <span class="badge badge-light-warning">{{ translate('Pending') }}</span>
                        @elseif ($item->status == 'approved')
                            <span class="badge badge-success">{{ translate('Approved') }}</span>
                        @elseif ($item->status == 'reject')
                            <span class="badge badge-danger">{{ translate('Rejected') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->reason }}</td>
                    <td>{{ Carbon\Carbon::parse($item->craeted_in)->format('Y-m-d') }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                @if ($item->status == 'pending')
                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('attendance.regularization.change_status', ':id') }}"
                                        data-code = "approved" onclick="change_status(this)">
                                        {{ translate('Approve') }}
                                    </a>
                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('attendance.regularization.change_status', ':id') }}"
                                        data-code="reject" onclick="change_status(this)">
                                        {{ translate('Reject') }}
                                    </a>

                                    <a href="#" class="dropdown-item notify-item" data-module="Regularization"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('attendance.regularization.store') }}"
                                        data-route-form="{{ route('attendance.regularization.form') }}"
                                        data-route-edit="{{ route('attendance.regularization.edit', ':id') }}"
                                        data-route-update="{{ route('attendance.regularization.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                @endif
                                <a href="#" class="dropdown-item notify-item" data-module="Regularization"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('attendance.regularization.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Regularizations, 'links'))
        <div class="pagination-wrapper">
            {{ $Regularizations->appends(['wrapper' => 'Regularization_table_wrapper'])->links() }}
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
