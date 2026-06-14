<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payroll\SalaryComponentRequest;
use App\Models\Payroll\SalaryComponent;
use Illuminate\Http\Request;

class SalaryComponentController extends Controller
{
    public function list(Request $request)
    {

        $query = SalaryComponent::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $salaryComponent = $query->get();
        } else {
            $salaryComponent = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('payroll.salary_component.table', compact('salaryComponent'))->render();
        }

        return view('payroll.salary_component.list', compact('salaryComponent'));
    }


    public function store(SalaryComponentRequest $request)
    {
        $validated = $request->validated();

        $validated['calculation_type'] == 'fixed' ? $validated['percentage_of_basic'] = null : $validated['fixed_amount'] = null;

        SalaryComponent::create($validated);

        return response()->json(['msg' => translate('Salary Component created successfully')]);
    }


    public function table(Request $request)
    {
        $query = SalaryComponent::query();

        if ($request->show_all) {
            $salaryComponent = $query->get();
        } else {
            $salaryComponent = $query->paginate(10);
        }

        return view('payroll.salary_component.table', compact('salaryComponent'));
    }


    public function edit(int $id)
    {
        $salaryComponent = SalaryComponent::findOrFail($id);
        return response()->json($salaryComponent);
    }


    public function update(SalaryComponentRequest $request, int $id)
    {
        $validated = $request->validated();

        $validated['calculation_type'] == 'fixed' ? $validated['percentage_of_basic'] = null : $validated['fixed_amount'] = null;

        $salaryComponent = SalaryComponent::findOrFail($id);

        $salaryComponent->update($validated);

        return response()->json(['msg' => translate('Salary Component updated successfully')]);
    }


    public function delete(int $id)
    {
        $salaryComponent = SalaryComponent::findOrFail($id);
        $salaryComponent->delete();

        return response()->json([
            'msg' => translate('Salary Component deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $salaryComponent = $id ? SalaryComponent::findOrFail($id) : null;

        return view('payroll.salary_component.form', compact('salaryComponent'));
    }


    public function search_form(Request $request)
    {
        return view('payroll.salary_component.search');
    }


    public function search_results(Request $request)
    {
        $query = SalaryComponent::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $salaryComponent = $query->paginate(10);
        return view('payroll.salary_component.table', compact('salaryComponent'))->render();
    }
}