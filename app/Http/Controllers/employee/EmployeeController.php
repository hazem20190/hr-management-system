<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\employee\EmployeeStoreRequest;
use App\Http\Requests\employee\EmployeeUpdateRequest;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\employee\Designation;
use App\Models\employee\Employee;
use App\Models\employee\EmployeeAttachment;
use App\Models\employee\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function store(EmployeeStoreRequest $request)
    {
        $validated = $request->validated();
        $validated['login_status'] = $request->has('login_status') ? 1 : 0;

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('employees/images', 'public');
        }

        unset($validated['attachments']);

        $employee = Employee::create($validated);

        if ($request->hasFile("attachments")) {
            foreach ($request->file('attachments') as $index => $item) {
                if (!isset($item['path'])) {
                    continue;
                }

                $path = $item['path']->store('employees/attachments', 'public');

                EmployeeAttachment::create([
                    'path' => $path,
                    'employee_id' => $employee->id,
                    'type' => $request->input("attachments.$index.type"),
                    'expired_date' => $request->input("attachments.$index.expired_date"),
                    'status' => $request->input("attachments.$index.status", 'active'),
                    'approval_status' => $request->input("attachments.$index.approval_status", 'pending'),
                ]);
            }
        }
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
        // $Employee = Employee::findOrFail($id);
        $Employee = Employee::with(['branch', 'department', 'designation', 'shift'])->findOrFail($id);
        return response()->json($Employee);
    }

    public function update(EmployeeUpdateRequest $request, int $id)
    {
        $validated = $request->validated();
        $validated['login_status'] = $request->has('login_status') ? 1 : 0;
        $Employee = Employee::findOrFail($id);

        if ($request->hasFile('profile_image')) {
            Storage::disk('public')->delete($Employee->profile_image);
            $validated['profile_image'] = $request->file('profile_image')->store('employees/images', 'public');
        }

        unset($validated['attachments']);

        $Employee->update($validated);

        if ($request->has('attachments')) {
            foreach ($request->file('attachments') as $index => $item) {
                if (!isset($item['path'])) {
                    continue;
                }

                $path = $item['path']->store('employees/attachments', 'public');

                EmployeeAttachment::create([
                    'path' => $path,
                    'employee_id' => $Employee->id,
                    'type' => $request->input("attachments.$index.type"),
                    'expired_date' => $request->input("attachments.$index.expired_date"),
                    'status' => $request->input("attachments.$index.status", 'active'),
                    'approval_status' => $request->input("attachments.$index.approval_status", 'pending'),
                ]);
            }
        }

        return response()->json(['msg' => translate('Employee updated successfully')]);
    }

    public function delete(int $id)
    {
        $Employee = Employee::findOrFail($id);
        if ($Employee->profile_image) {
            Storage::disk('public')->delete($Employee->profile_image);
        }
        $attachments = EmployeeAttachment::where('employee_id', $id)->get();
        foreach ($attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $Employee->delete();
        EmployeeAttachment::where('employee_id', $id)->delete();
        return response()->json([
            'msg' => translate('Employee deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $designations = Designation::all();
        $shifts = Shift::all();

        $id = $request->id ?? null;
        if (isset($id)) {
            $Employee = Employee::with(['branch', 'department', 'designation', 'shift'])->findOrFail($id);
            return view('employee.employee.form', compact(['Employee', 'branches', 'departments', 'designations', 'shifts']));
        }
        return view('employee.employee.form', compact(['branches', 'departments', 'designations', 'shifts']));
    }

    public function search_form(Request $request)
    {
        return view('employee.Employee.search');
    }

    public function search_results(Request $request)
    {
        $query = Employee::with(['branch', 'department', 'designation', 'shift']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%')
                    ->orWhereHas('branch', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->orWhereHas('department', function ($q3) use ($request) {
                        $q3->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->orWhereHas('designation', function ($q4) use ($request) {
                        $q4->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->orWhereHas('shift', function ($q5) use ($request) {
                        $q5->where('name', 'like', '%' . $request->name . '%');
                    });
            });
        }
        $Employees = $query->paginate(10);
        return view('employee.Employee.table', compact('Employees'))->render();
    }
}
