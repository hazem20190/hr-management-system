@if ($announcement->count())
    <table class="table table-bordered center" id="announcement_table"
        data-route="{{ route('organization_structure.announcement.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Title') }}</th>
                <th>{{ translate('Category') }}</th>
                <th>{{ translate('Date Range') }}</th>
                <th>{{ translate('Audience') }}</th>
                <th>{{ translate('Attachments') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($announcement as $item)
                <tr>
                    @if (method_exists($announcement, 'currentPage'))
                        <td>{{ ($announcement->currentPage() - 1) * $announcement->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}
                        <div>
                            @if ($item->high_priority)
                                <span class="badge badge-pink">High Priority</span>
                            @endif
                            @if ($item->featured_announcement)
                                <span class="badge badge-purple">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td class="outline-gray-400 background-pink-gradient">{{ $item->category }}</td>
                    <td>{{ $item->start_date . ' -->' . $item->end_date }}
                        <div>
                            @if ($item->end_date < now())
                                <span class="badge badge-danger">Expired</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if ($item->company_wide_announcement)
                            <span class="badge badge-info">Company-wide</span>
                        @endif

                        @if ($item->branch_id)
                            <div class="badge badge-warning">1 Branches</div>
                        @endif

                        @if ($item->department_id)
                            <div class="badge badge-success">1 Departments</div>
                        @endif
                    </td>
                    <td>
                        @if ($item->document_path)
                            <a href="{{ main_path() . asset('storage/' . $item->document_path) }}" target="_blank">
                                <i class="fas fa-file"></i> {{ translate('View') }}
                            </a>
                        @else
                            {{ translate('No Document') }}
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="announcement"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('organization_structure.announcement.store') }}"
                                    data-route-form="{{ route('organization_structure.announcement.form') }}"
                                    data-route-edit="{{ route('organization_structure.announcement.edit', ':id') }}"
                                    data-route-update="{{ route('organization_structure.announcement.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="announcement"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('organization_structure.announcement.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($announcement, 'links'))
        <div class="pagination-wrapper">
            {{ $announcement->appends(['wrapper' => 'announcement_table_wrapper'])->links() }}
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
