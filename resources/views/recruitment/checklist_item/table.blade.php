@if ($checklistItem->count())
    <table class="table table-bordered center" id="checklistItem_table"
        data-route="{{ route('recruitment.checklist_item.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Checklist') }}</th>
                <th>{{ translate('Task') }}</th>
                <th>{{ translate('Category') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($checklistItem as $item)
                <tr>
                    @if (method_exists($checklistItem, 'currentPage'))
                        <td>{{ ($checklistItem->currentPage() - 1) * $checklistItem->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->onboardingChecklist->name }}</td>
                    <td>
                        <p>{{ $item->name }}</p>
                        @if ($item->required)
                            <span class="badge badge-light-danger mr-1">{{ translate('Required') }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->category == 'documentation')
                            <span class="badge badge-success mr-1">
                                {{ translate('Documentation') }}
                            </span>
                        @elseif ($item->category == 'it_setup')
                            <span class="badge badge-purple mr-1">
                                {{ translate('It Setup') }}
                            </span>
                        @elseif ($item->category == 'training')
                            <span class="badge badge-warning mr-1">
                                {{ translate('Training') }}
                            </span>
                        @elseif ($item->category == 'hr')
                            <span class="badge badge-primary mr-1">
                                {{ translate('HR') }}
                            </span>
                        @elseif ($item->category == 'facilities')
                            <span class="badge badge-info mr-1">
                                {{ translate('Facilities') }}
                            </span>
                        @elseif ($item->category == 'other')
                            <span class="badge badge-secondary mr-1">
                                {{ translate('Other') }}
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
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="checklistItem"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.checklist_item.store') }}"
                                    data-route-form="{{ route('recruitment.checklist_item.form') }}"
                                    data-route-edit="{{ route('recruitment.checklist_item.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.checklist_item.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="checklistItem"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.checklist_item.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($checklistItem, 'links'))
        <div class="pagination-wrapper">
            {{ $checklistItem->appends(['wrapper' => 'checklistItem_table_wrapper'])->links() }}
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
