<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payroll\EmployeeSalaryRequest;
use App\Models\employee\Employee;
use App\Models\Payroll\EmployeeSalary;
use App\Models\Payroll\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryController extends Controller
{
    public function list(Request $request)
    {

        $query = EmployeeSalary::with('salaryComponents', 'employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $employeeSalary = $query->get();
        } else {
            $employeeSalary = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('payroll.employee_salary.table', compact('employeeSalary'))->render();
        }

        return view('payroll.employee_salary.list', compact('employeeSalary'));
    }


    public function store(EmployeeSalaryRequest $request)
    {
        $validated = $request->validated();
        unset($validated['component_ids']);

        DB::transaction(function () use ($request, $validated) {
            $employeeSalary = EmployeeSalary::create($validated);
            $employeeSalary->salaryComponents()->sync($request->component_ids);
            Employee::where('id', $employeeSalary->employee_id)->update(['salary' => $employeeSalary->basic_salary]);
        });

        return response()->json(['msg' => translate('Employee Salary created successfully')]);
    }


    public function table(Request $request)
    {
        $query = EmployeeSalary::with('salaryComponents', 'employee');

        if ($request->show_all) {
            $employeeSalary = $query->get();
        } else {
            $employeeSalary = $query->paginate(10);
        }

        return view('payroll.employee_salary.table', compact('employeeSalary'));
    }


    public function edit(int $id)
    {
        $employeeSalary = EmployeeSalary::findOrFail($id);
        return response()->json($employeeSalary);
    }


    public function update(EmployeeSalaryRequest $request, int $id)
    {
        $validated = $request->validated();
        unset($validated['component_ids']);
        $employeeSalary = EmployeeSalary::findOrFail($id);

        DB::transaction(function () use ($validated, $employeeSalary, $request) {
            $employeeSalary->update($validated);
            $employeeSalary->salaryComponents()->sync($request->component_ids);
            Employee::where('id', $employeeSalary->employee_id)->update(['salary' => $employeeSalary->basic_salary]);
        });

        return response()->json(['msg' => translate('Employee Salary updated successfully')]);
    }


    public function delete(int $id)
    {
        $employeeSalary = EmployeeSalary::findOrFail($id);

        $employeeSalary->delete();

        return response()->json([
            'msg' => translate('Employee Salary deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $employeeSalary = $id ? EmployeeSalary::with('salaryComponents', 'employee')->findOrFail($id) : null;
        $salaryComponents = SalaryComponent::select(['id', 'name'])->get();
        $employees = Employee::select(['id', 'name', 'code'])->get();

        return view('payroll.employee_salary.form', compact('employeeSalary', 'salaryComponents', 'employees'));
    }


    public function search_form(Request $request)
    {
        return view('payroll.employee_salary.search');
    }


    public function search_results(Request $request)
    {
        $query = EmployeeSalary::with('employee');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('employees', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $employeeSalary = $query->paginate(10);
        return view('payroll.employee_salary.table', compact('employeeSalary'))->render();
    }
}