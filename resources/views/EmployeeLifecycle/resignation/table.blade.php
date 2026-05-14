@if ($resignation->count())
    <table class="table table-bordered center" id="resignation_table"
        data-route="{{ route('EmployeeLifecycle.resignation.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('resignation Date') }}</th>
                <th>{{ translate('Last Working Day') }}</th>
                <th>{{ translate('Notice Period') }}</th>
                <th>{{ translate('status') }}</th>
                <th>{{ translate('Documents') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resignation as $item)
                <tr>
                    @if (method_exists($resignation, 'currentPage'))
                        <td>{{ ($resignation->currentPage() - 1) * $resignation->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ $item->resignation_date }}</td>
                    <td>{{ $item->last_working_day }}</td>
                    <td>{{ $item->notice_period }}</td>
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
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-info mr-1">
                                {{ translate('Completed') }}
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
                                    <a href="#" class="dropdown-item notify-item" data-module="resignation"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('EmployeeLifecycle.resignation.store') }}"
                                        data-route-form="{{ route('EmployeeLifecycle.resignation.form') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.resignation.edit', ':id') }}"
                                        data-route-update="{{ route('EmployeeLifecycle.resignation.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                    <a href="#" class="dropdown-item notify-item" data-module="resignation"
                                        data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.resignation.delete', ':id') }}"
                                        onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($resignation, 'links'))
        <div class="pagination-wrapper">
            {{ $resignation->appends(['wrapper' => 'resignation_table_wrapper'])->links() }}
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
