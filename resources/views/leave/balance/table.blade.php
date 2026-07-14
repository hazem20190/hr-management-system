@if ($Balances->count())

    <div class="leave-page container-fluid">
        @section('css')
            <style>
                .leave-page .employee-card {
                    border: none;
                    border-radius: 10px;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                    transition: 0.2s;
                }

                .leave-page .employee-card:hover {
                    transform: translateY(-2px);
                }

                .leave-page .employee-card .card-body {
                    padding: 15px;
                }

                .leave-page img {
                    width: 35px;
                    height: 35px;
                }

                .leave-page h6 {
                    font-size: 14px;
                }

                .leave-page table {
                    font-size: 12px;
                }

                .leave-page .badge-soft-primary {
                    background: rgba(0, 123, 255, 0.1);
                    color: #007bff;
                    font-size: 10px;
                    padding: 3px 6px;
                }
            </style>
        @endsection
        <div class="row">
            <!-- Card -->
            @foreach ($Balances as $index => $item)
                <div class="col-xl-4 col-lg-4 col-md-6 mb-3">
                    <div class="card employee-card">
                        <div class="card-body">

                            <div class="d-flex align-employees-center mb-2">
                                <img src="https://randomuser.me/api/portraits/men/{{ $index }}.jpg"
                                    class="rounded-circle mr-2" width="100" height="100"
                                    alt="Employee {{ $index }}">
                                <div>
                                    <h6 class="mb-0 font-weight-bold">{{ $item->employee->name }}</h6>
                                    <span class="badge badge-soft-primary">{{ $item->employee->code }}</span>
                                </div>
                            </div>

                            <table class="table table-borderless table-sm mb-0" id="Balance_table"
                                data-route="{{ route('leave.balance.table') }}">

                                <thead>
                                    <tr>
                                        <th>Leave Type</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center text-danger">Used</th>
                                        <th class="text-center text-success">Available</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $item->leaveType->name }}</td>
                                        <td class="text-center">{{ $item->total_days }}</td>
                                        <td class="text-center text-danger">{{ $item->used_days }}</td>
                                        <td class="text-center text-success font-weight-bold">
                                            {{ $item->total_days - $item->used_days }}
                                        </td>
                                    </tr>
                                    @foreach ($leaveTypes as $type)
                                        @if ($type->id !== $item->leave_type_id)
                                            <tr>
                                                <td>{{ $type->name }}</td>
                                                <td class="text-center">{{ $type->days_allowed }}</td>
                                                <td class="text-center text-danger">{{ 0 }}</td>
                                                <td class="text-center text-success font-weight-bold">
                                                    {{ $type->days_allowed }} </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>


    @if (method_exists($Balances, 'links'))
        <div class="pagination-wrapper">
            {{ $Balances->appends(['wrapper' => 'Balance_table_wrapper'])->links() }}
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
