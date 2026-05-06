@if ($Applications->count())
    <table class="table table-bordered" id="Application_table" data-route="{{ route('leave.application.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Leave Type') }}</th>
                <th>{{ translate('Start Date') }}</th>
                <th>{{ translate('End Date') }}</th>
                <th>{{ translate('Days') }}</th>
                <th>{{ translate('Applied On') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($Applications as $item)
                <tr>
                    @if (method_exists($Applications, 'currentPage'))
                        <td>{{ ($Applications->currentPage() - 1) * $Applications->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif

                    <td>{{ $item->employee->name }}</td>
                    <td>{{ $item->leaveType->name }}</td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->end_date }}</td>
                    <td><span class="badge badge-primary">{{ $item->days }}</span> {{ translate(' Days') }}</td>
                    <td>{{ $item->applied_on }}</td>
                    <td>
                        @if ($item->status == 'approved')
                            <span class="badge badge-success">
                                <i class="icon-check-circle"></i> {{ translate('Approved') }}
                            </span>
                        @elseif ($item->status == 'pending')
                            <span class="badge badge-warning">
                                <i class="icon-clock"></i> {{ translate('Pending') }}
                            </span>
                        @elseif ($item->status == 'rejected')
                            <span class="badge badge-danger">
                                <i class="icon-x-circle"></i> {{ translate('Rejected') }}
                            </span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Application"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('leave.application.store') }}"
                                    data-route-form="{{ route('leave.application.form') }}"
                                    data-route-edit="{{ route('leave.application.edit', ':id') }}"
                                    data-route-update_status="{{ route('leave.application.update_status', ':id') }}"
                                    data-route-update="{{ route('leave.application.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                @if ($item->status == 'pending')
                                    <a href="#" class="dropdown-item notify-item text-success"
                                        data-module="Application" data-id="{{ $item->id }}"
                                        data-route="{{ route('leave.application.update_status', ':id') }}"
                                        onclick="change_status(this)">
                                        {{ translate('Approve') }}
                                    </a>
                                    <a href="#" class="dropdown-item notify-item text-danger">
                                        {{ translate('Reject') }}
                                    </a>
                                @endif
                                <a href="#" class="dropdown-item notify-item" data-module="Application"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('leave.application.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Applications, 'links'))
        <div class="pagination-wrapper">
            {{ $Applications->appends(['wrapper' => 'Application_table_wrapper'])->links() }}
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
