<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Models\Asset\AssetType;
use Illuminate\Http\Request;

class AssetTypeController extends Controller
{
    public function list(Request $request)
    {
        $query = AssetType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $assetType = $query->get();
        } else {
            $assetType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('asset.asset_type.table', compact('assetType'))->render();
        }

        return view('asset.asset_type.list', compact('assetType'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_types,name',
            'description' => 'nullable|string|max:1000',
        ]);
        AssetType::create($validated);

        return response()->json(['msg' => translate('Asset Type created successfully')]);
    }

    public function table(Request $request)
    {
        $query = AssetType::query();

        if ($request->show_all) {
            $assetType = $query->get();
        } else {
            $assetType = $query->paginate(10);
        }

        return view('asset.asset_type.table', compact('assetType'));
    }

    public function edit(int $id)
    {
        $assetType = AssetType::findOrFail($id);
        return response()->json($assetType);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $assetType = AssetType::findOrFail($id);

        $assetType->update($validated);

        return response()->json(['msg' => translate('Asset Type updated successfully')]);
    }

    public function delete(int $id)
    {
        $assetType = AssetType::findOrFail($id);
        $assetType->delete();

        return response()->json([
            'msg' => translate('Asset Type deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $assetType = $id ? AssetType::findOrFail($id) : null;

        return view('asset.asset_type.form', compact('assetType'));
    }

    public function search_form(Request $request)
    {
        return view('asset.asset_type.search');
    }

    public function search_results(Request $request)
    {
        $query = AssetType::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $assetType = $query->paginate(10);
        return view('asset.asset_type.table', compact('assetType'))->render();
    }
}
