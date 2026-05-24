@if ($interviewRound->count())
    <table class="table table-bordered center" id="interviewRound_table"
        data-route="{{ route('recruitment.interview_round.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Job') }}</th>
                <th>{{ translate('Sequence') }}</th>
                <th>{{ translate('Interview Name') }}</th>
                <th>{{ translate('Description') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($interviewRound as $item)
                <tr>
                    @if (method_exists($interviewRound, 'currentPage'))
                        <td>{{ ($interviewRound->currentPage() - 1) * $interviewRound->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->jobPosting->name }}</p>
                        <p class="muted font-12"> {{ $item->jobPosting->code }} </p>
                    </td>
                    <td><span class="badge badge-primary"></span> {{ $item->sequence_number }}</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        @if ($item->description)
                            <span
                                style="display:inline-block; max-width:300px; white-space:nowrap; overflow:hidden;
                                text-overflow:ellipsis; vertical-align:middle;">
                                {{ $item->description }}
                            </span>
                            <i class="icon-info" data-toggle="tooltip" data-placement="top"
                                title="{{ $item->description }}"
                                style="cursor:pointer; margin-left:4px; color:#6c757d;">
                            </i>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="interviewRound"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.interview_round.store') }}"
                                    data-route-form="{{ route('recruitment.interview_round.form') }}"
                                    data-route-edit="{{ route('recruitment.interview_round.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.interview_round.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="interviewRound"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.interview_round.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($interviewRound, 'links'))
        <div class="pagination-wrapper">
            {{ $interviewRound->appends(['wrapper' => 'interviewRound_table_wrapper'])->links() }}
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
