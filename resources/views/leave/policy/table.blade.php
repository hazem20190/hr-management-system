@if ($Policies->count())
    <table class="table table-bordered center" id="Policy_table" data-route="{{ route('leave.policy.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Policy Name') }}</th>
                <th>{{ translate('Leave Type') }}</th>
                <th>{{ translate('Carry Forward Limit') }}</th>
                <th>{{ translate('Approval') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('created_at') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Policies as $item)
                <tr>
                    @if (method_exists($Policies, 'currentPage'))
                        <td>{{ ($Policies->currentPage() - 1) * $Policies->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif

                    <td>{{ $item->name }}</td>
                    <td>{{ $item->leaveType->name }}</td>
                    <td>{{ $item->carry_forward_limit }}</td>
                    <td>
                        @if ($item->approval == 'required')
                            <span class="badge badge-success d-inline-flex align-items-center px-3 py-2">
                                <i class="icon-check-circle mr-1"></i>
                                {{ translate('Required') }}
                            </span>
                        @else
                            <span class="badge badge-danger d-inline-flex align-items-center px-3 py-2">
                                <i class="icon-x-circle mr-1"></i>
                                {{ translate('Not Required') }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->createdAt }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="Policy"
                                    data-id="{{ $item->id }}" data-route-store="{{ route('leave.policy.store') }}"
                                    data-route-form="{{ route('leave.policy.form') }}"
                                    data-route-edit="{{ route('leave.policy.edit', ':id') }}"
                                    data-route-update="{{ route('leave.policy.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                @if ($item->status == 'pending')
                                    <a href="#" class="dropdown-item notify-item text-success">
                                        {{ translate('Approve') }}
                                    </a>
                                    <a href="#" class="dropdown-item notify-item text-danger">
                                        {{ translate('Reject') }}
                                    </a>
                                @endif
                                <a href="#" class="dropdown-item notify-item" data-module="Policy"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('leave.policy.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($Policies, 'links'))
        <div class="pagination-wrapper">
            {{ $Policies->appends(['wrapper' => 'Policy_table_wrapper'])->links() }}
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
