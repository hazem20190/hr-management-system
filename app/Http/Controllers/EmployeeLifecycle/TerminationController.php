<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\TerminationRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Termination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TerminationController extends Controller
{
    public function list(Request $request)
    {
        $query = Termination::with('employee')
            ->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $termination = $query->get();
        } else {
            $termination = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.termination.table', compact('termination'))->render();
        }

        return view('EmployeeLifecycle.termination.list', compact('termination'));
    }

    public function store(TerminationRequest $request)
    {
        $validated = $request->validated();

        $employee = Employee::findOrFail($request->employee_id);

        DB::transaction(function () use ($validated, $request, $employee) {

            if ($request->hasFile('document_path')) {
                $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
            } else {
                unset($validated['document_path']);
            }

            Termination::create($validated);

            if ($request->status === 'completed') {
                $employee->update(['status' => 'inactive']);
            }
        });
        return response()->json(['msg' => translate('Termination Created Successfully')]);
    }

    public function table(Request $request)
    {
        $query = Termination::with('employee');

        if ($request->show_all) {
            $termination = $query->get();
        } else {
            $termination = $query->paginate(10);
        }

        return view('EmployeeLifecycle.termination.table', compact('termination'));
    }

    public function edit(int $id)
    {
        $termination = Termination::findOrFail($id);
        return response()->json($termination);
    }

    public function update(TerminationRequest $request, int $id)
    {
        $termination = Termination::findOrFail($id);

        if ($termination->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed Terminations Cannot Be Edited')
            ], 422);
        }

        $validated = $request->validated();

        $employee = Employee::findOrFail($request->employee_id);

        DB::transaction(function () use ($validated, $termination, $request, $employee) {

            if ($request->hasFile('document_path')) {
                if ($termination->document_path) {
                    Storage::disk('public')->delete($termination->document_path);
                    $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
                }
            } else {
                unset($validated['document_path']);
            }

            $termination->update($validated);

            if ($request->status === 'completed') {
                $employee->update(['status' => 'inactive']);
            }
        });
        return response()->json(['msg' => translate('termination updated successfully')]);
    }

    public function delete(int $id)
    {
        $termination = Termination::findOrFail($id);

        if ($termination->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed terminations cannot be deleted')
            ], 422);
        }

        if ($termination->document_path) {
            Storage::disk('public')->delete($termination->document_path);
        }
        $termination->delete();

        return response()->json([
            'msg' => translate('termination deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;

        $termination = $id ? Termination::with('employee')->findOrFail($id) : null;

        $employees = Employee::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        return view('EmployeeLifecycle.termination.form', compact(['termination', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.termination.search');
    }

    public function search_results(Request $request)
    {
        $query = Termination::with('employee');
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('employee', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $termination = $query->paginate(10);
        return view('EmployeeLifecycle.termination.table', compact('termination'))->render();
    }
}