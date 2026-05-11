<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\employee\Employee;
use App\Models\performance\Goal;
use App\Models\performance\GoalType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function list(Request $request)
    {
        $query = Goal::with(['GoalType', 'employee'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $goal = $query->get();
        } else {
            $goal = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.goal.table', compact('goal'))->render();
        }

        return view('performance.goal.list', compact('goal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:goals,name',
            'description' => 'nullable|string|max:1000',
            'employee_id' => 'required|integer|exists:employees,id',
            'goal_type_id' => 'required|integer|exists:goal_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'target' => 'nullable|string',
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|string|in:not started,inprogress,completed',
        ]);
        $validated['start_date'] = Carbon::parse($request->start_date)->format('Y-m-d');
        $validated['end_date'] = Carbon::parse($request->end_date)->format('Y-m-d');
        Goal::create($validated);
        return response()->json(['msg' => translate('Goal created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Goal::with(['goalType', 'employee']);

        if ($request->show_all) {
            $goal = $query->get();
        } else {
            $goal = $query->paginate(10);
        }

        return view('performance.goal.table', compact('goal'));
    }

    public function edit(int $id)
    {
        $goal = Goal::findOrFail($id);
        return response()->json($goal);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:goals,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'employee_id' => 'required|integer|exists:employees,id',
            'goal_type_id' => 'required|integer|exists:goal_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'target' => 'nullable|string',
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|string|in:not started,inprogress,completed',
        ]);
        $validated['start_date'] = Carbon::parse($request->start_date)->format('Y-m-d');
        $validated['end_date'] = Carbon::parse($request->end_date)->format('Y-m-d');
        $goal = Goal::findOrFail($id);

        $goal->update($validated);

        return response()->json(['msg' => translate('Goal updated successfully')]);
    }

    public function delete(int $id)
    {
        $goal = Goal::findOrFail($id);
        $goal->delete();

        return response()->json([
            'msg' => translate('Goal deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $goal = $id ? Goal::with(['goalType', 'employee'])->findOrFail($id) : null;
        $goalTypes = GoalType::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        $employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('performance.goal.form', compact(['goal', 'goalTypes', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('performance.goal.search');
    }

    public function search_results(Request $request)
    {
        $query = Goal::with(['goalType', 'employee']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                    ->orWhereHas('goalType', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->orWhereHas('employee', function ($q3) use ($request) {
                        $q3->where('name', 'like', '%' . $request->name . '%');
                    });
            });
        }
        $goal = $query->paginate(10);
        return view('performance.goal.table', compact('goal'))->render();
    }
}
