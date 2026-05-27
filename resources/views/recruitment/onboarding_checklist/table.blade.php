@if ($onboardingChecklist->count())
    <table class="table table-bordered center" id="onboardingChecklist_table"
        data-route="{{ route('recruitment.onboarding_checklist.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Items') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($onboardingChecklist as $item)
                <tr>
                    @if (method_exists($onboardingChecklist, 'currentPage'))
                        <td>{{ ($onboardingChecklist->currentPage() - 1) * $onboardingChecklist->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        @if ($item->default)
                            <span class="badge badge-info mr-1">{{ translate('Default') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->checklistItems->count() }}</td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="onboardingChecklist"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.onboarding_checklist.store') }}"
                                    data-route-form="{{ route('recruitment.onboarding_checklist.form') }}"
                                    data-route-edit="{{ route('recruitment.onboarding_checklist.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.onboarding_checklist.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="onboardingChecklist"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.onboarding_checklist.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($onboardingChecklist, 'links'))
        <div class="pagination-wrapper">
            {{ $onboardingChecklist->appends(['wrapper' => 'onboardingChecklist_table_wrapper'])->links() }}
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
