<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\performance\Indicator;
use App\Models\performance\IndicatorCategory;
use Illuminate\Http\Request;

class IndicatorController extends Controller
{
    public function list(Request $request)
    {
        $query = Indicator::with('indicatorCategory')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Indicators = $query->get();
        } else {
            $Indicators = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.indicator.table', compact('Indicators'))->render();
        }

        return view('performance.indicator.list', compact('Indicators'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:indicator_categories,name',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|integer|exists:indicator_categories,id',
            'measure_unit' => 'required|string|min:0',
            'target_value' => 'required|string|min:0',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Indicator::create($validated);
        return response()->json(['msg' => translate('Indicator created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Indicator::with('indicatorCategory');

        if ($request->show_all) {
            $Indicators = $query->get();
        } else {
            $Indicators = $query->paginate(10);
        }

        return view('performance.indicator.table', compact('Indicators'));
    }

    public function edit(int $id)
    {
        $Indicator = Indicator::findOrFail($id);
        return response()->json($Indicator);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:indicator_categories,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|integer|exists:indicator_categories,id',
            'measure_unit' => 'required|string|min:0',
            'target_value' => 'required|string|min:0',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Indicator = Indicator::findOrFail($id);

        $Indicator->update($validated);

        return response()->json(['msg' => translate('Indicator updated successfully')]);
    }

    public function delete(int $id)
    {
        $Indicator = Indicator::findOrFail($id);
        $Indicator->delete();

        return response()->json([
            'msg' => translate('Indicator deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Indicator = $id ? Indicator::with('indicatorCategory')->findOrFail($id) : null;
        $categories = IndicatorCategory::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();

        return view('performance.indicator.form', compact(['Indicator', 'categories']));
    }

    public function search_form(Request $request)
    {
        return view('performance.indicator.search');
    }

    public function search_results(Request $request)
    {
        $query = Indicator::with('indicatorCategory');
        if ($request->name) {
            $query
                ->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->name . '%');
                })
                ->orWhereHas('indicatorCategory', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                });
        }
        $Indicators = $query->paginate(10);
        return view('performance.indicator.table', compact('Indicators'))->render();
    }
}
