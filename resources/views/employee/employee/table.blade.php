@if ($Employees->count())
    <table class="table table-bordered center" id="Employee_table"
        data-route="{{ route('employee_master.employee.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('name') }}</th>
                <th>{{ translate('Employee ID') }}</th>
                <th>{{ translate('Department') }}</th>
                <th>{{ translate('Designation') }}</th>
                <th>{{ translate('Employee Status') }}</th>
                <th>{{ translate('Joined') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Employees as $item)
                <tr>
                    @if (method_exists($Employees, 'currentPage'))
                        <td>{{ ($Employees->currentPage() - 1) * $Employees->perPage() + $loop->iteration }}</td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->code }}</td>
                    <td>{{ $item->department->name ?? '--' }}</td>
                    <td>{{ $item->designation->name ?? '--' }}</td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ Carbon\Carbon::parse($item->date_of_joing)->format('d-M-Y') }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Employee"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('employee_master.employee.store') }}"
                                    data-route-form="{{ route('employee_master.employee.form') }}"
                                    data-route-edit="{{ route('employee_master.employee.edit', ':id') }}"
                                    data-route-update="{{ route('employee_master.employee.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="Employee"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('employee_master.employee.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Employees, 'links'))
        <div class="pagination-wrapper">
            {{ $Employees->appends(['wrapper' => 'Employee_table_wrapper'])->links() }}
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
