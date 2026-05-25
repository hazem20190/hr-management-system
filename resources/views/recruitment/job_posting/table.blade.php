@if ($jobPosting->count())
    <table class="table table-bordered center" id="jobPosting_table"
        data-route="{{ route('recruitment.job_posting.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Code') }}</th>
                <th>{{ translate('Title') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Location') }}</th>
                <th>{{ translate('Salary Rang') }}</th>
                <th>{{ translate('Applications') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Deadline') }}</th>
                <th>{{ translate('Apply Job') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jobPosting as $item)
                <tr>
                    @if (method_exists($jobPosting, 'currentPage'))
                        <td>{{ ($jobPosting->currentPage() - 1) * $jobPosting->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->code }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->jobType->name }}</td>
                    <td>{{ $item->jobLocation->name }}</td>
                    <td>{{ '$' . $item->min_salary . ' - ' . '$' . $item->max_salary }}</td>
                    <td>{{ $item->number_of_positions }}</td>
                    <td>
                        @if ($item->status == 'draft')
                            <span class="badge badge-warning mr-1">{{ translate('Draft') }}</span>
                        @elseif ($item->status == 'published')
                            <span class="badge badge-light-success mr-1">{{ translate('Published') }}</span>
                        @elseif ($item->status == 'closed')
                            <span class="badge badge-danger mr-1">{{ translate('Closed') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->end_date }}</td>

                    <td>
                        @if ($item->status == 'closed')
                            <span class="badge badge-danger mr-1">{{ translate('Closed') }}</span>
                        @elseif ($item->status == 'draft')
                            <span class="badge badge-info mr-1">{{ translate('Soon') }}</span>
                        @else
                            <a class="badge badge-light-success mr-1" data-module="candidate"
                                data-table="#candidate_table"
                                data-route-store="{{ route('recruitment.candidate.store') }}"
                                data-route-form="{{ route('recruitment.candidate.form', ['jobId' => $item->id]) }}"
                                onclick="form_modal(this)" href="#">
                                {{ translate('Apply Job') }}
                            </a>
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
                                    data-route="{{ route('recruitment.job_posting.update_status', ':id') }}"
                                    onclick="status_modal(this)">{{ translate('Change Status') }}</a>

                                <a href="#" class="dropdown-item notify-item" data-module="jobPosting"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.job_posting.store') }}"
                                    data-route-form="{{ route('recruitment.job_posting.form') }}"
                                    data-route-edit="{{ route('recruitment.job_posting.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.job_posting.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="jobPosting"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.job_posting.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($jobPosting, 'links'))
        <div class="pagination-wrapper">
            {{ $jobPosting->appends(['wrapper' => 'jobPosting_table_wrapper'])->links() }}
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
