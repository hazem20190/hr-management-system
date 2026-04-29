<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\employee\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
      public function list(Request $request)
    {

        $query = Branch::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $branchs = $query->get();
        } else {
            $branchs = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('employee.branch.table', compact('branchs'))->render();
        }

        return view('employee.branch.list', compact('branchs'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255', 
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Branch::create($validated);

        return response()->json(['msg' => translate('Branch created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Branch::query();

        if ($request->show_all) {
            $branchs = $query->get();
        } else {
            $branchs = $query->paginate(10);
        }

        return view('employee.branch.table', compact('branchs'));
    }


    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        return response()->json($branch);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:branchs,name,' . $id,
            'description' => 'nullable|string|max:255',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $branch = Branch::findOrFail($id);

        $branch->update($validated);

        return response()->json(['msg' => translate('Branch updated successfully')]);
    }


    public function delete($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();

        return response()->json([
            'msg' => translate('Branch deleted successfully'),
            'status' => 200
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $branch = $id ? Branch::find($id) : null;

        return view('employee.branch.form', compact('branch'));
    }


    public function search_form(Request $request)
    {
        return view('employee.branch.search');
    }


    public function search_results(Request $request)
    {
        $query = Branch::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $branchs = $query->paginate(10);
        return view('employee.branch.table', compact('branchs'))->render();
    }
}
