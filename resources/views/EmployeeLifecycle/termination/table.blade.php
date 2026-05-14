@if ($termination->count())
    <table class="table table-bordered center" id="termination_table"
        data-route="{{ route('EmployeeLifecycle.termination.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('termination Date') }}</th>
                <th>{{ translate('Notice Date') }}</th>
                <th>{{ translate('Notice Period') }}</th>
                <th>{{ translate('status') }}</th>
                <th>{{ translate('Documents') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($termination as $item)
                <tr>
                    @if (method_exists($termination, 'currentPage'))
                        <td>{{ ($termination->currentPage() - 1) * $termination->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ $item->termination_type }}</td>
                    <td>{{ $item->termination_date }}</td>
                    <td>{{ $item->notice_date }}</td>
                    <td>{{ $item->notice_period }}</td>
                    <td>
                        @if ($item->status == 'planned')
                            <span class="badge badge-warning mr-1">
                                {{ translate('Planned') }}
                            </span>
                        @elseif ($item->status == 'in_progress')
                            <span class="badge badge-success mr-1">
                                {{ translate('In Progress') }}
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
                                    <a href="#" class="dropdown-item notify-item" data-module="termination"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('EmployeeLifecycle.termination.store') }}"
                                        data-route-form="{{ route('EmployeeLifecycle.termination.form') }}"
                                        data-route-edit="{{ route('EmployeeLifecycle.termination.edit', ':id') }}"
                                        data-route-update="{{ route('EmployeeLifecycle.termination.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                    <a href="#" class="dropdown-item notify-item" data-module="termination"
                                        data-id="{{ $item->id }}"
                                        data-route="{{ route('EmployeeLifecycle.termination.delete', ':id') }}"
                                        onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($termination, 'links'))
        <div class="pagination-wrapper">
            {{ $termination->appends(['wrapper' => 'termination_table_wrapper'])->links() }}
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
