@if ($warning->count())
    <table class="table table-bordered center" id="warning_table"
        data-route="{{ route('EmployeeLifecycle.warning.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Subject') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Severity') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Improvement Plan') }}</th>
                <th>{{ translate('Document') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($warning as $index => $item)
                <tr>
                    @if (method_exists($warning, 'currentPage'))
                        <td>{{ ($warning->currentPage() - 1) * $warning->perPage() + $loop->iteration }}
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
                    <td>{{ $item->subject }}</td>
                    <td>{{ $item->warning_type }}</td>
                    <td>{{ $item->severity }}</td>
                    <td>{{ $item->warning_date }}</td>
                    <td>
                        @if ($item->status == 'draft')
                            <span class="badge badge-secondary mr-1">{{ translate('Draft') }}</span>
                        @elseif ($item->status == 'issued')
                            <span class="badge badge-primary mr-1">{{ translate('Issued') }}</span>
                        @elseif ($item->status == 'acknowledged')
                            <span class="badge badge-success mr-1">{{ translate('Acknowledged') }}</span>
                        @elseif ($item->status == 'expired')
                            <span class="badge badge-danger mr-1">{{ translate('Expired') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->improvement_plan)
                            <span class="badge badge-success mr-1">{{ translate('Yes') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('No') }}</span>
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
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="warning"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('EmployeeLifecycle.warning.store') }}"
                                    data-route-form="{{ route('EmployeeLifecycle.warning.form') }}"
                                    data-route-edit="{{ route('EmployeeLifecycle.warning.edit', ':id') }}"
                                    data-route-update="{{ route('EmployeeLifecycle.warning.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="warning"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('EmployeeLifecycle.warning.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($warning, 'links'))
        <div class="pagination-wrapper">
            {{ $warning->appends(['wrapper' => 'warning_table_wrapper'])->links() }}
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
