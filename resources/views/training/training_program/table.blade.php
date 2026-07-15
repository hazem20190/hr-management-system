@if ($trainingProgram->count())
    <table class="table table-bordered center" id="trainingProgram_table"
        data-route="{{ route('training.training_program.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Duration') }}</th>
                <th>{{ translate('Cost') }}</th>
                <th>{{ translate('Capacity') }}</th>
                <th>{{ translate('Flags') }}</th>
                <th>{{ translate('Sessions') }}</th>
                <th>{{ translate('Employees') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trainingProgram as $item)
                <tr>
                    @if (method_exists($trainingProgram, 'currentPage'))
                        <td>{{ ($trainingProgram->currentPage() - 1) * $trainingProgram->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->trainingType?->name }}</p>
                    </td>
                    <td>
                        @if ($item->status == 'draft')
                            <span class="badge badge-warning">{{ translate('Draft') }}</span>
                        @elseif ($item->status == 'active')
                            <span class="badge badge-info">{{ translate('Active') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-light-success">{{ translate('Completed') }}</span>
                        @elseif ($item->status == 'cancelled')
                            <span class="badge badge-light-danger">{{ translate('Cancelled') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->duration . ' hours' }}</td>
                    <td>{{ $item->cost ? '$' . number_format($item->cost, 2) : '-' }}</td>
                    <td>{{ $item->capacity }}</td>
                    <td>
                        @if ($item->enrollment_type == 'mandatory')
                            <span class="badge badge-danger">{{ translate('Mandatory') }}</span>
                        @elseif ($item->enrollment_type == 'self_enrollment')
                            <span class="badge badge-info">{{ translate('self_enrollment') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->trainingSessions->count() ?? '' }}</td>
                    <td>{{ $item->employeeTrainings->count() ?? '' }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="trainingProgram"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('training.training_program.store') }}"
                                    data-route-form="{{ route('training.training_program.form') }}"
                                    data-route-edit="{{ route('training.training_program.edit', ':id') }}"
                                    data-route-update="{{ route('training.training_program.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="trainingProgram"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('training.training_program.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($trainingProgram, 'links'))
        <div class="pagination-wrapper">
            {{ $trainingProgram->appends(['wrapper' => 'trainingProgram_table_wrapper'])->links() }}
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
