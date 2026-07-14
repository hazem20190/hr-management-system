@if ($trip->count())
    <table class="table table-bordered center" id="trip_table" data-route="{{ route('EmployeeLifecycle.trip.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Destination') }}</th>
                <th>{{ translate('Start Date') }}</th>
                <th>{{ translate('End Date') }}</th>
                <th>{{ translate('status') }}</th>
                <th>{{ translate('Advance') }}</th>
                <th>{{ translate('Expenses') }}</th>
                <th>{{ translate('Expenses') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trip as $item)
                <tr>
                    @if (method_exists($trip, 'currentPage'))
                        <td>{{ ($trip->currentPage() - 1) * $trip->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/{{ $loop->index }}.jpg"
                                class="rounded-circle mr-2" width="40" height="40"
                                alt="Employee {{ $loop->index }}">
                            {{ $item->employee->name }}
                        </div>
                        <p>{{ $item->employee->email }}</p>
                    </td>
                    <td>{{ $item->destination }}</td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->end_date }}</td>
                    <td>
                        @if ($item->status == 'planned')
                            <span class="badge badge-warning mr-1">
                                {{ translate('Planned') }}
                            </span>
                        @elseif ($item->status == 'ongoing')
                            <span class="badge badge-success mr-1">
                                {{ translate('Ongoing') }}
                            </span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-info mr-1">
                                {{ translate('Completed') }}
                            </span>
                        @elseif ($item->status == 'cancelled')
                            <span class="badge badge-danger mr-1">
                                {{ translate('Cancelled') }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <div> {{ '$ ' . number_format($item->advance_amount, 2) }}
                            <div>
                                @if ($item->advance_status == 'requested')
                                    <span class="badge badge-light-primary mr-1">
                                        {{ translate('Requested') }}
                                    </span>
                                @elseif ($item->advance_status == 'approved')
                                    <span class="badge badge-light-secondary mr-1">
                                        {{ translate('Approved') }}
                                    </span>
                                @elseif ($item->advance_status == 'paid')
                                    <span class="badge badge-light-success mr-1">
                                        {{ translate('Paid') }}
                                    </span>
                                @elseif ($item->advance_status == 'reconciled')
                                    <span class="badge badge-light-purple mr-1">
                                        {{ translate('Reconciled') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            @if ($item->advance_status == 'pending')
                                <span class="badge badge-light-warning mr-1">
                                    {{ translate('Pending') }}
                                </span>
                            @elseif ($item->advance_status == 'approved')
                                <span class="badge badge-light-info mr-1">
                                    {{ translate('Approved') }}
                                </span>
                            @elseif ($item->advance_status == 'paid')
                                <span class="badge badge-light-success mr-1">
                                    {{ translate('Paid') }}
                                </span>
                            @else
                                --
                            @endif
                        </div>
                    </td>

                    <td>
                        <a
                            href="{{ route('EmployeeLifecycle.expense.list', $item->id) }}">{{ translate('expenses') }}</a>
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
                                    <a href="#" class="dropdown-item notify-item" data-module="trip"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('EmployeeLifecycle.trip.store') }}"
                                        data-route-form="{{ route('EmployeeLifecycle.trip.form') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.trip.edit', ':id') }}"
                                        data-route-update="{{ route('EmployeeLifecycle.trip.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>

                                    @if ($item->status == 'planned')
                                        <a href="#" class="dropdown-item notify-item text-primary"
                                            data-module="trip" data-id="{{ $item->id }}" data-code="ongoing"
                                            data-route="{{ route('EmployeeLifecycle.trip.change_status', ':id') }}"
                                            onclick="change_status(this)">
                                            {{ translate('Start Trip') }}
                                        </a>
                                        <a href="#" class="dropdown-item notify-item text-danger"
                                            data-module="trip" data-id="{{ $item->id }}" data-code="cancelled"
                                            data-route="{{ route('EmployeeLifecycle.trip.change_status', ':id') }}"
                                            onclick="change_status(this)">
                                            {{ translate('Cancel') }}
                                        </a>
                                    @elseif ($item->status == 'ongoing')
                                        <a href="#" class="dropdown-item notify-item text-success"
                                            data-module="trip" data-id="{{ $item->id }}" data-code="completed"
                                            data-route="{{ route('EmployeeLifecycle.trip.change_status', ':id') }}"
                                            onclick="change_status(this)">
                                            {{ translate('Complete') }}
                                        </a>
                                        <a href="#" class="dropdown-item notify-item text-danger"
                                            data-module="trip" data-id="{{ $item->id }}" data-code="cancelled"
                                            data-route="{{ route('EmployeeLifecycle.trip.change_status', ':id') }}"
                                            onclick="change_status(this)">
                                            {{ translate('Cancel') }}
                                        </a>
                                    @endif

                                    @if ($item->status != 'cancelled')
                                        {{-- Advance Status --}}
                                        @if ($item->advance_status == 'requested')
                                            <a href="#" class="dropdown-item notify-item text-primary"
                                                data-module="trip" data-id="{{ $item->id }}" data-code="approved"
                                                data-route="{{ route('EmployeeLifecycle.trip.change_advance_status', ':id') }}"
                                                onclick="change_status(this)">
                                                {{ translate('Approve Advance') }}
                                            </a>
                                        @elseif ($item->advance_status == 'approved')
                                            <a href="#" class="dropdown-item notify-item text-success"
                                                data-module="trip" data-id="{{ $item->id }}" data-code="paid"
                                                data-route="{{ route('EmployeeLifecycle.trip.change_advance_status', ':id') }}"
                                                onclick="change_status(this)">
                                                {{ translate('Mark Advance Paid') }}
                                            </a>
                                        @elseif ($item->advance_status == 'paid')
                                            <a href="#" class="dropdown-item notify-item text-info"
                                                data-module="trip" data-id="{{ $item->id }}" data-code="reconciled"
                                                data-route="{{ route('EmployeeLifecycle.trip.change_advance_status', ':id') }}"
                                                onclick="change_status(this)">
                                                {{ translate('Reconcile Advance') }}
                                            </a>
                                        @endif

                                        {{-- Reimbursement Status --}}
                                        {{-- @if ($item->reimbursement_status == 'pending' || is_null($item->reimbursement_status))
                                            <a href="#" class="dropdown-item notify-item text-primary"
                                                data-module="trip" data-id="{{ $item->id }}" data-code="approved"
                                                data-route="{{ route('EmployeeLifecycle.trip.change_reimbursement_status', ':id') }}"
                                                onclick="change_status(this)">
                                                {{ translate('Approve Reimbursement') }}
                                            </a>
                                        @elseif ($item->reimbursement_status == 'approved')
                                            <a href="#" class="dropdown-item notify-item text-success"
                                                data-module="trip" data-id="{{ $item->id }}" data-code="paid"
                                                data-route="{{ route('EmployeeLifecycle.trip.change_reimbursement_status', ':id') }}"
                                                onclick="change_status(this)">
                                                {{ translate('Mark Reimbursement Paid') }}
                                            </a>
                                        @endif --}}
                                    @endif
                                    <a href="#" class="dropdown-item notify-item" data-module="trip"
                                        data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.trip.delete', ':id') }}"
                                        onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($trip, 'links'))
        <div class="pagination-wrapper">
            {{ $trip->appends(['wrapper' => 'trip_table_wrapper'])->links() }}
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
