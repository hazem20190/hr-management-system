<?php

namespace App\Http\Controllers\organization_structure;

use App\Http\Controllers\Controller;
use App\Http\Requests\organization_structure\HolidayRequest;
use App\Models\employee\Branch;
use App\Models\organization_structure\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function list(Request $request)
    {

        $query = Holiday::with('branches')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $holiday = $query->get();
        } else {
            $holiday = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('organization_structure.holiday.table', compact('holiday'))->render();
        }

        return view('organization_structure.holiday.list', compact('holiday'));
    }


    public function store(HolidayRequest $request)
    {
        $validated = $request->validated();

        unset($validated['branch_ids']);
        $holiday = Holiday::create($validated);

        $holiday->branches()->sync($request->input('branch_ids'));

        return response()->json(['msg' => translate('Holiday created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Holiday::with('branches');

        if ($request->show_all) {
            $holiday = $query->get();
        } else {
            $holiday = $query->paginate(10);
        }

        return view('organization_structure.holiday.table', compact('holiday'));
    }


    public function edit(int $id)
    {
        $holiday = Holiday::findOrFail($id);
        return response()->json($holiday);
    }


    public function update(HolidayRequest $request, int $id)
    {
        $validated = $request->validated();

        unset($validated['branch_ids']);

        $holiday = Holiday::findOrFail($id);

        $holiday->update($validated);

        $holiday->branches()->sync($request->input('branch_ids'));

        return response()->json(['msg' => translate('Holiday updated successfully')]);
    }


    public function delete(int $id)
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return response()->json([
            'msg' => translate('Holiday deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $holiday = $id ? Holiday::with('branches')->findOrFail($id) : null;
        $branches = Branch::select(['id', 'name'])->where('status', 'active')->get();

        return view('organization_structure.holiday.form', compact('holiday', 'branches'));
    }


    public function search_form(Request $request)
    {
        return view('organization_structure.holiday.search');
    }


    public function search_results(Request $request)
    {
        $query = Holiday::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $holiday = $query->paginate(10);
        return view('organization_structure.holiday.table', compact('holiday'))->render();
    }
}
