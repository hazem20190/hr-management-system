<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Payroll\PayrollDetail;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function list(Request $request)
    {

        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;

        $payslip = PayrollService::getEmployeesPayrollData($year, $month); // pagination is handled in PayrollService::getEmployeesPayrollData(), not here.

        if ($request->ajax()) {
            return view('payroll.payslip.table', compact('payslip', 'month', 'year'))->render();
        }

        return view('payroll.payslip.list', compact('payslip', 'month', 'year'));
    }


    public function table(Request $request)
    {
        $year = $request->year ?? now()->year;
        $month = $request->momth ?? now()->month;
        $query = PayrollDetail::whereYear('start_period', $year)->whereMonth('start_period', $month)->query();

        if ($request->show_all) {
            $payslip = $query->get();
        } else {
            $payslip = $query->paginate(10);
        }

        return view('payroll.payslip.table', compact('payslip', 'month', 'year'));
    }



    public function search_form(Request $request)
    {
        return view('payroll.payslip.search');
    }


    public function search_results(Request $request)
    {
        $query = PayrollDetail::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $payslip = $query->paginate(10);
        return view('payroll.payslip.table', compact('payslip'))->render();
    }


    public function update_status(Request $request, int $id)
    {
        $payrollDetail = PayrollDetail::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:generated,approved,paid',
        ]);

        $payrollDetail->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 200,
            'msg' => translate('Update Status successfully'),
        ]);
    }
}