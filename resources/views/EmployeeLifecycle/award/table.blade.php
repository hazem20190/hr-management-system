@if ($award->count())
    <table class="table table-bordered center" id="award_table" data-route="{{ route('EmployeeLifecycle.award.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Employee') }}</th>
                <th>{{ translate('Award Type') }}</th>
                <th>{{ translate('Award Date') }}</th>
                <th>{{ translate('Gift') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($award as $index => $item)
                <tr>
                    @if (method_exists($award, 'currentPage'))
                        <td>{{ ($award->currentPage() - 1) * $award->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/{{ $index }}.jpg"
                                class="rounded-circle mr-3" width="48" height="48"
                                alt="Employee {{ $index }}">

                            <div>
                                <div class="font-weight-bold">
                                    {{ $item->employee->name }}
                                </div>

                                <small class="text-muted">
                                    {{ $item->employee->email }}
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->awardType->name }}</td>
                    <td>{{ $item->awardDate }}</td>
                    <td>{{ $item->gift ?? '--' }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="award"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('EmployeeLifecycle.award.store') }}"
                                    data-route-form="{{ route('EmployeeLifecycle.award.form') }}"
                                    data-route-edit="{{ route('EmployeeLifecycle.award.edit', ':id') }}"
                                    data-route-update="{{ route('EmployeeLifecycle.award.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="award"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('EmployeeLifecycle.award.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($award, 'links'))
        <div class="pagination-wrapper">
            {{ $award->appends(['wrapper' => 'award_table_wrapper'])->links() }}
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
