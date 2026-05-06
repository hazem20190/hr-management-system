<?php

namespace App\Http\Controllers\leave;

use App\Http\Controllers\Controller;
use App\Models\leave\LeaveType;
use App\Models\leave\Policy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function list(Request $request)
    {
        $query = Policy::with('leaveType')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Policies = $query->get();
        } else {
            $Policies = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('leave.policy.table', compact('Policies'))->render();
        }

        return view('leave.policy.list', compact('Policies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:leave_policies,name',
            'description' => 'nullable|string|max:1000',
            'leave_type_id' => 'required|integer|exists:leave_types,id',
            'carry_forward_limit' => 'nullable|integer',
            'min_day_per_application' => 'required|integer|min:1',
            'max_day_per_application' => 'required|integer|gte:min_day_per_application',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';
        $validated['approval'] = $request->has('approval') ? 'required' : 'not required';

        Policy::create($validated);
        return response()->json(['msg' => translate('Policy created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Policy::with('leaveType');

        if ($request->show_all) {
            $Policies = $query->get();
        } else {
            $Policies = $query->paginate(10);
        }

        return view('leave.policy.table', compact('Policies'));
    }

    public function edit(int $id)
    {
        $Policy = Policy::findOrFail($id);
        return response()->json($Policy);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:leave_policies,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'leave_type_id' => 'required|integer|exists:leave_types,id',
            'carry_forward_limit' => 'nullable|integer',
            'min_day_per_application' => 'required|integer|min:1',
            'max_day_per_application' => 'required|integer|gte:min_day_per_application',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';
        $validated['approval'] = $request->has('approval') ? 'required' : 'not required';

        $Policy = Policy::findOrFail($id);

        $Policy->update($validated);

        return response()->json(['msg' => translate('Policy updated successfully')]);
    }

    public function delete(int $id)
    {
        $Policy = Policy::findOrFail($id);
        $Policy->delete();

        return response()->json([
            'msg' => translate('Policy deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Policy = isset($id) ? Policy::with('leaveType')->findOrFail($id) : null;
        $Leaves = LeaveType::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();

        return view('leave.policy.form', compact(['Policy', 'Leaves']));
    }

    public function search_form(Request $request)
    {
        return view('leave.policy.search');
    }

    public function search_results(Request $request)
    {
        $query = Policy::with('leaveType');
        if ($request->name) {
            $query
                ->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->name . '%');
                })
                ->orWhereHas('leaveType', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                });
        }
        $Policies = $query->paginate(10);
        return view('leave.policy.table', compact('Policies'))->render();
    }
}
