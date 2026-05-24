@if ($jobLocation->count())
    <table class="table table-bordered center" id="jobLocation_table"
        data-route="{{ route('recruitment.job_location.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Address') }}</th>
                <th>{{ translate('Type') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jobLocation as $item)
                <tr>
                    @if (method_exists($jobLocation, 'currentPage'))
                        <td>{{ ($jobLocation->currentPage() - 1) * $jobLocation->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>
                        @if ($item->remote_work)
                            <span class="text-primary">{{ translate('Remote Work') }}</span>
                        @else
                            {{ $item->address }}
                        @endif
                    </td>
                    <td>
                        @if ($item->remote_work)
                            <span class="badge badge-info mr-1">{{ translate('Remote') }}</span>
                        @else
                            <span class="badge badge-light-secondary mr-1">{{ translate('On-site') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="jobLocation"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.job_location.store') }}"
                                    data-route-form="{{ route('recruitment.job_location.form') }}"
                                    data-route-edit="{{ route('recruitment.job_location.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.job_location.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="jobLocation"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.job_location.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($jobLocation, 'links'))
        <div class="pagination-wrapper">
            {{ $jobLocation->appends(['wrapper' => 'jobLocation_table_wrapper'])->links() }}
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
