<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Models\employee\Designation;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function list(Request $request)
    {
        $query = Promotion::with(['employee', 'oldDesignation', 'newDesignation'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $promotion = $query->get();
        } else {
            $promotion = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.promotion.table', compact('promotion'))->render();
        }

        return view('EmployeeLifecycle.promotion.list', compact('promotion'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'old_designation_id' => 'required|integer|exists:designations,id',
            'new_designation_id' => 'required|integer|exists:designations,id|different:old_designation_id',
            'promotion_date' => 'required|date',
            'effective_date' => 'required|date|after_or_equal:promotion_date',
            'reason' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'status' => 'required|string|in:pending,approved,rejected'
        ]);

        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        Promotion::create($validated);
        return response()->json(['msg' => translate('promotion created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Promotion::with(['employee', 'oldDesignation', 'newDesignation']);

        if ($request->show_all) {
            $promotion = $query->get();
        } else {
            $promotion = $query->paginate(10);
        }

        return view('EmployeeLifecycle.promotion.table', compact('promotion'));
    }

    public function edit(int $id)
    {
        $promotion = Promotion::findOrFail($id);
        return response()->json($promotion);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'old_designation_id' => 'required|integer|exists:designations,id',
            'new_designation_id' => 'required|integer|exists:designations,id|different:old_designation_id',
            'promotion_date' => 'required|date',
            'effective_date' => 'required|date|after_or_equal:promotion_date',
            'reason' => 'nullable|string|max:1000',
            'document_path' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,docx|max:2048',
            'status' => 'required|string|in:pending,approved,rejected'
        ]);

        $promotion = Promotion::findOrFail($id);

        if ($request->hasFile('document_path')) {
            if ($promotion->document_path) {
                Storage::disk('public')->delete($promotion->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $promotion->update($validated);

        return response()->json(['msg' => translate('promotion updated successfully')]);
    }

    public function delete(int $id)
    {
        $promotion = Promotion::findOrFail($id);
        if ($promotion->document_path) {
            Storage::disk('public')->delete($promotion->document_path);
        }

        $promotion->delete();

        return response()->json([
            'msg' => translate('promotion deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $promotion = $id ? Promotion::with(['employee', 'oldDesignation', 'newDesignation'])->findOrFail($id) : null;
        $designations = Designation::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        $employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('EmployeeLifecycle.promotion.form', compact(['promotion', 'designations', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.promotion.search');
    }

    public function search_results(Request $request)
    {
        $query = Promotion::with(['employee', 'oldDesignation', 'newDesignation']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('oldDesignation', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('newDesignation', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('employee', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $promotion = $query->paginate(10);
        return view('EmployeeLifecycle.promotion.table', compact('promotion'))->render();
    }
}