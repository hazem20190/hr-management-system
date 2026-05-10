<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\performance\IndicatorCategory;
use Illuminate\Http\Request;

class IndicatorCategoryController extends Controller
{
    public function list(Request $request)
    {

        $query = IndicatorCategory::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $IndicatorCategories = $query->get();
        } else {
            $IndicatorCategories = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.indicator_category.table', compact('IndicatorCategories'))->render();
        }

        return view('performance.indicator_category.list', compact('IndicatorCategories'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:indicator_categories,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        IndicatorCategory::create($validated);

        return response()->json(['msg' => translate('Indicator Category created successfully')]);
    }


    public function table(Request $request)
    {
        $query = IndicatorCategory::query();

        if ($request->show_all) {
            $IndicatorCategories = $query->get();
        } else {
            $IndicatorCategories = $query->paginate(10);
        }

        return view('performance.indicator_category.table', compact('IndicatorCategories'));
    }


    public function edit(int $id)
    {
        $IndicatorCategory = IndicatorCategory::findOrFail($id);
        return response()->json($IndicatorCategory);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:indicator_categories,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $IndicatorCategory = IndicatorCategory::findOrFail($id);

        $IndicatorCategory->update($validated);

        return response()->json(['msg' => translate('Indicator Category updated successfully')]);
    }


    public function delete(int $id)
    {
        $IndicatorCategory = IndicatorCategory::findOrFail($id);
        $IndicatorCategory->delete();

        return response()->json([
            'msg' => translate('Indicator Category deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $IndicatorCategory = $id ? IndicatorCategory::findOrFail($id) : null;

        return view('performance.indicator_category.form', compact('IndicatorCategory'));
    }


    public function search_form(Request $request)
    {
        return view('performance.indicator_category.search');
    }


    public function search_results(Request $request)
    {
        $query = IndicatorCategory::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $IndicatorCategories = $query->paginate(10);
        return view('performance.indicator_category.table', compact('IndicatorCategories'))->render();
    }
}
