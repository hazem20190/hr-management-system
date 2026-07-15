@if ($employeeTraining->count())
    <table class="table table-bordered center" id="employeeTraining_table"
        data-route="{{ route('training.employee_training.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Training Program') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Assigned Date') }}</th>
                <th>{{ translate('Completion Date') }}</th>
                <th>{{ translate('Score') }}</th>
                <th>{{ translate('Result') }}</th>
                <th>{{ translate('Assessments') }}</th>
                <th>{{ translate('Certificate') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employeeTraining as $item)
                <tr>
                    @if (method_exists($employeeTraining, 'currentPage'))
                        <td>{{ ($employeeTraining->currentPage() - 1) * $employeeTraining->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->employee->name }}</p>
                        <p class="muted font-12">{{ $item->employee->code ?? '' }}</p>
                    </td>
                    <td>
                        <p>{{ $item->trainingProgram->name }}</p>
                        <p class="muted font-12">{{ $item->trainingProgram->trainingType->name }}</p>
                    </td>
                    <td>
                        @if ($item->status == 'assigned')
                            <span class="badge badge-info">{{ translate('Assigned') }}</span>
                        @elseif ($item->status == 'in_progress')
                            <span class="badge badge-light-warning">{{ translate('In Progress') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-light-success">{{ translate('Completed') }}</span>
                        @elseif ($item->status == 'failed')
                            <span class="badge badge-light-danger">{{ translate('Failed') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->end_date }}</td>
                    <td>{{ $item->score ? '%' . number_format($item->score, 2) : '-' }}</td>
                    <td>
                        @if ($item->is_passed)
                            <span class="badge badge-light-success">{{ translate('Passed') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->trainingProgram->trainingAssessments->count() }}</td>
                    <td>
                        @if ($item->certification_path)
                            <a href="{{ main_path() . asset('storage/' . $item->certification_path) }}"
                                target="_blank">
                                <i class="fas fa-file"></i> {{ translate('View') }}
                            </a>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="employeeTraining"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('training.employee_training.store') }}"
                                    data-route-form="{{ route('training.employee_training.form') }}"
                                    data-route-edit="{{ route('training.employee_training.edit', ':id') }}"
                                    data-route-update="{{ route('training.employee_training.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="employeeTraining"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('training.employee_training.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($employeeTraining, 'links'))
        <div class="pagination-wrapper">
            {{ $employeeTraining->appends(['wrapper' => 'employeeTraining_table_wrapper'])->links() }}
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
