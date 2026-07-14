@if ($transfer->count())
    <table class="table table-bordered center" id="transfer_table"
        data-route="{{ route('EmployeeLifecycle.transfer.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Transfer Type') }}</th>
                <th>{{ translate('From->To') }}</th>
                <th>{{ translate('Transfer Date') }}</th>
                <th>{{ translate('Effective Date') }}</th>
                <th>{{ translate('status') }}</th>
                <th>{{ translate('Documents') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transfer as $index => $item)
                <tr>
                    @if (method_exists($transfer, 'currentPage'))
                        <td>{{ ($transfer->currentPage() - 1) * $transfer->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/{{ $index }}.jpg"
                                class="rounded-circle mr-3" width="48" height="48"
                                alt="Employee {{ $index }}">

                            <div>
                                <div class="font-weight-bold">
                                    {{ $item->employee->name }}
                                </div>

                                <small class="text-muted">
                                    {{ $item->employee->email }}
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>Branch, Department, Designation</td>
                    <td>{{ $item->fromBranch->name .
                        ',' .
                        $item->fromDepartment->name .
                        ',' .
                        $item->fromDesignation->name .
                        '->' .
                        $item->toBranch->name .
                        ',' .
                        $item->toDepartment->name .
                        ',' .
                        $item->toDesignation->name }}
                    </td>
                    <td>{{ $item->transfer_date }}</td>
                    <td>{{ $item->effective_date }}</td>
                    <td>
                        @if ($item->status == 'pending')
                            <span class="badge badge-warning mr-1">
                                {{ translate('Pending') }}
                            </span>
                        @elseif ($item->status == 'approved')
                            <span class="badge badge-success mr-1">
                                {{ translate('Approved') }}
                            </span>
                        @elseif ($item->status == 'rejected')
                            <span class="badge badge-danger mr-1">
                                {{ translate('Rejected') }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if ($item->document_path)
                            <a href="{{ main_path() . asset('storage/' . $item->document_path) }}" target="_blank">
                                <i class="fas fa-file"></i> {{ translate('View') }}
                            </a>
                        @else
                            {{ translate('No Document') }}
                        @endif
                    </td>
                    @if ($item->status == 'approved')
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
                                    <a href="#" class="dropdown-item notify-item" data-module="transfer"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('EmployeeLifecycle.transfer.store') }}"
                                        data-route-form="{{ route('EmployeeLifecycle.transfer.form') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.transfer.edit', ':id') }}"
                                        data-route-update="{{ route('EmployeeLifecycle.transfer.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                    <a href="#" class="dropdown-item notify-item" data-module="transfer"
                                        data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.transfer.delete', ':id') }}"
                                        onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($transfer, 'links'))
        <div class="pagination-wrapper">
            {{ $transfer->appends(['wrapper' => 'transfer_table_wrapper'])->links() }}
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
