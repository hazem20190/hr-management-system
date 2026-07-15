@if ($trainingSession->count())
    <table class="table table-bordered center" id="trainingSession_table"
        data-route="{{ route('training.training_session.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Program') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Location') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Trainers') }}</th>
                <th>{{ translate('Attendance') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trainingSession as $item)
                <tr>
                    @if (method_exists($trainingSession, 'currentPage'))
                        <td>{{ ($trainingSession->currentPage() - 1) * $trainingSession->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->trainingProgram?->name }}</p>
                    </td>
                    <td>{{ $item->start_date . '->' . $item->end_date }}</td>
                    <td>
                        <p>{{ $item->location }}</p>
                        @if ($item->location_type == 'physical')
                            <span class="badge badge-light-success">{{ translate('Physical') }}</span>
                        @elseif ($item->location_type == 'virtual')
                            <span class="badge badge-info">{{ translate('virtual') }}</span>
                        @endif

                    </td>
                    <td>
                        @if ($item->status == 'scheduled')
                            <span class="badge badge-info">{{ translate('Scheduled') }}</span>
                        @elseif ($item->status == 'in_progress')
                            <span class="badge badge-light-warning">{{ translate('In Progress') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-light-success">{{ translate('Completed') }}</span>
                        @elseif ($item->status == 'cancelled')
                            <span class="badge badge-light-danger">{{ translate('Cancelled') }}</span>
                        @endif
                    </td>
                    <td>
                        @foreach ($item->trainers->take(2) as $trainer)
                            <p>{{ $trainer->name }}</p>
                        @endforeach
                        @if ($item->trainers->count() > 2)
                            <p class="muted font-12">{{ '+' . ($item->trainers->count() - 2) . 'more' }} </p>
                        @endif
                    </td>
                    <td>{{ $item->trainingProgram->employeeTrainings->count() }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="trainingSession"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('training.training_session.store') }}"
                                    data-route-form="{{ route('training.training_session.form') }}"
                                    data-route-edit="{{ route('training.training_session.edit', ':id') }}"
                                    data-route-update="{{ route('training.training_session.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="trainingSession"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('training.training_session.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($trainingSession, 'links'))
        <div class="pagination-wrapper">
            {{ $trainingSession->appends(['wrapper' => 'trainingSession_table_wrapper'])->links() }}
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
