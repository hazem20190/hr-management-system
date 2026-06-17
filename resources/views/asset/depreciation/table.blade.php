<style>
    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-light-danger {
        background-color: rgba(220, 53, 69, 0.1);
    }

    .bg-light-success {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .bg-light-primary {
        background-color: rgba(0, 123, 255, 0.1);
    }

    .stat-card {
        border-radius: 10px;
    }
</style>

@if ($depreciation->count())

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="stat-icon bg-light-danger">
                            <i class="mdi mdi-trending-down text-danger"></i>
                        </div>
                        <span class="text-muted">{{ translate('Total Depreciation') }}</span>
                    </div>
                    <h3 class="text-danger mt-2 mb-1">${{ $totalDepreciationValue }}</h3>
                    <small class="text-danger">
                        {{ translate('of purchase value') }} {{ $depreciationPercent }}%
                        <i class="mdi mdi-trending-down"></i>
                    </small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-danger" style="width: {{ $depreciationPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="stat-icon bg-light-success">
                            <i class="mdi mdi-currency-usd text-success"></i>
                        </div>
                        <span class="text-muted">{{ translate('Total Current Value') }}</span>
                    </div>
                    <h3 class="text-success mt-2 mb-1">${{ $totalCurrentValue }}</h3>
                    <small class="text-success">
                        {{ translate('of purchase value') }} {{ 100 - $depreciationPercent }}%
                        <i class="mdi mdi-trending-up"></i>
                    </small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ 100 - $depreciationPercent }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="stat-icon bg-light-primary">
                            <i class="mdi mdi-cart-outline text-primary"></i>
                        </div>
                        <span class="text-muted">{{ translate('Total Purchase Value') }}</span>
                    </div>
                    <h3 class="text-primary mt-2 mb-1">${{ number_format($totalPurchaseCost, 2) }}</h3>
                    <small class="text-primary">
                        {{ translate('Original cost of all assets') }}
                        <i class="mdi mdi-cart-outline"></i>
                    </small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <table class="table table-bordered center" id="depreciation_table"
        data-route="{{ route('asset.depreciation.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Asset Name') }}</th>
                <th>{{ translate('Purchase Date') }}</th>
                <th>{{ translate('Purchase Cost') }}</th>
                <th>{{ translate('Depreciation Method') }}</th>
                <th>{{ translate('Depreciation') }}</th>
                <th>{{ translate('Depreciation %') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($depreciation as $item)
                <tr>
                    @if (method_exists($depreciation, 'currentPage'))
                        <td>{{ ($depreciation->currentPage() - 1) * $depreciation->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>
                        <p>{{ $item->name }}</p>
                        <p class="muted font-12">{{ $item->assetType->name }}</p>
                    </td>
                    <td>{{ $item->purchase_date }}</td>
                    <td>${{ $item->purchase_cost }}</td>
                    <td>{{ $item->depreciation }}</td>
                    <td>${{ $item->depreciationValue }}</td>
                    <td>%{{ $item->depreciationPercentage }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($depreciation, 'links'))
        <div class="pagination-wrapper">
            {{ $depreciation->appends(['wrapper' => 'depreciation_table_wrapper'])->links() }}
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
