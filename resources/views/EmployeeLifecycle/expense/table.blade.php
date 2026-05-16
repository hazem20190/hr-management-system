<div class="col-12">
    {{-- <div class="card ajax-wrapper" id="trip_table_wrapper" data-wrapper="trip_table_wrapper"> --}}
    <div class="card ajax-wrapper" id="expense_table_wrapper" data-wrapper="expense_table_wrapper">
        <div id="expense_table" data-route="{{ route('EmployeeLifecycle.expense.table') }}?trip_id={{ $trip->id }}">
        </div>
        <div class="card-header bg-white d-flex justify-content-between align-items-center" id="expense_table"
            data-route="{{ route('EmployeeLifecycle.expense.table') }}">
            <h5 class="mb-0">expense List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive center">
                @if ($expense->count())
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:60px">{{ translate('SL.No.') }}</th>
                                <th>{{ translate('Type') }}</th>
                                <th>{{ translate('Date') }}</th>
                                <th>{{ translate('Amount') }}</th>
                                <th>{{ translate('Description') }}</th>
                                <th>{{ translate('Reimbursable') }}</th>
                                <th>{{ translate('Status') }}</th>
                                <th>{{ translate('Receipt') }}</th>
                                <th>{{ translate('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expense as $item)
                                <tr>
                                    <td>
                                        @if (method_exists($expense, 'currentPage'))
                                            {{ ($expense->currentPage() - 1) * $expense->perPage() + $loop->iteration }}
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </td>
                                    <td>{{ $item->expense_type }}</td>
                                    <td>{{ $item->expense_date }}</td>
                                    <td>{{ $item->amount }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        @if ($item->reimbursable)
                                            <span class="badge badge-success">{{ translate('Yes') }}</span>
                                        @else
                                            <span class="badge badge-secondary">{{ translate('No') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 'pending')
                                            <span class="badge badge-light-warning">{{ translate('Pending') }}</span>
                                        @elseif ($item->status == 'approved')
                                            <span class="badge badge-light-success">{{ translate('Approved') }}</span>
                                        @elseif ($item->status == 'rejected')
                                            <span class="badge badge-light-danger">{{ translate('Rejected') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->receipt_path)
                                            <a href="{{ asset('storage/' . $item->receipt_path) }}" target="_blank">
                                                <i class="fas fa-file"></i> {{ translate('View') }}
                                            </a>
                                        @else
                                            <span class="text-muted">{{ translate('No Document') }}</span>
                                        @endif
                                    </td>
                                    @if ($item->status == 'completed')
                                        <td>
                                            <span class="badge badge-info">{{ translate('Locked') }}</span>
                                        </td>
                                    @else
                                        <td>
                                            <div class="dropdown notification-list">
                                                <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                                    aria-haspopup="false" aria-expanded="false">
                                                    {{ translate('Action') }} <i class="icon-arrow-down-circle"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                                    <a href="#" class="dropdown-item notify-item"
                                                        data-module="expense" data-id="{{ $item->id }}"
                                                        data-route-store="{{ route('EmployeeLifecycle.expense.store') }}"
                                                        data-route-form="{{ route('EmployeeLifecycle.expense.form') }}"
                                                        data-route-edit="{{ route('EmployeeLifecycle.expense.edit', ':id') }}"
                                                        data-route-update="{{ route('EmployeeLifecycle.expense.update', ':id') }}"
                                                        onclick="form_modal(this)">
                                                        {{ translate('Edit') }}
                                                    </a>
                                                    <a href="#" class="dropdown-item notify-item"
                                                        data-module="expense" data-id="{{ $item->id }}"
                                                        data-route="{{ route('EmployeeLifecycle.expense.delete', ':id') }}"
                                                        onclick="erp_delete(this)">
                                                        {{ translate('Delete') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($expense, 'links'))
                        <div class="pagination-wrapper">
                            {{ $expense->appends(['wrapper' => 'expense_table_wrapper'])->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5 class="text-muted">{{ translate('Empty List') }}</h5>
                        <p class="text-muted mb-0">{{ translate('No Data Found') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
