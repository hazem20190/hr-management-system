@if ($branchs->count())
    <table class="table table-bordered" id="branch_table"
        data-route="{{ route('employee_master.branch.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th> 
                <th>{{ translate('name') }}</th> 
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
 
            </tr>
        </thead>
        <tbody>
            @foreach ($branchs as $item)
                <tr>
                    @if (method_exists($branchs, 'currentPage'))
                        <td>{{ ($branchs->currentPage() - 1) * $branchs->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                   
                    <td>

                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="branch"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('employee_master.branch.store') }}"
                                    data-route-form="{{ route('employee_master.branch.form') }}"
                                    data-route-edit="{{ route('employee_master.branch.edit', ':id') }}"
                                    data-route-update="{{ route('employee_master.branch.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="branch"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('employee_master.branch.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($branchs, 'links'))
        <div class="pagination-wrapper">
            {{ $branchs->appends(['wrapper' => 'branch_table_wrapper'])->links() }}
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
