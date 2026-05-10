<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\performance\GoalType;
use Illuminate\Http\Request;

class GoalTypeController extends Controller
{
    public function list(Request $request)
    {

        $query = GoalType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $GoalType = $query->get();
        } else {
            $GoalType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.goal_type.table', compact('GoalType'))->render();
        }

        return view('performance.goal_type.list', compact('GoalType'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:goal_types,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        GoalType::create($validated);

        return response()->json(['msg' => translate('Goal Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = GoalType::query();

        if ($request->show_all) {
            $GoalType = $query->get();
        } else {
            $GoalType = $query->paginate(10);
        }

        return view('performance.goal_type.table', compact('GoalType'));
    }


    public function edit(int $id)
    {
        $GoalType = GoalType::findOrFail($id);
        return response()->json($GoalType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:goal_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $GoalType = GoalType::findOrFail($id);

        $GoalType->update($validated);

        return response()->json(['msg' => translate('Goal Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $GoalType = GoalType::findOrFail($id);
        $GoalType->delete();

        return response()->json([
            'msg' => translate('Goal Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $GoalType = $id ? GoalType::findOrFail($id) : null;

        return view('performance.goal_type.form', compact('GoalType'));
    }


    public function search_form(Request $request)
    {
        return view('performance.goal_type.search');
    }


    public function search_results(Request $request)
    {
        $query = GoalType::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $GoalType = $query->paginate(10);
        return view('performance.goal_type.table', compact('GoalType'))->render();
    }
}
