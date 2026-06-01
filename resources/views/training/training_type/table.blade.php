@if ($trainingTypes->count())
    <table class="table table-bordered center" id="trainingTypes_table"
        data-route="{{ route('training.training_type.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Departments') }}</th>
                <th>{{ translate('Programs') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trainingTypes as $item)
                <tr>
                    @if (method_exists($trainingTypes, 'currentPage'))
                        <td>{{ ($trainingTypes->currentPage() - 1) * $trainingTypes->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>
                        @if ($item->departments->count())
                            <div class="d-flex flex-wrap" style="gap: 4px;">
                                @foreach ($item->departments as $department)
                                    <span
                                        class="badge badge-light border d-flex flex-column align-items-start px-2 py-1">
                                        <span class="font-weight-bold">{{ $department->name }}</span>
                                        <span class="text-muted"
                                            style="font-size: 11px;">{{ $item->branch->name }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="badge badge-light border d-flex flex-column align-items-start px-2 py-1">
                                <span class="font-weight-bold text-muted">{{ translate('No Departments') }}</span>
                                <span class="text-muted" style="font-size: 11px;">{{ $item->branch->name }}</span>
                            </span>
                        @endif
                    </td>
                    <td>{{ $item->trainigPrograms?->count() ?? '' }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                    data-branch_id="{{ $item->branch_id }}"
                                    data-assigned="{{ $item->departments->pluck('id')->toJson() }}"
                                    data-route="{{ route('training.training_type.update_status', $item->id) }}"
                                    onclick="status_modal(this)">{{ translate('Assign Departments') }}</a>

                                <a href="#" class="dropdown-item notify-item" data-module="trainingTypes"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('training.training_type.store') }}"
                                    data-route-form="{{ route('training.training_type.form') }}"
                                    data-route-edit="{{ route('training.training_type.edit', ':id') }}"
                                    data-route-update="{{ route('training.training_type.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="trainingTypes"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('training.training_type.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($trainingTypes, 'links'))
        <div class="pagination-wrapper">
            {{ $trainingTypes->appends(['wrapper' => 'trainingTypes_table_wrapper'])->links() }}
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
