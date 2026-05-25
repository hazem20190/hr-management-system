@if ($candidate->count())
    <table class="table table-bordered center" id="candidate_table"
        data-route="{{ route('recruitment.candidate.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Job') }}</th>
                <th>{{ translate('Source') }}</th>
                <th>{{ translate('Experience') }}</th>
                <th>{{ translate('Expected Salary') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Employee Converted') }}</th>
                <th>{{ translate('Applied') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($candidate as $item)
                <tr>
                    @if (method_exists($candidate, 'currentPage'))
                        <td>{{ ($candidate->currentPage() - 1) * $candidate->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->email }}</p>
                    </td>
                    <td>
                        <p>{{ $item->jobPosting->name }}</p>
                        <p class="muted font-12"> {{ $item->jobPosting->code }} </p>
                    </td>
                    <td>{{ $item->candidateSource->name }}</td>
                    <td>{{ $item->experience }}</td>
                    <td>{{ $item->expected_salary }}</td>
                    <td>
                        @if ($item->status == 'new')
                            <span class="badge badge-info mr-1">{{ translate('New') }}</span>
                        @elseif ($item->status == 'screening')
                            <span class="badge badge-light-warning mr-1">{{ translate('Screening') }}</span>
                        @elseif ($item->status == 'interview')
                            <span class="badge badge-purple mr-1">{{ translate('Interview') }}</span>
                        @elseif ($item->status == 'offer')
                            <span class="badge badge-light-success mr-1">{{ translate('Offer') }}</span>
                        @elseif ($item->status == 'hired')
                            <span class="badge badge-success mr-1">{{ translate('Hired') }}</span>
                        @elseif ($item->status == 'rejected')
                            <span class="badge badge-warning mr-1">{{ translate('Rejected') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->employee_converted)
                            <span class="badge badge-success mr-1">{{ translate('Yes') }}</span>
                        @else
                            <span class="badge badge-secondary mr-1">{{ translate('No') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">


                                @if ($item->status == 'hired' && !$item->employee_converted)
                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('recruitment.candidate.employee_converted', ':id') }}"
                                        onclick="change_status(this)">
                                        {{ translate('Convert To Employee') }}
                                    </a>
                                @endif

                                @if (!$item->employee_converted)
                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-status="{{ $item->status }}"
                                        data-route="{{ route('recruitment.candidate.update_status', ':id') }}"
                                        onclick="status_modal(this)">{{ translate('Change Status') }}</a>

                                    <a href="#" class="dropdown-item notify-item" data-module="candidate"
                                        data-id="{{ $item->id }}"
                                        data-route-store="{{ route('recruitment.candidate.store') }}"
                                        data-route-form="{{ route('recruitment.candidate.form', ['jobId' => $item->job_posting_id]) }}"
                                        data-route-edit="{{ route('recruitment.candidate.edit', ':id') }}"
                                        data-route-update="{{ route('recruitment.candidate.update', ':id') }}"
                                        onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                @endif

                                <a href="#" class="dropdown-item notify-item" data-module="candidate"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.candidate.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($candidate, 'links'))
        <div class="pagination-wrapper">
            {{ $candidate->appends(['wrapper' => 'candidate_table_wrapper'])->links() }}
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
