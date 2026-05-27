@if ($interview->count())
    <table class="table table-bordered center" id="interview_table"
        data-route="{{ route('recruitment.interview.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Candidate') }}</th>
                <th>{{ translate('Round') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Date & Time') }}</th>
                <th>{{ translate('Location') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Feedback') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($interview as $item)
                <tr>
                    @if (method_exists($interview, 'currentPage'))
                        <td>{{ ($interview->currentPage() - 1) * $interview->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->candidate->name }}</p>
                        <p class="muted font-12">{{ $item->candidate->jobPosting->name }}</p>
                    </td>
                    <td>{{ $item->interviewRound->name }}</td>
                    <td>{{ $item->interviewType->name }}</td>
                    <td>{{ $item->date }}
                        <p>{{ $item->interview_date }}</p>
                        <p class="muted font-12">{{ $item->interview_time . ' (' . $item->interview_duration . 'min)' }}
                        </p>
                    </td>
                    <td>{{ $item->location }}</td>
                    <td>
                        @if ($item->status == 'sheduled')
                            <span class="badge badge-info mr-1">{{ translate('Sheduled') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-light-success mr-1">{{ translate('Completed') }}</span>
                        @elseif ($item->status == 'cancelled')
                            <span class="badge badge-danger mr-1">{{ translate('Cancelled') }}</span>
                        @elseif ($item->status == 'no_show')
                            <span class="badge badge-danger mr-1">{{ translate('No Show') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->interviewFeedback)
                            <span class="badge badge-light-success mr-1">{{ translate('Submitted') }}</span>
                        @else
                            <span class="badge badge-warning mr-1">{{ translate('Pending') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                    data-status="{{ $item->status }}"
                                    data-route="{{ route('recruitment.interview.update_status', ':id') }}"
                                    onclick="status_modal(this)">{{ translate('Change Status') }}</a>

                                <a href="#" class="dropdown-item notify-item" data-module="interview"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.interview.store') }}"
                                    data-route-form="{{ route('recruitment.interview.form') }}"
                                    data-route-edit="{{ route('recruitment.interview.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.interview.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="interview"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.interview.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($interview, 'links'))
        <div class="pagination-wrapper">
            {{ $interview->appends(['wrapper' => 'interview_table_wrapper'])->links() }}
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
