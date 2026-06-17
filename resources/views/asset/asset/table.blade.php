@if ($asset->count())
    <table class="table table-bordered center" id="asset_table" data-route="{{ route('asset.asset.table') }}">
        <thead>

            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Name') }}</th>
                <th>{{ translate('Asset Code') }}</th>
                <th>{{ translate('Status') }}</th>
                <th>{{ translate('Assigned To') }}</th>
                <th>{{ translate('Purchase Date') }}</th>
                <th>{{ translate('Purchase Cost') }}</th>
                <th>{{ translate('Location') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($asset as $item)
                <tr>
                    @if (method_exists($asset, 'currentPage'))
                        <td>{{ ($asset->currentPage() - 1) * $asset->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->assetType->name }}</p>
                    </td>
                    <td>
                        <p>{{ $item->serial_number }}</p>
                        <p class="muted font-12">{{ $item->code }}</p>
                    </td>
                    <td>
                        @if ($item->status == 'assigned')
                            <span class="badge badge-info mr-1">{{ translate('Assigned') }}</span>
                        @elseif ($item->status == 'available')
                            <span class="badge badge-light-success mr-1">{{ translate('Available') }}</span>
                        @elseif ($item->status == 'under_maintenance')
                            <span class="badge badge-warning mr-1">{{ translate('Under Maintenance') }}</span>
                        @elseif ($item->status == 'disposed')
                            <span class="badge badge-danger mr-1">{{ translate('Disposed') }}</span>
                        @endif
                    </td>
                    @php
                        $assetAssignments = $item->assetAssignments()?->whereNull('checkin_date')->latest()->first();
                    @endphp
                    <td>
                        @if ($item->status == 'assigned')
                            {{ $assetAssignments->employee?->name }}
                        @else
                            <span>--</span>
                        @endif
                    </td>
                    <td>{{ $item->purchase_date }}
                    <td>${{ $item->purchase_cost }}
                    <td>{{ $item->location }}</td>
                    {{-- <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">

                                @if ($item->status == 'available')
                                    <a href="#" class="dropdown-item notify-item"
                                        data-route-store="{{ route('asset.asset.assign_asset', $item->id) }}"
                                        data-route-form="{{ route('asset.asset.assign_form') }}"
                                        onclick="open_modal(this, 'modal-small', '{{ translate('Assign Asset') }}')">
                                        {{ translate('Assign') }}
                                    </a>
                                @endif
                                @if ($item->status == 'assigned')
                                    <a href="#" class="dropdown-item notify-item"
                                        data-id="{{ $assetAssignments->id ?? '' }}"
                                        data-module="asset/return-asset"
                                        data-route-store="{{ route('asset.asset.return_asset', $assetAssignments->id) }}"
                                        data-route-update="{{ route('asset.asset.return_asset', $assetAssignments->id) }}"
                                        data-route-form="{{ route('asset.asset.return_form') }}"
                                        onclick="open_modal(this, 'modal-small', '{{ translate('Return Asset') }}')">
                                        {{ translate('Return') }}
                                    </a>
                                @endif
                                @if ($item->status == 'available')
                                    <a href="#" class="dropdown-item notify-item"
                                        data-route-store="{{ route('asset.asset.maintenance_asset', $item->id) }}"
                                        data-route-form="{{ route('asset.asset.maintenance_form') }}"
                                        onclick="open_modal(this, 'modal-small', '{{ translate('Maintenance Asset') }}')">
                                        {{ translate('Maintenance') }}
                                    </a>
                                @endif
                                @if ($item->status == 'under_maintenance')
                                    <a href="#" class="dropdown-item notify-item" data-id="{{ $item->id }}"
                                        data-route="{{ route('asset.asset.return_maintenance', ':id') }}"
                                        onclick="change_status(this)">
                                        {{ translate('Return from Maintenance') }}
                                    </a>
                                @endif

                                <a href="#" class="dropdown-item notify-item" data-module="asset"
                                    data-id="{{ $item->id }}" data-route-store="{{ route('asset.asset.store') }}"
                                    data-route-form="{{ route('asset.asset.form') }}"
                                    data-route-edit="{{ route('asset.asset.edit', ':id') }}"
                                    data-route-update="{{ route('asset.asset.update', ':id') }}"
                                    onclick="open_modal(this, 'modal-lg', '{{ translate('Edit Asset') }}')">{{ translate('Edit') }}</a>

                                <a href="#" class="dropdown-item notify-item" data-module="asset"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('asset.asset.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td> --}}

                    <td class="text-center">

                        <a href="{{ route('asset.asset_detail.list', $item->id) }}" title="{{ translate('View') }}">
                            <i class="mdi mdi-eye-outline text-info font-20"></i>
                        </a>

                        @if ($item->status == 'available')
                            <a href="#" data-route-store="{{ route('asset.asset.assign_asset', $item->id) }}"
                                data-route-form="{{ route('asset.asset.assign_form') }}"
                                onclick="open_modal(this, 'modal-small', '{{ translate('Assign Asset') }}')"
                                title="{{ translate('Assign') }}">
                                <i class="mdi mdi-account-arrow-right-outline text-primary font-20"></i>
                            </a>
                        @endif

                        @if ($item->status == 'assigned')
                            <a href="#" class="dropdown-item notify-item"
                                data-id="{{ $assetAssignments->id ?? '' }}" data-module="asset/return-asset"
                                data-route-store="{{ route('asset.asset.return_asset', $assetAssignments->id) }}"
                                data-route-update="{{ route('asset.asset.return_asset', $assetAssignments->id) }}"
                                data-route-form="{{ route('asset.asset.return_form') }}"
                                onclick="open_modal(this, 'modal-small', '{{ translate('Return Asset') }}')">
                                {{ translate('Return') }}
                                <i class="mdi mdi-arrow-left-circle-outline text-success font-20"></i>
                            </a>
                        @endif

                        @if ($item->status == 'available')
                            <a href="#"
                                data-route-store="{{ route('asset.asset.maintenance_asset', $item->id) }}"
                                data-route-form="{{ route('asset.asset.maintenance_form') }}"
                                onclick="open_modal(this, 'modal-small', '{{ translate('Maintenance Asset') }}')"
                                title="{{ translate('Maintenance') }}">
                                <i class="mdi mdi-wrench-outline text-info font-20"></i>
                            </a>
                        @endif

                        @if ($item->status == 'under_maintenance')
                            <a href="#" data-id="{{ $item->id }}"
                                data-route="{{ route('asset.asset.return_maintenance', ':id') }}"
                                onclick="change_status(this)" title="{{ translate('Return from Maintenance') }}">
                                <i class="mdi mdi-tools text-secondary font-20"></i>
                            </a>
                        @endif

                        <a href="#" data-module="asset" data-id="{{ $item->id }}"
                            data-route-store="{{ route('asset.asset.store') }}"
                            data-route-form="{{ route('asset.asset.form') }}"
                            data-route-edit="{{ route('asset.asset.edit', ':id') }}"
                            data-route-update="{{ route('asset.asset.update', ':id') }}"
                            onclick="open_modal(this, 'modal-lg', '{{ translate('Edit Asset') }}')"
                            title="{{ translate('Edit') }}">
                            <i class="mdi mdi-pencil-outline text-warning font-20"></i>
                        </a>

                        <a href="#" data-module="asset" data-id="{{ $item->id }}"
                            data-route="{{ route('asset.asset.delete', ':id') }}" onclick="erp_delete(this)"
                            title="{{ translate('Delete') }}">
                            <i class="mdi mdi-delete-outline text-danger font-20"></i>
                        </a>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($asset, 'links'))
        <div class="pagination-wrapper">
            {{ $asset->appends(['wrapper' => 'asset_table_wrapper'])->links() }}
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
