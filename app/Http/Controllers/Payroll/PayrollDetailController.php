<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\employee\Employee;
use App\Models\Payroll\PayrollDetail;
use App\Models\Payroll\PayrollRun;
use App\Services\PayrollService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollDetailController extends Controller
{
    public function list(Request $request, ?int $id = null)
    {
        $query = PayrollRun::query();
        if ($id) {
            $payrollRun = $query->findOrFail($id);
        } elseif ($request->id) {
            $payrollRun = $query->findOrFail($request->id);
        } else {
            $payrollRun = $query->latest()->first();
        }

        $payrollRuns = $query->get();

        $year = Carbon::parse($payrollRun->start_date)->year;
        $month = Carbon::parse($payrollRun->start_date)->month;

        $startMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth()->startOfDay();
        $endMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth()->startOfDay();
        $workingDays = $startMonth->diffInWeekdays($endMonth) + 1;

        $employees = Employee::with([
            'shift',
            'employeeSalary' => fn($q) => $q->with('salaryComponents')->where('status', 'active'),
            'attendanceRecords' => fn($q) => $q->whereNotNull('clockout')->whereYear('date', $year)
                ->whereMonth('date', $month)->select('employee_id', 'date', 'clockout'),
            'applications' => fn($q) => $q->with('leaveType')->where('status', 'approved')
                ->where(function ($query) use ($startMonth, $endMonth) {
                    $query->whereBetween('start_date', [$startMonth, $endMonth])
                        ->orWhereBetween('end_date', [$startMonth, $endMonth]);
                })
        ])->where('status', 'active')->select('id', 'code', 'name', 'shift_id')->get();

        $employees->each(function ($employee) use ($year, $month, $workingDays) {
            $employee->payroll = PayrollService::calculate($employee, $year, $month, $workingDays);
        });

        $netPay = $employees->sum(fn($employee) => $employee->payroll['net_pay']);
        $totalDeduction = $employees->sum(fn($employee) => $employee->payroll['total_deduction']);
        $grossPay = $employees->sum(fn($employee) => $employee->payroll['gross_pay']);
        $totalEmployee = $employees->count();

        $data = get_defined_vars();
        if ($request->ajax()) {
            return view('payroll.payroll_detail.list', $data)->render();
        }
        return view('payroll.payroll_detail.list', $data);
    }


    public function store(Request $request)
    {
        $request->validate(['payroll_run_id' => 'required|exists:payroll_runs,id']);
        $payrollRun = PayrollRun::findOrFail($request->payroll_run_id);
        if ($payrollRun->status == 'completed') {
            return response()->json(['msg' => translate('Payroll run is already completed')]);
        }

        $year = Carbon::parse($payrollRun->start_date)->year;
        $month = Carbon::parse($payrollRun->start_date)->month;

        $startMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth()->startOfDay();
        $endMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth()->startOfDay();
        $workingDays = $startMonth->diffInWeekdays($endMonth) + 1;

        $employees = Employee::with([
            'shift',
            'employeeSalary' => fn($q) => $q->with('salaryComponents')->where('status', 'active'),
            'attendanceRecords' => fn($q) => $q->whereNotNull('clockout')->whereYear('date', $year)
                ->whereMonth('date', $month)->select('employee_id', 'date', 'clockout'),
            'applications' => fn($q) => $q->with('leaveType')->where('status', 'approved')
                ->where(function ($query) use ($startMonth, $endMonth) {
                    $query->whereBetween('start_date', [$startMonth, $endMonth])
                        ->orWhereBetween('end_date', [$startMonth, $endMonth]);
                })
        ])->where('status', 'active')->select('id', 'code', 'name', 'shift_id')->get();

        $employees->each(function ($employee) use ($year, $month, $workingDays) {
            $employee->payroll = PayrollService::calculate($employee, $year, $month, $workingDays);
        });

        DB::transaction(function () use ($employees, $payrollRun) {
            foreach ($employees as $employee) {
                PayrollDetail::updateOrCreate(
                    [
                        'payroll_run_id'        => $payrollRun->id,
                        'employee_id'           => $employee->id,
                    ],
                    [
                        'start_period'          => $payrollRun->start_date,
                        'end_period'            => $payrollRun->end_date,
                        'basic_salary'          => $employee->payroll['basic_salary'],
                        'component_earnings'    => $employee->payroll['total_earninig'],
                        'component_deductions'  => $employee->payroll['total_deduction'],
                        'overtime_amount'       => $employee->payroll['overtime'],
                        'overtime_hours'        => $employee->payroll['overtimeHours'],
                        'working_days'          => $employee->payroll['working_days'],
                        'present_days'          => $employee->payroll['present_days'],
                        'paid_leave'            => $employee->payroll['paid_leaves'],
                        'unpaid_leave'          => $employee->payroll['unpaid_leaves'],
                        'unpaid_deduction'      => $employee->payroll['unpaid_amount'],
                        'lop_days'              => $employee->payroll['lop_days'],
                        'lop_deduction'         => $employee->payroll['lop_amount'],
                        'gross_pay'             => $employee->payroll['gross_pay'],
                        'net_pay'               => $employee->payroll['net_pay'],
                    ]
                );
            }

            $payrollRun->update(['status' => 'completed']);
        });

        return response()->json(['msg' => translate('Payroll Run Generated successfully')]);
    }
}