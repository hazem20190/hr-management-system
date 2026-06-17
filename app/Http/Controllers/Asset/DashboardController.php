<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetType;
use App\Services\AssetService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function list(Request $request)
    {
        $assetDetails = Asset::with('assetType')->latest()->get();

        $totalPurchaseCost      = 0;
        $totalDepreciationValue = 0;
        $totalCurrentValue      = 0;

        $depreciation = $assetDetails->each(function ($asset) use (&$totalPurchaseCost, &$totalDepreciationValue, &$totalCurrentValue) {

            $result                         =  AssetService::asset($asset);

            $asset->depreciationValue       = $result['depreciation_value'];
            $asset->depreciationPercentage  = $result['depreciation_percentage'];
            $asset->currentValue            = $result['current_value'];

            $totalPurchaseCost              += $asset->purchase_cost;
            $totalDepreciationValue         += $result['depreciation_value'];
            $totalCurrentValue              += $result['current_value'];
        });

        $underMaintenance = $depreciation->where('status', 'under_maintenance')->take(5);
        $underMaintenanceCount = $depreciation->where('status', 'under_maintenance')->count();
        $assignedCount = $depreciation->where('status', 'assigned')->count();
        $underAvailable = $depreciation->where('status', 'available')->count();
        $totalAssets = $depreciation->count();
        $expiring = $assetDetails->where('warranty_exp_date', '<', today())->take(5);
        $totalAssetTypes = AssetType::with('assets')->get();

        $depreciationPercent = $totalPurchaseCost > 0 ? round(($totalDepreciationValue / $totalPurchaseCost) * 100) : 0;
        $colors = ['blue', 'green', 'orange', 'purple', 'red', 'teal'];

        $data = get_defined_vars();

        if ($request->ajax()) {
            return view('asset.dashboard.list', $data)->render();
        }
        return view('asset.dashboard.list', $data);
    }
}