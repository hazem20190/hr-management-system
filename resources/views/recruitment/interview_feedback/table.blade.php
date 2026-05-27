@if ($interviewFeedback->count())
    <table class="table table-bordered center" id="interviewFeedback_table"
        data-route="{{ route('recruitment.interview_feedback.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Candidate') }}</th>
                <th>{{ translate('Round') }}</th>
                <th>{{ translate('Interviewer') }}</th>
                <th>{{ translate('Overall Rating') }}</th>
                <th>{{ translate('Recommendation') }}</th>
                <th>{{ translate('Submitted') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($interviewFeedback as $item)
                <tr>
                    @if (method_exists($interviewFeedback, 'currentPage'))
                        <td>{{ ($interviewFeedback->currentPage() - 1) * $interviewFeedback->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->interview?->candidate?->name }}</p>
                        <p class="muted font-12">{{ $item->interview?->candidate?->jobPosting?->name }}</p>
                    </td>
                    <td>{{ $item->interview?->interviewRound?->name }}</td>
                    <td>{{ $item->interview?->user?->name }}</td>
                    <td>
                        <div class="d-flex align-items-center">

                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $item->overall_rating)
                                    <i class="mdi mdi-star text-warning mdi-24px"></i>
                                @else
                                    <i class="mdi mdi-star-outline text-muted mdi-24px"></i>
                                @endif
                            @endfor

                            <span class="ml-2 text-muted ">
                                {{ $item->overall_rating }}/5
                            </span>

                        </div>
                    </td>

                    <td>
                        @if ($item->recommendation == 'strong_hire')
                            <span class="badge badge-success mr-1">{{ translate('Strong Hire') }}</span>
                        @elseif ($item->recommendation == 'hire')
                            <span class="badge badge-light-light-success mr-1">{{ translate('Hire') }}</span>
                        @elseif ($item->recommendation == 'maybe')
                            <span class="badge badge-warning mr-1">{{ translate('Maybe') }}</span>
                        @elseif ($item->recommendation == 'reject')
                            <span class="badge badge-light-danger mr-1">{{ translate('Reject') }}</span>
                        @elseif ($item->recommendation == 'strong_reject')
                            <span class="badge badge-danger mr-1">{{ translate('Strong Reject') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-module="interviewFeedback"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.interview_feedback.store') }}"
                                    data-route-form="{{ route('recruitment.interview_feedback.form') }}"
                                    data-route-edit="{{ route('recruitment.interview_feedback.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.interview_feedback.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="interviewFeedback"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.interview_feedback.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($interviewFeedback, 'links'))
        <div class="pagination-wrapper">
            {{ $interviewFeedback->appends(['wrapper' => 'interviewFeedback_table_wrapper'])->links() }}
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
