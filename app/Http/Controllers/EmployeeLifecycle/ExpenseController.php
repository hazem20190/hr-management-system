<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\ExpenseRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Expense;
use App\Models\EmployeeLifecycle\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function list(Request $request, int $trip_id)
    {
        $trip = Trip::with(['employee', 'expenses'])->findOrFail($trip_id);
        $expense = Expense::with(['employee', 'trip'])->where('trip_id', $trip_id)->get();
        $reimbursable = Expense::where('trip_id', $trip_id)->where('reimbursable', true)->sum('amount');

        if ($request->ajax()) {
            return view('EmployeeLifecycle.expense.table', compact('trip', 'expense', 'reimbursable'))->render();
        }

        return view('EmployeeLifecycle.expense.list', compact('trip', 'expense', 'reimbursable'));
    }

    public function store(ExpenseRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {

            if ($request->hasFile('receipt_path')) {
                $validated['receipt_path'] = $request->file('receipt_path')->store('EmployeeLifecycle/Receipts', 'public');
            } else {
                unset($validated['receipt_path']);
            }

            Expense::create($validated);
        });

        return response()->json(['msg' => translate('Expense Created Successfully')]);
    }

    public function table(Request $request, int $trip_id)
    {
        $expense = Expense::with(['employee', 'trip'])->where('trip_id', $trip_id);

        return view('EmployeeLifecycle.expense.table', compact('expense'));
    }

    public function edit(int $id)
    {
        $expense = Expense::findOrFail($id);
        return response()->json($expense);
    }

    public function update(ExpenseRequest $request, int $id)
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $expense, $request) {

            if ($request->hasFile('receipt_path')) {
                if ($expense->receipt_path) {
                    Storage::disk('public')->delete($expense->receipt_path);
                    $validated['receipt_path'] = $request->file('receipt_path')->store('EmployeeLifecycle/Receipts', 'public');
                }
            } else {
                unset($validated['receipt_path']);
            }

            $expense->update($validated);
        });

        return response()->json(['msg' => translate('Expense updated successfully')]);
    }

    public function delete(int $id)
    {
        $expense = Expense::findOrFail($id);

        if ($expense->trip->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed expenses cannot be deleted')
            ], 422);
        }

        if ($expense->document_path) {
            Storage::disk('public')->delete($expense->document_path);
        }
        $expense->delete();

        return response()->json([
            'msg' => translate('expense deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;

        $trip_id = $request->trip_id;
        $employee_id = $request->employee_id;

        $expense = $id ? Expense::with(['employee', 'trip'])->findOrFail($id) : null;

        $employees = Employee::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        return view('EmployeeLifecycle.expense.form', compact(['expense', 'employees', 'trip_id', 'employee_id']));
    }



    // public function search_form(Request $request)
    // {
    //     return view('EmployeeLifecycle.expense.search');
    // }

    // public function search_results(Request $request)
    // {
    //     $query = Expense::with(['employee', 'trip']);
    //     if ($request->name) {
    //         $query->where(function ($q) use ($request) {
    //             $q->whereHas('employee', function ($q1) use ($request) {
    //                 $q1->where('name', 'like', '%' . $request->name . '%');
    //             });
    //         });
    //     }
    //     $expense = $query->paginate(10);
    //     return view('EmployeeLifecycle.expense.table', compact('expense'))->render();
    // }
}