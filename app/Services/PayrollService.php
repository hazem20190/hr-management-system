<?php

namespace App\Services;

use App\Models\attendance\Policy;
use App\Models\employee\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class PayrollService
{
    public static function calculate(object $employee, int $year, int $month, int $workingDays)
    {
        $employeeSalary = $employee?->employeeSalary;
        $basicSalary = $employeeSalary?->basic_salary ?? 0;
        $earnings = $employeeSalary?->salaryComponents?->where('type', 'earning') ?? collect();
        $deductions = $employeeSalary?->salaryComponents?->where('type', 'deduction') ?? collect();

        $totalEarninig = 0;
        foreach ($earnings as $earning) {
            if ($earning->fixed_amount) {
                $totalEarninig += $earning->fixed_amount;
            } elseif ($earning->percentage_of_basic) {
                $totalEarninig += ($basicSalary * $earning->percentage_of_basic) / 100;
            }
        }

        $totalDeduction = 0;
        foreach ($deductions as $deduction) {
            if ($deduction->fixed_amount) {
                $totalDeduction += $deduction->fixed_amount;
            } elseif ($deduction->percentage_of_basic) {
                $totalDeduction += ($basicSalary * $deduction->percentage_of_basic) / 100;
            }
        }

        $shiftOut = Carbon::parse($employee->shift?->to);

        $overtimePolicy = Cache::remember('active_policy', 3600, fn() => Policy::where('status', 'active')->first());

        $attendanceRcords = $employee->attendanceRecords;

        $overtimeHours = 0;
        foreach ($attendanceRcords as $attendanc) {
            $diff = $shiftOut->diffInHours(Carbon::parse($attendanc->clockout));
            if ($overtimePolicy->overtime_grace <= $diff) {
                $overtimeHours += $diff;
            }
        }

        $startMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth()->startOfDay();
        $endMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth()->startOfDay();

        $leaves = $employee->applications;

        $paidLeaves = 0;
        $unPaidLeaves = 0;

        foreach ($leaves as $leave) {
            $startLeave = Carbon::parse($leave->start_date)->max($startMonth);
            $endLeave = Carbon::parse($leave->end_date)->min($endMonth);

            if ($leave->leaveType->paid_leave) {
                $paidLeaves += $startLeave->diffInDays($endLeave) + 1;
            } else {
                $unPaidLeaves += $startLeave->diffInDays($endLeave) + 1;
            }
        }

        $presentDays = $attendanceRcords->count();
        $lopDays = $workingDays - $presentDays - $paidLeaves - $unPaidLeaves;
        $lopAmount = ($basicSalary / $workingDays) * $lopDays;
        $unPaidAmount = ($basicSalary / $workingDays) * $unPaidLeaves;
        $overtime = $overtimePolicy->overtime_rate * $overtimeHours;
        $grossPay = $basicSalary + $totalEarninig + $overtime;
        $netPay = $grossPay - $totalDeduction - $unPaidAmount - $lopAmount;

        return [
            'basic_salary'      => $basicSalary,
            'earnings'          => $earnings, //COLLECTION
            'deductions'        => $deductions, //COLLECTION
            'total_earninig'    => round($totalEarninig, 2),
            'total_deduction'   => round($totalDeduction, 2),
            'overtime'          => round($overtime, 2),
            'overtimeHours'     => round($overtimeHours, 2),
            'gross_pay'         => round($grossPay, 2),
            'net_pay'           => round($netPay, 2),

            'working_days'      => round($workingDays, 2),
            'present_days'      => round($presentDays, 2),
            'paid_leaves'       => round($paidLeaves, 2),
            'unpaid_leaves'     => round($unPaidLeaves, 2),
            'unpaid_amount'     => round($unPaidAmount, 2),
            'lop_days'          => round($lopDays, 2),
            'lop_amount'        => round($lopAmount, 2),

        ];
    }


    public static function getEmployeesPayrollData(int $year, int $month)
    {
        $employees = Employee::with([
            'employeeSalary.salaryComponents',
            'payrollDetails' => fn($q) => $q->with('payrollRun')->whereYear('start_period', $year)->whereMonth('start_period', $month)
        ])
            ->select('id', 'name', 'code', 'profile_image', 'status')->where('status', 'active')
            ->get();
        // ->paginate(10);

        return $employees->map(function ($employee) {

            $employeeSalary = $employee->employeeSalary;
            $basicSalary = $employeeSalary?->basic_salary ?? 0;
            $earnings = $employeeSalary?->salaryComponents?->where('type', 'earning') ?? collect();
            $deductions = $employeeSalary?->salaryComponents?->where('type', 'deduction') ?? collect();
            $payrollDetails = $employee->payrollDetails ?? collect();
            $payDate = optional($employee->payrollDetails?->first())->payrollRun?->pay_date;

            $totalEarninig = [];
            foreach ($earnings as $earning) {
                if ($earning->fixed_amount) {
                    $totalEarninig[$earning->name] = $earning->fixed_amount;
                } elseif ($earning->percentage_of_basic) {
                    $totalEarninig[$earning->name] = ($basicSalary * $earning->percentage_of_basic) / 100;
                }
            }

            $totalDeduction = [];
            foreach ($deductions as $deduction) {
                if ($deduction->fixed_amount) {
                    $totalDeduction[$deduction->name] = $deduction->fixed_amount;
                } elseif ($deduction->percentage_of_basic) {
                    $totalDeduction[$deduction->name] = ($basicSalary * $deduction->percentage_of_basic) / 100;
                }
            }

            return (object) [
                'payroll_details'   => $payrollDetails->first(),
                'employee_code'     => $employee->code,
                'employee_name'     => $employee->name,
                'employee_id'       => $employee->id,
                'photo'             => $employee->profile_image ?? asset('images/avatar-1.jpg'),
                'pay_date'          => $payDate,
                'totalEarning'      => $totalEarninig,
                'totalDeduction'    => $totalDeduction,
            ];
        });
    }
}
