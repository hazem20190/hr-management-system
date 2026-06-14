@if ($payrollRun->count())
    <table class="table table-bordered center" id="payrollRun_table" data-route="{{ route('payroll.payroll_run.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Title') }}</th>
                <th>{{ translate('Frequency') }}</th>
                <th>{{ translate('Pay Period') }}</th>
                <th>{{ translate('Pay Date') }}</th>
                <th>{{ translate('Employees') }}</th>
                <th>{{ translate('Gross Pay') }}</th>
                <th>{{ translate('Net Pay') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payrollRun as $item)
                <tr>
                    @if (method_exists($payrollRun, 'currentPage'))
                        <td>{{ ($payrollRun->currentPage() - 1) * $payrollRun->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        {{ $item->name }}
                    </td>
                    <td>
                        @if ($item->payroll_frequency == 'weekly')
                            <span class="badge badge-purple">{{ translate('Weekly') }}</span>
                        @elseif ($item->payroll_frequency == 'bi_weekly')
                            <span class="badge badge-light-secondary">{{ translate('Bi-Weekly') }}</span>
                        @elseif ($item->payroll_frequency == 'monthly')
                            <span class="badge badge-info">{{ translate('Monthly') }}</span>
                        @endif
                    </td>
                    <td>
                        {{ $item->start_date }}
                        <p class="muted font-12"> {{ 'to- ' . $item->end_date }} </p>
                    </td>
                    <td>{{ $item->pay_date }}</td>
                    <td>{{ 'employee' }}</td>
                    <td>{{ 'gross' }}</td>
                    <td>{{ 'net pay' }}</td>
                    <td>
                        @if ($item->status == 'draft')
                            <span class="badge badge-light-secondary mr-1">{{ translate('Draft') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-success mr-1">{{ translate('Completed') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="{{ route('payroll.payroll_detail.list', $item->id) }}">{{ translate('View Details') }}
                                </a>

                                <a href="#" class="dropdown-item notify-item" data-module="payrollRun"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('payroll.payroll_run.store') }}"
                                    data-route-form="{{ route('payroll.payroll_run.form') }}"
                                    data-route-edit="{{ route('payroll.payroll_run.edit', ':id') }}"
                                    data-route-update="{{ route('payroll.payroll_run.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="payrollRun"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('payroll.payroll_run.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($payrollRun, 'links'))
        <div class="pagination-wrapper">
            {{ $payrollRun->appends(['wrapper' => 'payrollRun_table_wrapper'])->links() }}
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
