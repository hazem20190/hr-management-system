@if ($employeeSalary->count())
    <table class="table table-bordered center" id="employeeSalary_table"
        data-route="{{ route('payroll.employee_salary.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Basic Salary') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employeeSalary as $item)
                <tr>
                    @if (method_exists($employeeSalary, 'currentPage'))
                        <td>{{ ($employeeSalary->currentPage() - 1) * $employeeSalary->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        {{ $item->employee->name }}
                        <span class="muted font-12">{{ ' -- (' . $item->employee->code . ')' }}</span>
                    </td>
                    <td>
                        {{ '$' . $item->basic_salary }}
                    </td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="employeeSalary"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('payroll.employee_salary.store') }}"
                                    data-route-form="{{ route('payroll.employee_salary.form') }}"
                                    data-route-edit="{{ route('payroll.employee_salary.edit', ':id') }}"
                                    data-route-update="{{ route('payroll.employee_salary.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="employeeSalary"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('payroll.employee_salary.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($employeeSalary, 'links'))
        <div class="pagination-wrapper">
            {{ $employeeSalary->appends(['wrapper' => 'employeeSalary_table_wrapper'])->links() }}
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
