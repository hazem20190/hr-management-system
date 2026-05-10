<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\performance\ReviewCycle;
use Illuminate\Http\Request;

class ReviewCycleController extends Controller
{
    public function list(Request $request)
    {

        $query = ReviewCycle::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $reviewCycle = $query->get();
        } else {
            $reviewCycle = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.review_cycle.table', compact('reviewCycle'))->render();
        }

        return view('performance.review_cycle.list', compact('reviewCycle'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:review_cycles,name',
            'frequency' => 'required|string|in:monthly,quarterly,semi-annual,annual,one-time',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        ReviewCycle::create($validated);

        return response()->json(['msg' => translate('Review Cycle created successfully')]);
    }

    public function table(Request $request)
    {
        $query = ReviewCycle::query();

        if ($request->show_all) {
            $reviewCycle = $query->get();
        } else {
            $reviewCycle = $query->paginate(10);
        }

        return view('performance.review_cycle.table', compact('reviewCycle'));
    }

    public function edit(int $id)
    {
        $reviewCycle = ReviewCycle::findOrFail($id);
        return response()->json($reviewCycle);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:review_cycles,name,' . $id,
            'frequency' => 'required|string|in:monthly,quarterly,semi-annual,annual,one-time',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';
        $reviewCycle = ReviewCycle::findOrFail($id);

        $reviewCycle->update($validated);

        return response()->json(['msg' => translate('Review Cycle updated successfully')]);
    }

    public function delete(int $id)
    {
        $reviewCycle = ReviewCycle::findOrFail($id);
        $reviewCycle->delete();

        return response()->json([
            'msg' => translate('Review Cycle deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $reviewCycle = $id ? ReviewCycle::findOrFail($id) : null;

        return view('performance.review_cycle.form', compact('reviewCycle'));
    }


    public function search_form(Request $request)
    {
        return view('performance.review_cycle.search');
    }


    public function search_results(Request $request)
    {
        $query = ReviewCycle::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $reviewCycle = $query->paginate(10);
        return view('performance.review_cycle.table', compact('reviewCycle'))->render();
    }
}
