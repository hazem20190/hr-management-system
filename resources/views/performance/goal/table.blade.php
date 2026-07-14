@if ($goal->count())
    <table class="table table-bordered center" id="goal_table" data-route="{{ route('performance.goal.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Goal Title') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Goal Type') }}</th>
                <th>{{ translate('Start Date') }}</th>
                <th>{{ translate('End Date') }}</th>
                <th>{{ translate('Progress(%)') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($goal as $item)
                <tr>
                    @if (method_exists($goal, 'currentPage'))
                        <td>{{ ($goal->currentPage() - 1) * $goal->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ $item->goalType->name }}</td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->end_date }}</td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar {{ $item->progress < 30 ? 'bg-danger' : ($item->progress < 70 ? 'bg-warning' : 'bg-success') }}"
                                role="progressbar" style="width: {{ $item->progress }}%;"
                                aria-valuenow="{{ $item->progress }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $item->progress }}%</div>
                        </div>
                    </td>
                    <td>
                        @if ($item->status == 'not started')
                            <span class="badge badge-secondary mr-1">
                                {{ translate('Not Started') }}
                            </span>
                        @elseif ($item->status == 'inprogress')
                            <span class="badge badge-info mr-1">
                                {{ translate('In Progress') }}
                            </span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-success mr-1">
                                {{ translate('Completed') }}
                            </span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="goal"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('performance.goal.store') }}"
                                    data-route-form="{{ route('performance.goal.form') }}"
                                    data-route-edit="{{ route('performance.goal.edit', ':id') }}"
                                    data-route-update="{{ route('performance.goal.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="goal"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('performance.goal.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($goal, 'links'))
        <div class="pagination-wrapper">
            {{ $goal->appends(['wrapper' => 'goal_table_wrapper'])->links() }}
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
