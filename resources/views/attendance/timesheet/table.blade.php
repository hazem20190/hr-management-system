@if ($Timesheets->count())
    <table class="table table-bordered center" id="Timesheet_table" data-route="{{ route('attendance.timesheet.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Hours') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Submitted On') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($Timesheets as $item)
                <tr>
                    @if (method_exists($Timesheets, 'currentPage'))
                        <td>{{ ($Timesheets->currentPage() - 1) * $Timesheets->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif

                    <td class="align-middle py-2">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px; height:32px;">
                                @if ($item->employee->profile_image)
                                    <img src="{{ main_path() . asset('storage/' . $item->employee->profile_image) }}"
                                        class="rounded-circle w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div
                                        class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center w-100 h-100 fw-bold">
                                        {{ strtoupper(substr($item->employee->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <span class="fw-medium ml-1"> {{ $item->employee->name ?? 'Unknown' }} </span>
                        </div>
                    </td>

                    <td>{{ Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                    <td>{{ $item->hours }}</td>
                    <td>
                        @if ($item->status == 'approved')
                            <span class="badge badge-success">{{ translate('Approved') }}</span>
                        @elseif ($item->status == 'pending')
                            <span class="badge badge-warning">{{ translate('Pending') }}</span>
                        @elseif ($item->status == 'rejected')
                            <span class="badge badge-danger">{{ translate('Rejected') }}</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Timesheet"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('attendance.timesheet.store') }}"
                                    data-route-form="{{ route('attendance.timesheet.form') }}"
                                    data-route-edit="{{ route('attendance.timesheet.edit', ':id') }}"
                                    data-route-update="{{ route('attendance.timesheet.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                @if ($item->status == 'pending')
                                    <a href="#" class="dropdown-item notify-item text-success">
                                        {{ translate('Approve') }}
                                    </a>
                                    <a href="#" class="dropdown-item notify-item text-danger">
                                        {{ translate('Reject') }}
                                    </a>
                                @endif
                                <a href="#" class="dropdown-item notify-item" data-module="Timesheet"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('attendance.timesheet.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Timesheets, 'links'))
        <div class="pagination-wrapper">
            {{ $Timesheets->appends(['wrapper' => 'Timesheet_table_wrapper'])->links() }}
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
