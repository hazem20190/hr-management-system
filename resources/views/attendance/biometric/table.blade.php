@if ($Biometrics->count())
    <table class="table table-bordered center" id="Biometric_table" data-route="{{ route('attendance.biometric.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee Code') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Clock In') }}</th>
                <th>{{ translate('Clock Out') }}</th>
                <th>{{ translate('Total Entries') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Biometrics as $item)
                <tr>
                    @if (method_exists($Biometrics, 'currentPage'))
                        <td>{{ ($Biometrics->currentPage() - 1) * $Biometrics->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->employee->code }}</td>
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                    <td style="color: green">{{ $item->clockin }}</td>
                    <td style="color: red">{{ $item->clockout }}</td>
                    <td>{{ $item->total_entries }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Biometric"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('attendance.biometric.store') }}"
                                    data-route-form="{{ route('attendance.biometric.form') }}"
                                    data-route-edit="{{ route('attendance.biometric.edit', ':id') }}"
                                    data-route-update="{{ route('attendance.biometric.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="Biometric"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('attendance.biometric.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Biometrics, 'links'))
        <div class="pagination-wrapper">
            {{ $Biometrics->appends(['wrapper' => 'Biometric_table_wrapper'])->links() }}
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
