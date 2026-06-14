<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Models\attendance\Policy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PolicyController extends Controller
{
    public function list(Request $request)
    {
        $query = Policy::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Policies = $query->get();
        } else {
            $Policies = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('attendance.policy.table', compact('Policies'))->render();
        }

        return view('attendance.policy.list', compact('Policies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:policies,name',
            'description' => 'nullable|string',
            'late_grace' => 'required|numeric|min:0',
            'early_grace' => 'required|numeric|min:0',
            'overtime_grace' => 'required|numeric|min:0',
            'overtime_rate' => 'required|numeric|min:0',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Policy::create($validated);

        return response()->json(['msg' => translate('Policy created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Policy::query();

        if ($request->show_all) {
            $Policies = $query->get();
        } else {
            $Policies = $query->paginate(10);
        }

        return view('attendance.policy.table', compact('Policies'));
    }

    public function edit(int $id)
    {
        $Policy = Policy::findOrFail($id);
        return response()->json($Policy);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:policies,name,' . $id,
            'description' => 'nullable|string',
            'late_grace' => 'required|numeric|min:0',
            'early_grace' => 'required|numeric|min:0',
            'overtime_grace' => 'required|numeric|min:0',
            'overtime_rate' => 'required|numeric|min:0',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Policy = Policy::findOrFail($id);

        $Policy->update($validated);
        Cache::forget('active_policy');
        return response()->json(['msg' => translate('Policy updated successfully')]);
    }

    public function delete(int $id)
    {
        $Policy = Policy::findOrFail($id);
        $Policy->delete();

        return response()->json([
            'msg' => translate('Policy deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Policy = $id ? Policy::findOrFail($id) : null;

        return view('attendance.policy.form', compact('Policy'));
    }

    public function search_form(Request $request)
    {
        return view('attendance.policy.search');
    }

    public function search_results(Request $request)
    {
        $query = Policy::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $Policies = $query->paginate(10);
        return view('attendance.policy.table', compact('Policies'))->render();
    }
}