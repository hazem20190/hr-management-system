<?php

namespace App\Http\Controllers\leave;

use App\Http\Controllers\Controller;
use App\Models\employee\Employee;
use App\Models\leave\Application;
use App\Models\leave\Balance;
use App\Models\leave\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ApplicationController extends Controller
{
    public function list(Request $request)
    {
        $query = Application::with('employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Applications = $query->get();
        } else {
            $Applications = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('leave.application.table', compact('Applications'))->render();
        }

        return view('leave.application.list', compact('Applications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'leave_type_id' => 'required|integer|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
        ]);
        $validated['days'] = Carbon::parse($request->start_date)->diffInDays($request->end_date) + 1;
        $validated['status'] = 'pending';

        Application::create($validated);

        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);
        $balance = Balance::where(['leave_type_id' => $validated['leave_type_id'], 'employee_id' => $validated['employee_id']])->first();

        Balance::updateOrCreate(
            ['employee_id' => $validated['employee_id'],'leave_type_id' => $validated['leave_type_id'],],
            ['total_days' => $leaveType['days_allowed'], 'used_days' => $balance->used_days ?? 0],
        );

        return response()->json(['msg' => translate('Application created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Application::with(['employee', 'leaveType']);

        if ($request->show_all) {
            $Applications = $query->get();
        } else {
            $Applications = $query->paginate(10);
        }

        return view('leave.application.table', compact('Applications'));
    }

    public function edit(int $id)
    {
        $Application = Application::findOrFail($id);
        if ($Application->status == 'approved') {
            return response()->json(['msg' => translate('You Can not update Application Approved')]);
        }
        return response()->json($Application);
    }

    public function updateStatus(int $id)
    {
        $Application = Application::with(['employee', 'leaveType'])->findOrFail($id);
        if ($Application->status == 'approved') {
            return response()->json(['msg' => translate('You Can not update Application Approved')]);

        } elseif ($Application->status == 'rejected') {
            return response()->json(['msg' => translate('You Can not update Application Rejected')]);

        } elseif ($Application->status == 'pending') {

            $leaveType = LeaveType::findOrFail($Application->leaveType->id);
            $balance = Balance::where(['leave_type_id' => $Application->leaveType->id, 'employee_id' => $Application->employee->id])->first();

            Balance::updateOrCreate(
                ['employee_id' => $Application->employee->id,'leave_type_id' => $Application->leaveType->id],
                ['total_days' => $leaveType['days_allowed'], 'used_days' => $balance->used_days += $Application->days],
            );

            $Application->update(['status' => 'approved']);
        }
        return response()->json(['msg' => translate('Status updated successfully'), 'status' => 200]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'leave_type_id' => 'required|integer|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
        ]);
        $validated['days'] = Carbon::parse($request->start_date)->diffInDays($request->end_date) + 1;
        $validated['status'] = 'pending';

        $Application = Application::findOrFail($id);
        $Application->update($validated);

        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);
        $balance = Balance::where(['leave_type_id' => $validated['leave_type_id'], 'employee_id' => $validated['employee_id']])->first();

        Balance::updateOrCreate(
            ['employee_id' => $validated['employee_id'],'leave_type_id' => $validated['leave_type_id'],],
            ['total_days' => $leaveType['days_allowed'], 'used_days' => $balance->used_days ?? 0],
        );

        return response()->json(['msg' => translate('Application updated successfully')]);
    }

    public function delete(int $id)
    {
        $Application = Application::findOrFail($id);
        $Application->delete();

        return response()->json([
            'msg' => translate('Application deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Application = isset($id) ? Application::with(['employee', 'leaveType'])->findOrFail($id) : null;
        $Employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        $Leaves = LeaveType::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('leave.application.form', compact(['Application', 'Employees', 'Leaves']));
    }

    public function search_form(Request $request)
    {
        return view('leave.application.search');
    }

    public function search_results(Request $request)
    {
        $query = Application::with('employee');
        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $Applications = $query->paginate(10);
        return view('leave.application.table', compact('Applications'))->render();
    }
}
