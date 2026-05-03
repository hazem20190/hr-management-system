<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Models\attendance\Biometric;
use App\Models\employee\Employee;
use Illuminate\Http\Request;

class BiometricController extends Controller
{
    public function list(Request $request)
    {
        $query = Biometric::with('employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $Biometrics = $query->get();
        } else {
            $Biometrics = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('attendance.biometric.table', compact('Biometrics'))->render();
        }

        return view('attendance.biometric.list', compact('Biometrics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'clockin' => 'nullable|date_format:H:i',
            'clockout' => 'nullable|date_format:H:i',
            'total_entries' => 'nullable|numeric',
        ]);

        Biometric::create($validated);
        return response()->json(['msg' => translate('Biometric created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Biometric::with('employee');

        if ($request->show_all) {
            $Biometrics = $query->get();
        } else {
            $Biometrics = $query->paginate(10);
        }

        return view('attendance.biometric.table', compact('Biometrics'));
    }

    public function edit(int $id)
    {
        $Biometric = Biometric::findOrFail($id);
        return response()->json($Biometric);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'date' => 'required|date',
            'clockin' => 'nullable|date_format:H:i',
            'clockout' => 'nullable|date_format:H:i',
            'total_entries' => 'nullable|numeric',
        ]);

        $Biometric = Biometric::findOrFail($id);

        $Biometric->update($validated);

        return response()->json(['msg' => translate('Biometric updated successfully')]);
    }

    public function delete(int $id)
    {
        $Biometric = Biometric::findOrFail($id);
        $Biometric->delete();

        return response()->json([
            'msg' => translate('Biometric deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $Biometric = isset($id) ? Biometric::with('employee')->findOrFail($id) : null;
        $Employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('attendance.biometric.form', compact(['Biometric', 'Employees']));
    }

    public function search_form(Request $request)
    {
        return view('attendance.biometric.search');
    }

    public function search_results(Request $request)
    {
        $query = Biometric::with('employee');
        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $Biometrics = $query->paginate(10);
        return view('attendance.biometric.table', compact('Biometrics'))->render();
    }
}
