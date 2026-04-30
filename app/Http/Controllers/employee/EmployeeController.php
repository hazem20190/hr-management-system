<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\employee\EmployeeAttachStoreRequest;
use App\Http\Requests\employee\EmployeeStoreRequest;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\employee\Designation;
use App\Models\employee\Employee;
use App\Models\employee\EmployeeAttachment;
use App\Models\employee\Shift;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function list(Request $request)
    {
        $query = Employee::with(['department', 'designation'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Employees = $query->get();
        } else {
            $Employees = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('employee.employee.table', compact('Employees'))->render();
        }

        return view('employee.employee.list', compact('Employees'));
    }

    public function store(EmployeeStoreRequest $request, EmployeeAttachStoreRequest $attach_request)
    {
        $validated = $request->validated();
        $attach_validated = $attach_request->validated();

        Employee::create($validated);
        EmployeeAttachment::create($attach_validated);
        return response()->json(['msg' => translate('Employee created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Employee::with(['department', 'designation']);

        if ($request->show_all) {
            $Employees = $query->get();
        } else {
            $Employees = $query->paginate(10);
        }

        return view('employee.Employee.table', compact('Employees'));
    }

    public function edit(int $id)
    {
        $Employee = Employee::findOrFail($id);
        return response()->json($Employee);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:Employees,name,' . $id,
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Employee = Employee::findOrFail($id);

        $Employee->update($validated);

        return response()->json(['msg' => translate('Employee updated successfully')]);
    }

    public function delete(int $id)
    {
        $Employee = Employee::findOrFail($id);
        $Employee->delete();

        return response()->json([
            'msg' => translate('Employee deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $branches     = Branch::all();
        $departments  = Department::all();
        $designations = Designation::all();
        $shifts       = Shift::all();

        $id = $request->id ?? null;
        if (isset($id)) {
            $Employee = Employee::with(['branch', 'department', 'designation', 'shift'])->findOrFail($id);
            return view('employee.employee.form', compact(['Employee']));
        }
        return view('employee.employee.form', compact([ 'branches', 'departments', 'designations', 'shifts']));
    }

    public function search_form(Request $request)
    {
        return view('employee.Employee.search');
    }

    public function search_results(Request $request)
    {
        $query = Employee::with(['department', 'designation']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                    ->orWhereHas('department', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->orWhereHas('designation', function ($q3) use ($request) {
                        $q3->where('name', 'like', '%' . $request->name . '%');
                    });
            });
        }
        $Employees = $query->paginate(10);
        return view('employee.Employee.table', compact('Employees'))->render();
    }
}
