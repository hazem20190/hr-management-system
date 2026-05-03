<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Models\attendance\Regularization;
use App\Models\employee\Employee;
use Illuminate\Http\Request;

class RegularizationController extends Controller
{
    public function list(Request $request)
    {
        $query = Regularization::with('employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Regularizations = $query->get();
        } else {
            $Regularizations = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('attendance.regularization.table', compact('Regularizations'))->render();
        }

        return view('attendance.regularization.list', compact('Regularizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'clockin' => 'nullable|date_format:H:i',
            'clockout' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string',
        ]);
        $validated['status'] = 'pending';

        Regularization::create($validated);
        return response()->json(['msg' => translate('Regularization created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Regularization::with('employee');

        if ($request->show_all) {
            $Regularizations = $query->get();
        } else {
            $Regularizations = $query->paginate(10);
        }

        return view('attendance.regularization.table', compact('Regularizations'));
    }

    public function edit(int $id)
    {
        $Regularization = Regularization::findOrFail($id);
        return response()->json($Regularization);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'clockin' => 'nullable|date_format:H:i',
            'clockout' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string',
        ]);
        $validated['status'] = 'pending';

        $Regularization = Regularization::findOrFail($id);

        $Regularization->update($validated);

        return response()->json(['msg' => translate('Regularization updated successfully')]);
    }

    public function delete(int $id)
    {
        $Regularization = Regularization::findOrFail($id);
        $Regularization->delete();

        return response()->json([
            'msg' => translate('Regularization deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Regularization = isset($id) ? Regularization::with('employee')->findOrFail($id) : null;
        $Employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('attendance.regularization.form', compact(['Regularization', 'Employees']));
    }

    public function search_form(Request $request)
    {
        return view('attendance.regularization.search');
    }

    public function search_results(Request $request)
    {
        $query = Regularization::with('employee');
        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $Regularizations = $query->paginate(10);
        return view('attendance.regularization.table', compact('Regularizations'))->render();
    }
}
