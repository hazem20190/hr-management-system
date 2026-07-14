<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function list(Request $request)
    {
        $query = Department::with('branch')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Departments = $query->get();
        } else {
            $Departments = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('employee.Department.table', compact('Departments'))->render();
        }

        return view('employee.Department.list', compact('Departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'branch_id' => 'required|integer|exists:branches,id',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Department::create($validated);
        return response()->json(['msg' => translate('Department created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Department::with('branch');

        if ($request->show_all) {
            $Departments = $query->get();
        } else {
            $Departments = $query->paginate(10);
        }

        return view('employee.Department.table', compact('Departments'));
    }

    public function edit(int $id)
    {
        $Department = Department::findOrFail($id);
        return response()->json($Department);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $id,
            'branch_id' => 'required|integer|exists:branches,id',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Department = Department::findOrFail($id);

        $Department->update($validated);

        return response()->json(['msg' => translate('Department updated successfully')]);
    }

    public function delete(int $id)
    {
        $Department = Department::findOrFail($id);
        $Department->delete();

        return response()->json([
            'msg' => translate('Department deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $branches = Branch::all();

        $id = $request->id ?? null;
        if (isset($id)) {
            $Department = Department::with('branch')->findOrFail($id);
            return view('employee.department.form', compact(['Department', 'branches']));
        }
        return view('employee.department.form', compact('branches'));
    }

    public function search_form(Request $request)
    {
        return view('employee.Department.search');
    }

    public function search_results(Request $request)
    {
        $query = Department::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $Departments = $query->paginate(10);
        return view('employee.Department.table', compact('Departments'))->render();
    }
}