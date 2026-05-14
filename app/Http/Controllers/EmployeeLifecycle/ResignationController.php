<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\ResignationRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Resignation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResignationController extends Controller
{
    public function list(Request $request)
    {
        $query = Resignation::with('employee')
            ->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $resignation = $query->get();
        } else {
            $resignation = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.resignation.table', compact('resignation'))->render();
        }

        return view('EmployeeLifecycle.resignation.list', compact('resignation'));
    }

    public function store(ResignationRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $employee = Employee::findOrFail($request->employee_id);

        DB::transaction(function () use ($validated, $request, $employee) {

            Resignation::create($validated);

            if ($request->status === 'completed') {
                $employee->update(['status' => 'inactive']);
            }
        });
        return response()->json(['msg' => translate('resignation created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Resignation::with(['employee', 'toBranch', 'toDepartment', 'toDesignation', 'fromBranch', 'fromDepartment', 'fromDesignation']);

        if ($request->show_all) {
            $resignation = $query->get();
        } else {
            $resignation = $query->paginate(10);
        }

        return view('EmployeeLifecycle.resignation.table', compact('resignation'));
    }

    public function edit(int $id)
    {
        $resignation = Resignation::findOrFail($id);
        return response()->json($resignation);
    }

    public function update(ResignationRequest $request, int $id)
    {
        $resignation = Resignation::findOrFail($id);

        if ($resignation->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed resignations cannot be edited')
            ], 422);
        }

        $validated = $request->validated();

        if ($request->hasFile('document_path')) {
            if ($resignation->document_path) {
                Storage::disk('public')->delete($resignation->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $employee = Employee::findOrFail($request->employee_id);

        DB::transaction(function () use ($validated, $resignation, $request, $employee) {

            $resignation->update($validated);

            if ($request->status === 'completed') {
                $employee->update(['status' => 'inactive']);
            }
        });
        return response()->json(['msg' => translate('resignation updated successfully')]);
    }

    public function delete(int $id)
    {
        $resignation = Resignation::findOrFail($id);

        if ($resignation->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed resignations cannot be deleted')
            ], 422);
        }

        if ($resignation->document_path) {
            Storage::disk('public')->delete($resignation->document_path);
        }
        $resignation->delete();

        return response()->json([
            'msg' => translate('resignation deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;

        $resignation = $id ? Resignation::with('employee')->findOrFail($id) : null;

        $employees = Employee::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        return view('EmployeeLifecycle.resignation.form', compact(['resignation', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.resignation.search');
    }

    public function search_results(Request $request)
    {
        $query = Resignation::with('employee');
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('employee', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $resignation = $query->paginate(10);
        return view('EmployeeLifecycle.resignation.table', compact('resignation'))->render();
    }
}
