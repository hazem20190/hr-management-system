@if ($Shifts->count())
    <table class="table table-bordered center" id="Shift_table" data-route="{{ route('employee_master.shift.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('name') }}</th>
                <th>{{ translate('from') }}</th>
                <th>{{ translate('to') }}</th>
                <th>{{ translate('Working Days') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Shifts as $item)
                <tr>
                    @if (method_exists($Shifts, 'currentPage'))
                        <td>{{ ($Shifts->currentPage() - 1) * $Shifts->perPage() + $loop->iteration }}</td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->from)->format('h:i A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->to)->format('h:i A') }}</td>
                    <td>
                        @foreach ($item->working_days as $day)
                            <span class="badge badge-light-info font-14">{{ $day }}</span>
                        @endforeach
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
                                    class="icon-arrow-down-circle"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Shift"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('employee_master.shift.store') }}"
                                    data-route-form="{{ route('employee_master.shift.form') }}"
                                    data-route-edit="{{ route('employee_master.shift.edit', ':id') }}"
                                    data-route-update="{{ route('employee_master.shift.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="Shift"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('employee_master.shift.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Shifts, 'links'))
        <div class="pagination-wrapper">
            {{ $Shifts->appends(['wrapper' => 'Shift_table_wrapper'])->links() }}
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
