<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AssetDetailController extends Controller
{
    public function list(Request $request)
    {
        $asset = Asset::with('assetType')->select(['id', 'name', 'serial_number', 'asset_type_id'])->get()->groupBy('asset_type_id');
        $asset_id = $request->id ?? null;

        if ($asset_id) {
            $assetDetail = Asset::with([
                'assetAssignments' => fn($q) => $q->with(['employee' => fn($q2) => $q2->select(['id', 'name', 'profile_image'])]),
                'assetMaintenances',
                'assetType'
            ])->findOrFail($asset_id);
        } else {
            $assetDetail = Asset::with([
                'assetAssignments' => fn($q) => $q->with(['employee' => fn($q2) => $q2->select(['id', 'name', 'profile_image'])]),
                'assetMaintenances',
                'assetType'
            ])->latest()->first();
        }

        $currentAssign = $assetDetail->assetAssignments()->whereNull('checkin_date')->latest()->first();
        $assignments = $assetDetail->assetAssignments()->whereNotNull('checkin_date')->latest()->get();
        $maintenances = $assetDetail->assetMaintenances()->latest()->get();

        $depreciationPercentage = 0;
        $depreciationValue = 0;

        if ($assetDetail->depreciation == 'no_depreciation') {
            $currentValue = round($assetDetail->purchase_cost, 2);
        } elseif ($assetDetail->depreciation == 'straight_line') {

            $daysElapsed = Carbon::parse($assetDetail->purchase_date)->diffInDays(now()->toDateString());

            $depreciationPercentage = min(($daysElapsed / ($assetDetail->useful_life * 365)) * 100, 100);

            $depreciationValue = (($assetDetail->purchase_cost - $assetDetail->salvage_value) * $depreciationPercentage) / 100;

            $currentValue = round(max($assetDetail->purchase_cost - $depreciationValue, $assetDetail->salvage_value), 2);
        } elseif ($assetDetail->depreciation == 'reducing_balance') {

            $rate = (1 / $assetDetail->useful_life) * 2;

            $years = Carbon::parse($assetDetail->purchase_date)->diffInYears(now()->toDateString());

            $depreciationPercentage = min(($years / $assetDetail->useful_life) * 100, 100);

            $residualValue = $assetDetail->purchase_cost * pow(1 - $rate, $years);

            $currentValue = round(max($residualValue, $assetDetail->salvage_value), 2);

            $depreciationValue = round(abs($assetDetail->purchase_cost - $currentValue), 2);
        }

        $data = get_defined_vars();
        // unset($data['asset_id']);
        return view('asset.asset_detail.list', $data);
    }


    public function edit(int $id)
    {
        $assetDetail = AssetMaintenance::findOrFail($id);
        return response()->json($assetDetail);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_details,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $assetDetail = AssetMaintenance::findOrFail($id);

        $assetDetail->update($validated);

        return response()->json(['msg' => translate('Asset maintenance updated successfully')]);
    }

    // public function delete(int $id)
    // {
    //     $assetDetail = Asset::findOrFail($id);
    //     $assetDetail->delete();

    //     return response()->json([
    //         'msg' => translate('Asset Detail deleted successfully'),
    //         'status' => 200,
    //     ]);
    // }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $assetDetail = $id ? AssetMaintenance::findOrFail($id) : null;

        return view('asset.asset_detail.form', compact('assetDetail'));
    }

    public function search_form(Request $request)
    {
        return view('asset.asset_detail.search');
    }

    public function search_results(Request $request)
    {
        $query = Asset::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $assetDetail = $query->paginate(10);
        return view('asset.asset_detail.table', compact('assetDetail'))->render();
    }
}