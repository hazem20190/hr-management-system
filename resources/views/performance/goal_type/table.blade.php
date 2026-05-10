@if ($GoalType->count())
    <table class="table table-bordered center" id="GoalType_table" data-route="{{ route('performance.goal_type.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('name') }}</th>
                <th>{{ translate('Description') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($GoalType as $item)
                <tr>
                    @if (method_exists($GoalType, 'currentPage'))
                        <td>{{ ($GoalType->currentPage() - 1) * $GoalType->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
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
                                <a href="#" class="dropdown-item notify-item" data-module="GoalType"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('performance.goal_type.store') }}"
                                    data-route-form="{{ route('performance.goal_type.form') }}"
                                    data-route-edit="{{ route('performance.goal_type.edit', ':id') }}"
                                    data-route-update="{{ route('performance.goal_type.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="GoalType"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('performance.goal_type.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($GoalType, 'links'))
        <div clas="pagiaton-wrpper">
            {{ $GoalType->appends(['wrapper' => 'GoalType_table_wrappr'])->links() }}
        </div>
    @endif
@else
    <div lass="col-md-12 col-md-12-padding">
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
