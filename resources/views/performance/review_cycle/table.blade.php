@if ($reviewCycle->count())
    <table class="table table-bordered center" id="reviewCycle_table"
        data-route="{{ route('performance.review_cycle.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('name') }}</th>
                <th>{{ translate('Frequency') }}</th>
                <th>{{ translate('Description') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reviewCycle as $item)
                <tr>
                    @if (method_exists($reviewCycle, 'currentPage'))
                        <td>{{ ($reviewCycle->currentPage() - 1) * $reviewCycle->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td><span class="badge badge-info mr-1">{{ $item->frequency }}</span></td>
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
                                <a href="#" class="dropdown-item notify-item" data-module="reviewCycle"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('performance.review_cycle.store') }}"
                                    data-route-form="{{ route('performance.review_cycle.form') }}"
                                    data-route-edit="{{ route('performance.review_cycle.edit', ':id') }}"
                                    data-route-update="{{ route('performance.review_cycle.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="reviewCycle"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('performance.review_cycle.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($reviewCycle, 'links'))
        <div clas="pagiaton-wrpper">
            {{ $reviewCycle->appends(['wrapper' => 'reviewCycle_table_wrappr'])->links() }}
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
