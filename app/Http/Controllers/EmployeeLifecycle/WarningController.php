<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\WarningRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Warning;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WarningController extends Controller
{
    public function list(Request $request)
    {
        $query = Warning::with(['employee', 'manager'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $warning = $query->get();
        } else {
            $warning = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.warning.table', compact('warning'))->render();
        }

        return view('EmployeeLifecycle.warning.list', compact('warning'));
    }

    public function store(WarningRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        Warning::create($validated);
        return response()->json(['msg' => translate('warning created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Warning::with(['employee', 'manager']);

        if ($request->show_all) {
            $warning = $query->get();
        } else {
            $warning = $query->paginate(10);
        }

        return view('EmployeeLifecycle.warning.table', compact('warning'));
    }

    public function edit(int $id)
    {
        $warning = Warning::findOrFail($id);
        return response()->json($warning);
    }

    public function update(WarningRequest $request, int $id)
    {
        $validated = $request->validated();

        $warning = Warning::findOrFail($id);

        if ($request->hasFile('document_path')) {
            if ($warning->document_path) {
                Storage::disk('public')->delete($warning->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        if (empty($validated['has_improvement'])) {
            $validated['improvement_plan'] = null;
            $validated['improvement_start_date'] = null;
            $validated['improvement_end_date'] = null;
        }

        $warning->update($validated);

        return response()->json(['msg' => translate('Warning Updated Successfully')]);
    }

    public function delete(int $id)
    {
        $warning = Warning::findOrFail($id);
        if ($warning->document_path) {
            Storage::disk('public')->delete($warning->document_path);
        }
        $warning->delete();

        return response()->json([
            'msg' => translate('warning deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;

        $warning = $id ? Warning::with(['employee', 'manager'])->findOrFail($id) : null;

        $managers = User::select(['id', 'name'])
            ->whereHas('role', function ($q) {
                $q->where('name', 'manager');
            })->orderBy('name', 'asc')->get();

        $employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')->get();

        return view('EmployeeLifecycle.warning.form', compact(['warning', 'managers', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.warning.search');
    }

    public function search_results(Request $request)
    {
        $query = Warning::with(['employee', 'manager']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where(function ($q1) use ($request) {
                    $q1->where('subject', 'like', '%' . $request->name . '%');
                })->orWhereHas('manager', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('employee', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $warning = $query->paginate(10);
        return view('EmployeeLifecycle.warning.table', compact('warning'))->render();
    }
}