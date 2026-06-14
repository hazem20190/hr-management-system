<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payroll\PayrollRunRequest;
use App\Models\Payroll\PayrollRun;
use Illuminate\Http\Request;

class PayrollRunController extends Controller
{
    public function list(Request $request)
    {

        $query = PayrollRun::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $payrollRun = $query->get();
        } else {
            $payrollRun = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('payroll.payroll_run.table', compact('payrollRun'))->render();
        }

        return view('payroll.payroll_run.list', compact('payrollRun'));
    }


    public function store(PayrollRunRequest $request)
    {
        $validated = $request->validated();

        PayrollRun::create($validated);

        return response()->json(['msg' => translate('Payroll Run created successfully')]);
    }


    public function table(Request $request)
    {
        $query = PayrollRun::query();

        if ($request->show_all) {
            $payrollRun = $query->get();
        } else {
            $payrollRun = $query->paginate(10);
        }

        return view('payroll.payroll_run.table', compact('payrollRun'));
    }


    public function edit(int $id)
    {
        $payrollRun = PayrollRun::findOrFail($id);
        return response()->json($payrollRun);
    }


    public function update(PayrollRunRequest $request, int $id)
    {
        $validated = $request->validated();

        $payrollRun = PayrollRun::findOrFail($id);

        $payrollRun->update($validated);

        return response()->json(['msg' => translate('Payroll Run updated successfully')]);
    }


    public function delete(int $id)
    {
        $payrollRun = PayrollRun::findOrFail($id);
        $payrollRun->delete();

        return response()->json([
            'msg' => translate('Payroll Run deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $payrollRun = $id ? PayrollRun::findOrFail($id) : null;

        return view('payroll.payroll_run.form', compact('payrollRun'));
    }


    public function search_form(Request $request)
    {
        return view('payroll.payroll_run.search');
    }


    public function search_results(Request $request)
    {
        $query = PayrollRun::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $payrollRun = $query->paginate(10);
        return view('payroll.payroll_run.table', compact('payrollRun'))->render();
    }
}