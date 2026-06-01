@if ($trainingAssessment->count())
    <table class="table table-bordered center" id="trainingAssessment_table"
        data-route="{{ route('training.training_assessment.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Passing Score') }}</th>
                <th>{{ translate('Results') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trainingAssessment as $item)
                <tr>
                    @if (method_exists($trainingAssessment, 'currentPage'))
                        <td>{{ ($trainingAssessment->currentPage() - 1) * $trainingAssessment->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->trainingProgram?->name }}</p>
                    </td>
                    <td>
                        @if ($item->assessment_type == 'quiz')
                            <span class="badge badge-info">{{ translate('Quiz') }}</span>
                        @elseif ($item->assessment_type == 'presentation')
                            <span class="badge badge-purple">{{ translate('Presentation') }}</span>
                        @elseif ($item->assessment_type == 'practical')
                            <span class="badge badge-light-success">{{ translate('Practical') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->score ? '%' . number_format($item->score, 2) : '-' }}</td>
                    <td>{{ $item->trainingProgram->employeeTrainings?->where('is_passed', true)->count() }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="trainingAssessment"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('training.training_assessment.store') }}"
                                    data-route-form="{{ route('training.training_assessment.form') }}"
                                    data-route-edit="{{ route('training.training_assessment.edit', ':id') }}"
                                    data-route-update="{{ route('training.training_assessment.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="trainingAssessment"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('training.training_assessment.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($trainingAssessment, 'links'))
        <div class="pagination-wrapper">
            {{ $trainingAssessment->appends(['wrapper' => 'trainingAssessment_table_wrapper'])->links() }}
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
