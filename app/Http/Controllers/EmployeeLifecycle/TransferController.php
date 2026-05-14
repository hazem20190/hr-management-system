<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\employee\Designation;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransferController extends Controller
{
    public function list(Request $request)
    {
        $query = Transfer::with(['employee', 'toBranch', 'toDepartment', 'toDesignation', 'fromBranch', 'fromDepartment', 'fromDesignation'])
            ->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $transfer = $query->get();
        } else {
            $transfer = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.transfer.table', compact('transfer'))->render();
        }

        return view('EmployeeLifecycle.transfer.list', compact('transfer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'to_branch_id' => 'required|integer|exists:branches,id',
            'to_department_id' => 'required|integer|exists:departments,id',
            'to_designation_id' => 'required|integer|exists:designations,id',
            'transfer_date' => 'required|date',
            'effective_date' => 'required|date|after_or_equal:transfer_date',
            'reason' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $employee = Employee::findOrFail($request->employee_id);
        if (
            $validated['to_branch_id']      == $employee->branch_id &&
            $validated['to_department_id']  == $employee->department_id &&
            $validated['to_designation_id'] == $employee->designation_id
        ) {
            return response()->json([
                'msg' => translate('Employee is already in the selected branch, department and designation')
            ], 422);
        }

        $validated['from_branch_id'] = $employee->branch_id;
        $validated['from_department_id'] = $employee->department_id;
        $validated['from_designation_id'] = $employee->designation_id;

        DB::transaction(function () use ($validated, $request, $employee) {

            Transfer::create($validated);

            if ($request->status === 'approved') {
                $employee->update([
                    'branch_id' => $validated['to_branch_id'],
                    'department_id' => $validated['to_department_id'],
                    'designation_id' => $validated['to_designation_id']
                ]);
            }
        });
        return response()->json(['msg' => translate('transfer created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Transfer::with(['employee', 'toBranch', 'toDepartment', 'toDesignation', 'fromBranch', 'fromDepartment', 'fromDesignation']);

        if ($request->show_all) {
            $transfer = $query->get();
        } else {
            $transfer = $query->paginate(10);
        }

        return view('EmployeeLifecycle.transfer.table', compact('transfer'));
    }

    public function edit(int $id)
    {
        $transfer = Transfer::findOrFail($id);
        return response()->json($transfer);
    }

    public function update(Request $request, int $id)
    {
        $transfer = Transfer::findOrFail($id);

        if ($transfer->status === 'approved') {
            return response()->json([
                'msg' => translate('Approved transfers cannot be edited')
            ], 422);
        }

        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'to_branch_id' => 'required|integer|exists:branches,id',
            'to_department_id' => 'required|integer|exists:departments,id',
            'to_designation_id' => 'required|integer|exists:designations,id',
            'transfer_date' => 'required|date',
            'effective_date' => 'required|date|after_or_equal:transfer_date',
            'reason' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);


        if ($request->hasFile('document_path')) {
            if ($transfer->document_path) {
                Storage::disk('public')->delete($transfer->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $employee = Employee::findOrFail($request->employee_id);

        if (
            $validated['to_branch_id']      == $employee->branch_id &&
            $validated['to_department_id']  == $employee->department_id &&
            $validated['to_designation_id'] == $employee->designation_id
        ) {
            return response()->json([
                'msg' => translate('Employee is already in the selected branch, department and designation')
            ], 422);
        }

        DB::transaction(function () use ($validated, $transfer, $request, $employee) {

            $transfer->update($validated);

            if ($request->status === 'approved') {
                $employee->update([
                    'branch_id' => $validated['to_branch_id'],
                    'department_id' => $validated['to_department_id'],
                    'designation_id' => $validated['to_designation_id']
                ]);
            }
        });

        return response()->json(['msg' => translate('transfer updated successfully')]);
    }

    public function delete(int $id)
    {
        $transfer = Transfer::findOrFail($id);

        if ($transfer->status === 'approved') {
            return response()->json([
                'msg' => translate('Approved transfers cannot be deleted')
            ], 422);
        }

        if ($transfer->document_path) {
            Storage::disk('public')->delete($transfer->document_path);
        }
        $transfer->delete();

        return response()->json([
            'msg' => translate('transfer deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $transfer = $id ? Transfer::with(['employee', 'toBranch', 'toDepartment', 'toDesignation', 'fromBranch', 'fromDepartment', 'fromDesignation'])
            ->findOrFail($id) : null;
        $branches = Branch::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        $departments = Department::select(['id', 'name', 'branch_id'])
            ->orderBy('name', 'asc')
            ->get();
        $designations = Designation::select(['id', 'name', 'department_id'])
            ->orderBy('name', 'asc')
            ->get();
        $employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('EmployeeLifecycle.transfer.form', compact(['transfer', 'branches', 'departments', 'designations', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.transfer.search');
    }

    public function search_results(Request $request)
    {
        $query = Transfer::with(['employee', 'toBranch', 'toDepartment', 'toDesignation', 'fromBranch', 'fromDepartment', 'fromDesignation']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('toBranch', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('toDesignation', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('employee', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('toDepartment', function ($q4) use ($request) {
                    $q4->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $transfer = $query->paginate(10);
        return view('EmployeeLifecycle.transfer.table', compact('transfer'))->render();
    }
}