<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\employee\Designation;
use Illuminate\Http\Request;

class DesignationController extends Controller
{
    public function list(Request $request)
    {
        $query = Designation::with('branch', 'department')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Designations = $query->get();
        } else {
            $Designations = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('employee.Designation.table', compact('Designations'))->render();
        }

        return view('employee.Designation.list', compact('Designations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'branch_id'     => 'required|integer|exists:branches,id',
            'department_id' => 'required|integer|exists:departments,id',

        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Designation::create($validated);
        return response()->json(['msg' => translate('Designation created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Designation::with('branch', 'department');

        if ($request->show_all) {
            $Designations = $query->get();
        } else {
            $Designations = $query->paginate(10);
        }

        return view('employee.Designation.table', compact('Designations'));
    }

    public function edit(int $id)
    {
        $Designation = Designation::findOrFail($id);
        return response()->json($Designation);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:Designations,name,' . $id,
            'branch_id'     => 'required|integer|exists:branches,id',
            'department_id' => 'required|integer|exists:departments,id',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Designation = Designation::findOrFail($id);

        $Designation->update($validated);

        return response()->json(['msg' => translate('Designation updated successfully')]);
    }

    public function delete(int $id)
    {
        $Designation = Designation::findOrFail($id);
        $Designation->delete();

        return response()->json([
            'msg' => translate('Designation deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $id = $request->id ?? null;
        if (isset($id)) {
            $Designation = Designation::with(['branch', 'department'])->findOrFail($id);
            return view('employee.Designation.form', compact(['Designation', 'branches', 'departments']));
        }
        return view('employee.Designation.form', compact(['branches', 'departments']));
    }

    public function search_form(Request $request)
    {
        return view('employee.Designation.search');
    }

    public function search_results(Request $request)
    {
        $query = Designation::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $Designations = $query->paginate(10);
        return view('employee.Designation.table', compact('Designations'))->render();
    }
}