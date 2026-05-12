<?php

namespace App\Http\Controllers\organization_structure;

use App\Http\Controllers\Controller;
use App\Models\organization_structure\AwardType;
use Illuminate\Http\Request;

class AwardTypeController extends Controller
{
    public function list(Request $request)
    {

        $query = AwardType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $awardType = $query->get();
        } else {
            $awardType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('organization_structure.award_type.table', compact('awardType'))->render();
        }

        return view('organization_structure.award_type.list', compact('awardType'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:award_types,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        AwardType::create($validated);

        return response()->json(['msg' => translate('Award Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = AwardType::query();

        if ($request->show_all) {
            $awardType = $query->get();
        } else {
            $awardType = $query->paginate(10);
        }

        return view('organization_structure.award_type.table', compact('awardType'));
    }


    public function edit(int $id)
    {
        $awardType = AwardType::findOrFail($id);
        return response()->json($awardType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:award_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $awardType = AwardType::findOrFail($id);

        $awardType->update($validated);

        return response()->json(['msg' => translate('Award Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $awardType = AwardType::findOrFail($id);
        $awardType->delete();

        return response()->json([
            'msg' => translate('Award Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $awardType = $id ? AwardType::findOrFail($id) : null;

        return view('organization_structure.award_type.form', compact('awardType'));
    }


    public function search_form(Request $request)
    {
        return view('organization_structure.award_type.search');
    }


    public function search_results(Request $request)
    {
        $query = AwardType::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $awardType = $query->paginate(10);
        return view('organization_structure.award_type.table', compact('awardType'))->render();
    }
}