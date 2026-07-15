@if ($assetType->count())
    <table class="table table-bordered center" id="assetType_table" data-route="{{ route('asset.asset_type.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Asset Type') }}</th>
                <th>{{ translate('Assets') }}</th>
                <th>{{ translate('Description') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($assetType as $item)
                <tr>
                    @if (method_exists($assetType, 'currentPage'))
                        <td>{{ ($assetType->currentPage() - 1) * $assetType->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->assets->count() }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="assetType"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('asset.asset_type.store') }}"
                                    data-route-form="{{ route('asset.asset_type.form') }}"
                                    data-route-edit="{{ route('asset.asset_type.edit', ':id') }}"
                                    data-route-update="{{ route('asset.asset_type.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="assetType"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('asset.asset_type.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($assetType, 'links'))
        <div class="pagination-wrapper">
            {{ $assetType->appends(['wrapper' => 'assetType_table_wrapper'])->links() }}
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
