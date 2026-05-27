@if ($candidateOnboarding->count())
    <table class="table table-bordered center" id="candidateOnboarding_table"
        data-route="{{ route('recruitment.candidate_onboarding.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Checklist') }}</th>
                <th>{{ translate('Start Date') }}</th>
                <th>{{ translate('Buddy') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Created') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($candidateOnboarding as $item)
                <tr>
                    @if (method_exists($candidateOnboarding, 'currentPage'))
                        <td>{{ ($candidateOnboarding->currentPage() - 1) * $candidateOnboarding->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->employee->name }}</p>
                        <p class="muted font-12">{{ $item->employee->email ?? '' }}</p>
                    </td>
                    <td>{{ $item->onboardingChecklist->name }}</td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->buddyEmployee->name }}</td>
                    <td>
                        @if ($item->status == 'pending')
                            <span class="badge badge-warning mr-1">{{ translate('pending') }}</span>
                        @elseif ($item->status == 'in_progress')
                            <span class="badge badge-info mr-1">{{ translate('In Progress') }}</span>
                        @elseif ($item->status == 'completed')
                            <span class="badge badge-success mr-1">{{ translate('Completed') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                    data-status="{{ $item->status }}"
                                    data-route="{{ route('recruitment.candidate_onboarding.update_status', ':id') }}"
                                    onclick="status_modal(this)">{{ translate('Change Status') }}</a>

                                <a href="#" class="dropdown-item notify-item" data-module="candidateOnboarding"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.candidate_onboarding.store') }}"
                                    data-route-form="{{ route('recruitment.candidate_onboarding.form') }}"
                                    data-route-edit="{{ route('recruitment.candidate_onboarding.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.candidate_onboarding.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="candidateOnboarding"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.candidate_onboarding.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($candidateOnboarding, 'links'))
        <div class="pagination-wrapper">
            {{ $candidateOnboarding->appends(['wrapper' => 'candidateOnboarding_table_wrapper'])->links() }}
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
