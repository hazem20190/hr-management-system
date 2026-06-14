@if ($salaryComponent->count())
    <table class="table table-bordered center" id="salaryComponent_table"
        data-route="{{ route('payroll.salary_component.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Component') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Amount') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($salaryComponent as $item)
                <tr>
                    @if (method_exists($salaryComponent, 'currentPage'))
                        <td>{{ ($salaryComponent->currentPage() - 1) * $salaryComponent->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->description }}</p>
                    </td>
                    <td>
                        @if ($item->type == 'earning')
                            <span class="badge badge-success">{{ translate('Earning') }}</span>
                        @elseif ($item->type == 'deduction')
                            <span class="badge badge-light-danger">{{ translate('Deduction') }}</span>
                        @endif
                    </td>
                    <td>
                        <p>{{ $item->fixed_amount ? '$' . $item->fixed_amount : '%' . $item->percentage_of_basic }}</p>
                        <p class="muted font-12">
                            {{ $item->calculation_type == 'fixed' ? 'Fixed amount' : 'Of basic salary' }}</p>
                    </td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="salaryComponent"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('payroll.salary_component.store') }}"
                                    data-route-form="{{ route('payroll.salary_component.form') }}"
                                    data-route-edit="{{ route('payroll.salary_component.edit', ':id') }}"
                                    data-route-update="{{ route('payroll.salary_component.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="salaryComponent"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('payroll.salary_component.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($salaryComponent, 'links'))
        <div class="pagination-wrapper">
            {{ $salaryComponent->appends(['wrapper' => 'salaryComponent_table_wrapper'])->links() }}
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
