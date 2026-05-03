<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Models\attendance\Timesheet;
use App\Models\employee\Employee;
use Illuminate\Http\Request;

class TimesheetController extends Controller
{
    public function list(Request $request)
    {
        $query = Timesheet::with('employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Timesheets = $query->get();
        } else {
            $Timesheets = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('attendance.timesheet.table', compact('Timesheets'))->render();
        }

        return view('attendance.timesheet.list', compact('Timesheets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'hours' => 'required|numeric',
            'project' => 'nullable|string',
            'description' => 'required|string',
        ]);
        $validated['status'] = 'pending' ;

        Timesheet::create($validated);
        return response()->json(['msg' => translate('Timesheet created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Timesheet::with('employee');

        if ($request->show_all) {
            $Timesheets = $query->get();
        } else {
            $Timesheets = $query->paginate(10);
        }

        return view('attendance.timesheet.table', compact('Timesheets'));
    }

    public function edit(int $id)
    {
        $Timesheet = Timesheet::findOrFail($id);
        return response()->json($Timesheet);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'hours' => 'required|numeric',
            'project' => 'nullable|string',
            'description' => 'required|string',
        ]);
        $validated['status'] = 'pending' ;

        $Timesheet = Timesheet::findOrFail($id);

        $Timesheet->update($validated);

        return response()->json(['msg' => translate('Timesheet updated successfully')]);
    }

    public function delete(int $id)
    {
        $Timesheet = Timesheet::findOrFail($id);
        $Timesheet->delete();

        return response()->json([
            'msg' => translate('Timesheet deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Timesheet = (isset($id)) ? Timesheet::with('employee')->findOrFail($id) : null;
        $Employees = Employee::select(['id', 'name'])->orderBy('name', 'asc')->get();
        return view('attendance.timesheet.form', compact(['Timesheet', 'Employees']));
    }

    public function search_form(Request $request)
    {
        return view('attendance.timesheet.search');
    }

    public function search_results(Request $request)
    {
        $query = Timesheet::with('employee');
        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $Timesheets = $query->paginate(10);
        return view('attendance.timesheet.table', compact('Timesheets'))->render();
    }
}
