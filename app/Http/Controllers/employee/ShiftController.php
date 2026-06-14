<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Models\employee\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function list(Request $request)
    {
        $query = Shift::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Shifts = $query->get();
        } else {
            $Shifts = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('employee.Shift.table', compact('Shifts'))->render();
        }

        return view('employee.Shift.list', compact('Shifts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'from' => 'required|date_format:H:i,H:i:s',
            'to' => 'required|date_format:H:i,H:i:s|after:from',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'required|distinct|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        Shift::create($validated);
        return response()->json(['msg' => translate('Shift created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Shift::query();

        if ($request->show_all) {
            $Shifts = $query->get();
        } else {
            $Shifts = $query->paginate(10);
        }

        return view('employee.Shift.table', compact('Shifts'));
    }

    public function edit(int $id)
    {
        $Shift = Shift::findOrFail($id);
        return response()->json($Shift);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:shifts,name,' . $id,
            'from' => 'required|date_format:H:i,H:i:s',
            'to' => 'required|date_format:H:i,H:i:s|after:from',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'required|distinct|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $Shift = Shift::findOrFail($id);

        $Shift->update($validated);

        return response()->json(['msg' => translate('Shift updated successfully')]);
    }

    public function delete(int $id)
    {
        $Shift = Shift::findOrFail($id);
        $Shift->delete();

        return response()->json([
            'msg' => translate('Shift deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Shift = $id ? Shift::findOrFail($id) : null;

        return view('employee.Shift.form', compact('Shift'));
    }

    public function search_form(Request $request)
    {
        return view('employee.Shift.search');
    }

    public function search_results(Request $request)
    {
        $query = Shift::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $Shifts = $query->paginate(10);
        return view('employee.Shift.table', compact('Shifts'))->render();
    }
}