<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\attendance\RegularizationRequest;
use App\Models\attendance\AttendnceRecord;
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

    public function store(RegularizationRequest $request)
    {
        $validated = $request->validated();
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

    public function update(RegularizationRequest $request, int $id)
    {
        $validated = $request->validated();

        $Regularization = Regularization::findOrFail($id);

        $Regularization->update($validated);

        if ($Regularization->status === 'approved') {
            AttendnceRecord::updateOrCreate([
                'regularization_id' => $id,
            ], [
                'employee_id'   => $Regularization->employee_id,
                'date'          => $Regularization->date,
                'clockin'       => $Regularization->clockin,
                'clockout'      => $Regularization->clockout,
                'source'        => 'manual',
                'notes'         => 'manual edit',
            ]);
        }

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

    public function change_status(Request $request, int $id)
    {
        $regularization = Regularization::findOrFail($id);
        $validated = $request->validate(['code' => 'required|string|in:approved,reject']);

        $regularization->update(['status' => $validated['code']]);

        if ($regularization->status == 'approved') {
            AttendnceRecord::updateOrCreate([
                'regularization_id' => $id,
            ], [
                'employee_id'       => $regularization->employee_id,
                'date'              => $regularization->date,
                'clockin'           => $regularization->clockin,
                'clockout'          => $regularization->clockout,
                'source'            => 'regularization',
                'notes'             => 'From Regularization',
            ]);
        }

        AttendnceRecord::where('employee_id', $regularization->employee_id)->where('date', $regularization->date,)->whereNotNull('biometric_id')->delete();

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }
}