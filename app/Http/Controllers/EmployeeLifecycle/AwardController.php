<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Award;
use App\Models\organization_structure\AwardType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AwardController extends Controller
{
    public function list(Request $request)
    {
        $query = Award::with(['awardType', 'employee'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $award = $query->get();
        } else {
            $award = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.award.table', compact('award'))->render();
        }

        return view('EmployeeLifecycle.award.list', compact('award'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'award_type_id' => 'required|integer|exists:award_types,id',
            'award_date' => 'required|date',
            'gift' => 'nullable|string',
            'description' => 'nullable|string|max:1000',
            'certificate_path' => 'nullable|file|max:2048',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('certificate_path')) {
            $validated['certificate_path'] = $request->file('certificate_path')->store('EmployeeLifecycle/Certificates', 'public');
        }
        if ($request->hasFile('photo_path')) {
            $validated['photo_path'] = $request->file('photo_path')->store('EmployeeLifecycle/Photos', 'public');
        }
        Award::create($validated);
        return response()->json(['msg' => translate('Award created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Award::with(['awardType', 'employee']);

        if ($request->show_all) {
            $award = $query->get();
        } else {
            $award = $query->paginate(10);
        }

        return view('EmployeeLifecycle.award.table', compact('award'));
    }

    public function edit(int $id)
    {
        $award = Award::findOrFail($id);
        return response()->json($award);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'award_type_id' => 'required|integer|exists:award_types,id',
            'award_date' => 'required|date',
            'gift' => 'nullable|string',
            'description' => 'nullable|string|max:1000',
            'certificate_path' => 'nullable|file|max:2048',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $award = Award::findOrFail($id);

        if ($request->hasFile('certificate_path')) {
            if ($award->document_path) {
                Storage::disk('public')->delete($award->certificate_path);
            }
            $validated['certificate_path'] = $request->file('certificate_path')->store('EmployeeLifecycle/Certificates', 'public');
        }
        if ($request->hasFile('photo_path')) {
            Storage::disk('public')->delete($award->photo_path);
            $validated['photo_path'] = $request->file('photo_path')->store('EmployeeLifecycle/Photos', 'public');
        }

        $award->update($validated);

        return response()->json(['msg' => translate('Award updated successfully')]);
    }

    public function delete(int $id)
    {
        $award = Award::findOrFail($id);
        if ($award->document_path) {
            Storage::disk('public')->delete([$award->certificate_path, $award->photo_path]);
        }
        $award->delete();
        return response()->json([
            'msg' => translate('Award deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $award = $id ? Award::with(['awardType', 'employee'])->findOrFail($id) : null;
        $awardTypes = AwardType::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        $employees = Employee::select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();
        return view('EmployeeLifecycle.award.form', compact(['award', 'awardTypes', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.award.search');
    }

    public function search_results(Request $request)
    {
        $query = Award::with(['awardType', 'employee']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('awardType', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('employee', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $award = $query->paginate(10);
        return view('EmployeeLifecycle.award.table', compact('award'))->render();
    }
}