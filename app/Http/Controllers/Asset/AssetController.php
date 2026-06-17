<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\AssetRequest;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetAssignment;
use App\Models\Asset\AssetMaintenance;
use App\Models\Asset\AssetType;
use App\Models\employee\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function list(Request $request)
    {
        $query = Asset::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $asset = $query->get();
        } else {
            $asset = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('asset.asset.table', compact('asset'))->render();
        }

        return view('asset.asset.list', compact('asset'));
    }

    public function store(AssetRequest $request)
    {
        $validated = $request->validated();
        DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('asset/image', 'public');
            }
            if ($request->hasFile('document')) {
                $validated['document'] = $request->file('document')->store('asset/document', 'public');
            }
            Asset::create($validated);
        });

        return response()->json(['msg' => translate('Asset created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Asset::query();

        if ($request->show_all) {
            $asset = $query->get();
        } else {
            $asset = $query->paginate(10);
        }

        return view('asset.asset.table', compact('asset'));
    }

    public function edit(int $id)
    {
        $asset = Asset::findOrFail($id);
        return response()->json($asset);
    }

    public function update(AssetRequest $request, int $id)
    {
        $validated = $request->validated();
        $asset = Asset::findOrFail($id);

        DB::transaction(function () use ($request, $validated, $asset) {
            if ($request->hasFile('image')) {
                if ($asset->image) {
                    Storage::disk('public')->delete($asset->image);
                }
                $validated['image'] = $request->file('image')->store('asset/image', 'public');
            }
            if ($request->hasFile('document')) {
                if ($asset->document) {
                    Storage::disk('publicent')->delete($asset->document);
                }
                $validated['document'] = $request->file('document')->store('asset/document', 'public');
            }
            $asset->update($validated);
        });

        return response()->json(['msg' => translate('Asset updated successfully')]);
    }

    public function delete(int $id)
    {
        $asset = Asset::with('assetAssignments', 'assetMaintenances')->findOrFail($id);

        DB::transaction(function () use ($asset) {
            if ($asset->image) {
                Storage::disk('public')->delete($asset->image);
            }
            if ($asset->document) {
                Storage::disk('publicent')->delete($asset->document);
            }
            $asset->delete();
        });

        return response()->json([
            'msg' => translate('Asset deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $asset = $id ? Asset::with('assetType')->findOrFail($id) : null;
        $assetTypes = AssetType::get();

        return view('asset.asset.form', compact('asset', 'assetTypes'));
    }

    public function search_form(Request $request)
    {
        return view('asset.asset.search');
    }

    public function search_results(Request $request)
    {
        $query = Asset::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $asset = $query->paginate(10);
        return view('asset.asset.table', compact('asset'))->render();
    }

    public function assignForm(Request $request)
    {
        $employees = Employee::select(['id', 'name'])->where('status', 'active')->get();

        return view('asset.asset.assign_form', compact('employees'));
    }

    public function assignAsset(Request $request, int $asset_id)
    {
        $validated = $request->validate([
            'employee_id'           => 'required|integer|exists:employees,id',
            'checkout_date'         => 'required|date',
            'expected_return_date'  => 'required|date',
            'checkout_condition'    => 'required|in:new,good,fair,poor',
            'checkout_notes'        => 'nullable|string|max:1000'

        ]);

        $validated['asset_id'] = $asset_id;

        $asset = Asset::findOrFail($validated['asset_id']);

        if ($asset->status !== 'available') {
            return response()->json(['msg' => translate('Asset is not available')]);
        }

        DB::transaction(function () use ($validated, $asset) {
            $asset->update(['status' => 'assigned']);
            AssetAssignment::create($validated);
        });

        return response()->json(['msg' => translate('Asset Created successfully')]);
    }

    public function returnForm(Request $request)
    {
        return view('asset.asset.return_form');
    }

    public function returnAsset(Request $request, int $asset_id)
    {
        $validated = $request->validate([
            'checkin_date'         => 'required|date',
            'checkin_condition'    => 'required|in:new,good,fair,poor',
            'checkin_notes'        => 'nullable|string|max:1000'

        ]);

        $assetAssigned = AssetAssignment::findOrFail($asset_id);

        if ($assetAssigned->asset->status !== 'assigned') {
            return response()->json(['msg' => translate('Asset is not assigned')]);
        }

        DB::transaction(function () use ($validated, $assetAssigned) {
            $assetAssigned->asset->update(['status' => 'available']);
            $assetAssigned->update($validated);
        });

        return response()->json(['msg' => translate('Asset return successfully')]);
    }

    public function maintenanceForm(Request $request)
    {
        return view('asset.asset.maintenance_form');
    }

    public function maintenanceAsset(Request $request, int $asset_id)
    {
        $validated = $request->validate([
            'maintenance_type'      => 'required|in:repair,preventive,calibration,software_update,hardware_upgrade',
            'start_date'            => 'required|date',
            'expected_return_date'  => 'required|date|after_or_equal:start_date',
            'cost'                  => 'required|numeric|min:0',
            'details'               => 'required|string|max:1000',
            'supplier'              => 'nullable|string|max:256',
        ]);

        $validated['asset_id'] = $asset_id;

        $asset = Asset::findOrFail($asset_id);

        if ($asset->status !== 'available') {
            return response()->json(['msg' => translate('Asset is not assigned')]);
        }

        DB::transaction(function () use ($validated, $asset) {
            $asset->update(['status' => 'under_maintenance']);
            AssetMaintenance::create($validated);
        });

        return response()->json(['msg' => translate('Asset under maintenance successfully')]);
    }


    public function returnMaintenance(Request $request, int $asset_id)
    {
        $asset = Asset::findOrFail($asset_id);

        if ($asset->status !== 'under_maintenance') {
            return response()->json(['msg' => translate('Asset is not under maintenance')]);
        }

        $assetMaintenance = $asset->assetMaintenances()->whereNull('end_date')->latest()->take(1);

        DB::transaction(function () use ($asset, $assetMaintenance) {
            $asset->update(['status' => 'available']);
            $assetMaintenance->update(['end_date' => now()->toDateString()]);
        });

        return response()->json(['msg' => translate('Asset return from maintenance successfully'), 'status' => 200]);
    }
}