<?php

namespace App\Http\Controllers\leave;

use App\Http\Controllers\Controller;
use App\Models\leave\LeaveType;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function list(Request $request)
    {
        $query = LeaveType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $LeaveTypes = $query->get();
        } else {
            $LeaveTypes = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('leave.Leave_type.table', compact('LeaveTypes'))->render();
        }

        return view('leave.Leave_type.list', compact('LeaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name',
            'description' => 'nullable|string|max:1000',
            'days_allowed' => 'required|integer|min:0|max:365',
        ]);
        $validated['carry_forward'] = $request->has('carry_forward') ? true : false;
        $validated['paid_leave'] = $request->has('paid_leave') ? true : false;
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        LeaveType::create($validated);

        return response()->json(['msg' => translate('LeaveType created successfully')]);
    }

    public function table(Request $request)
    {
        $query = LeaveType::query();

        if ($request->show_all) {
            $LeaveTypes = $query->get();
        } else {
            $LeaveTypes = $query->paginate(10);
        }

        return view('leave.Leave_type.table', compact('LeaveTypes'));
    }

    public function edit(int $id)
    {
        $LeaveType = LeaveType::findOrFail($id);
        return response()->json($LeaveType);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'days_allowed' => 'required|integer|min:0|max:365',
        ]);
        $validated['carry_forward'] = $request->has('carry_forward') ? true : false;
        $validated['paid_leave'] = $request->has('paid_leave') ? true : false;
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $LeaveType = LeaveType::findOrFail($id);

        $LeaveType->update($validated);

        return response()->json(['msg' => translate('LeaveType updated successfully')]);
    }

    public function delete(int $id)
    {
        $LeaveType = LeaveType::findOrFail($id);
        $LeaveType->delete();

        return response()->json([
            'msg' => translate('LeaveType deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $LeaveType = $id ? LeaveType::findOrFail($id) : null;

        return view('leave.Leave_type.form', compact('LeaveType'));
    }

    public function search_form(Request $request)
    {
        return view('leave.Leave_type.search');
    }

    public function search_results(Request $request)
    {
        $query = LeaveType::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $LeaveTypes = $query->paginate(10);
        return view('leave.Leave_type.table', compact('LeaveTypes'))->render();
    }
}
