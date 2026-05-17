@if ($complaint->count())
    <table class="table table-bordered center" id="complaint_table"
        data-route="{{ route('EmployeeLifecycle.complaint.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Complainant') }}</th>
                <th>{{ translate('Against') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Assigned To') }}</th>
                <th>{{ translate('Documents') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($complaint as $item)
                <tr>
                    @if (method_exists($complaint, 'currentPage'))
                        <td>{{ ($complaint->currentPage() - 1) * $complaint->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        @if ($item->anonymous)
                            <div class="text-muted">Anonymous</div>
                        @else
                            {{ $item->employee->name }}
                            <div class="text-muted">{{ $item->employee->email ?? '' }}</div>
                        @endif
                    </td>
                    <td>{{ $item->againstable->name }}</td>
                    <td>{{ $item->complaint_type }}</td>
                    <td>{{ $item->complaint_date }}</td>
                    <td>
                        @if ($item->status == 'submitted')
                            <span class="badge badge-light-info mr-1">
                                {{ translate('Submitted') }}
                            </span>
                        @elseif ($item->status == 'under_investigation')
                            <span class="badge badge-light-warning mr-1">
                                {{ translate('Under Investigation') }}
                            </span>
                        @elseif ($item->status == 'resolved')
                            <span class="badge badge-light-success mr-1">
                                {{ translate('Resolved') }}
                            </span>
                        @elseif ($item->status == 'dismissed')
                            <span class="badge badge-light-danger mr-1">
                                {{ translate('Dismissed') }}
                            </span>
                        @endif
                    </td>
                    <td>{{ $item->user->name ?? 'Not Assigned' }}</td>
                    <td>
                        @if ($item->document_path)
                            <a href="{{ main_path() . asset('storage/' . $item->document_path) }}" target="_blank">
                                <i class="fas fa-file"></i> {{ translate('View') }}
                            </a>
                        @else
                            {{ translate('No Document') }}
                        @endif
                    </td>
                    @if ($item->status == 'completed')
                        <td>
                            <span class="badge badge-info">{{ translate('Locked') }}</span>
                        </td>
                    @else
                        <td class="right">
                            <div class="dropdown notification-list dropdown">
                                <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                    aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                        class="icon-arrow-down-circle"></i></a>
                                <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                    <a href="#" class="dropdown-item notify-item" data-module="complaint"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('EmployeeLifecycle.complaint.store') }}"
                                        data-route-form="{{ route('EmployeeLifecycle.complaint.form') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.complaint.edit', ':id') }}"
                                        data-route-update="{{ route('EmployeeLifecycle.complaint.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>


                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-status="{{ $item->status }}"
                                        data-route="{{ route('EmployeeLifecycle.complaint.update_status', ':id') }}"
                                        onclick="status_modal(this)">{{ translate('Change Status') }}</a>


                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-assigned="{{ $item->assigned_to_id }}"
                                        data-route="{{ route('EmployeeLifecycle.complaint.assign', ':id') }}"
                                        onclick="assign_modal(this)">{{ translate('Assign Complaint') }}</a>



                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.complaint.resolve', ':id') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.complaint.resolve_data', ':id') }}"
                                        onclick="resolve_modal(this)">{{ translate('Resolve Complaint') }}</a>

                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.complaint.follow_up', ':id') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.complaint.follow_up_data', ':id') }}"
                                        onclick="follow_up_modal(this)">{{ translate('Update Follow-up') }}</a>

                                    <a href="#" class="dropdown-item notify-item" data-module="complaint"
                                        data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.complaint.delete', ':id') }}"
                                        onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($complaint, 'links'))
        <div class="pagination-wrapper">
            {{ $complaint->appends(['wrapper' => 'complaint_table_wrapper'])->links() }}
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
