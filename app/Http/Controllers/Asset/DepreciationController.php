<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\Asset\Asset;
use App\Services\AssetService;
use Illuminate\Http\Request;

class DepreciationController extends Controller
{
    public function list(Request $request)
    {

        $query = Asset::with('assetType')->latest();

        if ($request->show_all) {
            $assetDetails = $query->get();
        } else {
            $assetDetails = $query->paginate(10);
        }

        $totalPurchaseCost      = 0;
        $totalDepreciationValue = 0;
        $totalCurrentValue      = 0;

        $depreciation = $assetDetails->each(function ($asset) use (&$totalPurchaseCost, &$totalDepreciationValue, &$totalCurrentValue) {

            $result                 =  AssetService::asset($asset);

            $asset->depreciationValue   = $result['depreciation_value'];
            $asset->depreciationPercentage   = $result['depreciation_percentage'];
            $asset->currentValue    = $result['current_value'];

            $totalPurchaseCost      += $asset->purchase_cost;
            $totalDepreciationValue += $result['depreciation_value'];
            $totalCurrentValue      += $result['current_value'];
        });

        $depreciationPercent = $totalPurchaseCost > 0 ? round(($totalDepreciationValue / $totalPurchaseCost) * 100) : 0;

        $data = get_defined_vars();

        if ($request->ajax()) {
            return view('asset.depreciation.list', $data)->render();
        }
        return view('asset.depreciation.list', $data);
    }

    public function table(Request $request)
    {
        $query = Asset::with('assetType')->latest();

        if ($request->show_all) {
            $assetDetails = $query->get();
        } else {
            $assetDetails = $query->paginate(10);
        }

        $totalPurchaseCost      = 0;
        $totalDepreciationValue = 0;
        $totalCurrentValue      = 0;

        $depreciation = $assetDetails->each(function ($asset) use (&$totalPurchaseCost, &$totalDepreciationValue, &$totalCurrentValue) {

            $result                 =  AssetService::asset($asset);

            $asset->depreciationValue   = $result['depreciation_value'];
            $asset->depreciationPercentage   = $result['depreciation_percentage'];
            $asset->currentValue    = $result['current_value'];

            $totalPurchaseCost      += $asset->purchase_cost;
            $totalDepreciationValue += $result['depreciation_value'];
            $totalCurrentValue      += $result['current_value'];
        });

        $depreciationPercent = $totalPurchaseCost > 0 ? round(($totalDepreciationValue / $totalPurchaseCost) * 100) : 0;

        $data = get_defined_vars();

        return view('asset.depreciation.list', $data);
    }

    public function search_form(Request $request)
    {
        return view('asset.depreciation.search');
    }

    public function search_results(Request $request)
    {
        $query = Asset::with('assetType');
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $assetDetails = $query->paginate(10);

        $totalPurchaseCost      = 0;
        $totalDepreciationValue = 0;
        $totalCurrentValue      = 0;

        $depreciation = $assetDetails->each(function ($asset) use (&$totalPurchaseCost, &$totalDepreciationValue, &$totalCurrentValue) {

            $result                 =  AssetService::asset($asset);

            $asset->depreciationValue   = $result['depreciation_value'];
            $asset->depreciationPercentage   = $result['depreciation_percentage'];
            $asset->currentValue    = $result['current_value'];

            $totalPurchaseCost      += $asset->purchase_cost;
            $totalDepreciationValue += $result['depreciation_value'];
            $totalCurrentValue      += $result['current_value'];
        });

        $depreciationPercent = $totalPurchaseCost > 0 ? round(($totalDepreciationValue / $totalPurchaseCost) * 100) : 0;

        $data = get_defined_vars();

        return view('asset.depreciation.table', $data)->render();
    }
}