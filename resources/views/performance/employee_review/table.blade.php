@if ($employeeReview->count())
    <table class="table table-bordered center" id="employeeReview_table"
        data-route="{{ route('performance.employee_review.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('employee') }}</th>
                <th>{{ translate('Reviewer') }}</th>
                <th>{{ translate('Review Cycle') }}</th>
                <th>{{ translate('Review Date') }}</th>
                {{-- <th>{{ translate('Completion Date') }}</th> --}}
                <th>{{ translate('Rating') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employeeReview as $item)
                <tr>
                    @if (method_exists($employeeReview, 'currentPage'))
                        <td>{{ ($employeeReview->currentPage() - 1) * $employeeReview->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->employee?->name }}</td>
                    <td>{{ $item->reviewer?->name }}</td>
                    <td>{{ $item->reviewCycle->name }}</td>
                    <td>{{ $item->reviewDate }}</td>
                    {{-- <td>{{ $item->completionDate }}</td> --}}
                    <td>{{ $item->avg_rating ?? '-' }}/5</td>
                    <td>
                        @if ($item->status == 'scheduled')
                            <span class="badge badge-secondary mr-1">
                                {{ translate('sheduled') }}
                            </span>
                        @elseif ($item->status == 'in_progress')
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
                                <a href="#" class="dropdown-item notify-item" data-module="employeeReview"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('performance.employee_review.store') }}"
                                    data-route-form="{{ route('performance.employee_review.form') }}"
                                    data-route-edit="{{ route('performance.employee_review.edit', ':id') }}"
                                    data-route-update="{{ route('performance.employee_review.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="employeeReview"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('performance.employee_review.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($employeeReview, 'links'))
        <div class="pagination-wrapper">
            {{ $employeeReview->appends(['wrapper' => 'employeeReview_table_wrapper'])->links() }}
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
