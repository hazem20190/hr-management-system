@if ($holiday->count())
    <table class="table table-bordered center" id="holiday_table"
        data-route="{{ route('organization_structure.holiday.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Holiday Name') }}</th>
                <th>{{ translate('Date') }}</th>
                <th>{{ translate('Category') }}</th>
                <th>{{ translate('Branches') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($holiday as $item)
                <tr>
                    @if (method_exists($holiday, 'currentPage'))
                        <td>{{ ($holiday->currentPage() - 1) * $holiday->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->start_date }}</td>
                    <td>{{ $item->category }}</td>
                    <td>
                        {{ $item->branches->first()->name ?? '--' }}
                        @if ($item->branches->count() > 1)
                            <div> {{ '+' . $item->branches->count() - 1 . ' ' . translate('more') }}</div>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="holiday"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('organization_structure.holiday.store') }}"
                                    data-route-form="{{ route('organization_structure.holiday.form') }}"
                                    data-route-edit="{{ route('organization_structure.holiday.edit', ':id') }}"
                                    data-route-update="{{ route('organization_structure.holiday.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="holiday"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('organization_structure.holiday.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($holiday, 'links'))
        <div class="pagination-wrapper">
            {{ $holiday->appends(['wrapper' => 'holiday_table_wrapper'])->links() }}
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
