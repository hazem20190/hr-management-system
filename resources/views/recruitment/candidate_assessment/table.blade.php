@if ($candidateAssessment->count())
    <table class="table table-bordered center" id="candidateSource_table"
        data-route="{{ route('recruitment.candidate_assessment.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Candidate') }}</th>
                <th>{{ translate('Assessment') }}</th>
                <th>{{ translate('Score') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Conducted By') }}</th>
                <th>{{ translate('Date') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($candidateAssessment as $item)
                <tr>
                    @if (method_exists($candidateAssessment, 'currentPage'))
                        <td>{{ ($candidateAssessment->currentPage() - 1) * $candidateAssessment->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->candidate->name }}</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        <p>{{ $item->score . '/' . $item->max_score }}</p>
                        <p class="font-12 badge badge-light-dark">{{ $item->score_percentage }}</p>
                    </td>
                    <td>
                        @if ($item->status == 'pending')
                            <span class="badge badge-warning mr-1">{{ translate('Pending') }}</span>
                        @elseif ($item->status == 'pass')
                            <span class="badge badge-light-success mr-1">{{ translate('Pass') }}</span>
                        @elseif ($item->status == 'fail')
                            <span class="badge badge-danger mr-1">{{ translate('Fail') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->date }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="candidateAssessment"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.candidate_assessment.store') }}"
                                    data-route-form="{{ route('recruitment.candidate_assessment.form') }}"
                                    data-route-edit="{{ route('recruitment.candidate_assessment.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.candidate_assessment.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="candidateAssessment"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.candidate_assessment.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($candidateAssessment, 'links'))
        <div class="pagination-wrapper">
            {{ $candidateAssessment->appends(['wrapper' => 'candidateSource_table_wrapper'])->links() }}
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
