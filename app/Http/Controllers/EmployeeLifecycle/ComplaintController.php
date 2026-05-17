<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\ComplaintRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Complaint;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function list(Request $request)
    {
        $query = Complaint::with(['employee', 'againstable', 'user'])->orderBy('created_at', 'desc');
        $users = User::select(['id', 'name'])
            ->whereHas('role', fn($q) => $q->where('name', 'manager'))
            ->orderBy('name', 'asc')
            ->get();

        if ($request->show_all) {
            $complaint = $query->get();
        } else {
            $complaint = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.complaint.table', compact('complaint', 'users'))->render();
        }

        return view('EmployeeLifecycle.complaint.list', compact('complaint', 'users'));
    }

    public function store(ComplaintRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        [$id, $type] = explode(',', $validated['againstable']);
        unset($validated['againstable']);
        $validated['againstable_id'] = $id;
        $validated['againstable_type'] = $type;

        Complaint::create($validated);
        return response()->json(['msg' => translate('complaint created successfully')]);
    }

    public function table(Request $request)
    {
        $query = Complaint::with(['employee', 'user', 'againstable']);

        if ($request->show_all) {
            $complaint = $query->get();
        } else {
            $complaint = $query->paginate(10);
        }

        return view('EmployeeLifecycle.complaint.table', compact('complaint'));
    }

    public function edit(int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint['againstable'] = $complaint->againstable_id . ',' . $complaint->againstable_type;
        return response()->json($complaint);
    }

    public function update(ComplaintRequest $request, int $id)
    {
        $validated = $request->validated();

        $complaint = Complaint::findOrFail($id);

        if ($request->hasFile('document_path')) {
            if ($complaint->document_path) {
                Storage::disk('public')->delete($complaint->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
        }

        $complaint->update($validated);

        return response()->json(['msg' => translate('complaint updated successfully')]);
    }

    public function delete(int $id)
    {
        $complaint = Complaint::findOrFail($id);
        if ($complaint->document_path) {
            Storage::disk('public')->delete($complaint->document_path);
        }

        $complaint->delete();

        return response()->json([
            'msg' => translate('complaint deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $complaint = $id ? Complaint::with(['employee', 'user', 'againstable'])->findOrFail($id) : null;
        $users = User::select(['id', 'name'])
            ->whereHas('role', fn($q) => $q->where('name', 'manager'))
            ->orderBy('name', 'asc')
            ->get();
        $employees = Employee::select(['id', 'name'])->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();
        return view('EmployeeLifecycle.complaint.form', compact(['complaint', 'users', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.complaint.search');
    }

    public function search_results(Request $request)
    {
        $query = Complaint::with(['employee', 'user', 'againstable']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('againstable', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('user', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%');
                })->orWhereHas('employee', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $complaint = $query->paginate(10);
        return view('EmployeeLifecycle.complaint.table', compact('complaint'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $validated = $request->validate(['status' => 'required|in:submitted,under_investigation,resolved,dismissed']);

        $complaint->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }

    public function assign(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);
        $validated = $request->validate([
            'assigned_to_id' => 'nullable|integer|exists:users,id',
            'resolution_deadline_date' => 'nullable|date'
        ]);

        $complaint->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }

    public function resolve(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'resolution_type'      => 'required|in:resolved,dismissed',
            'investigation_notes'  => 'nullable|string|max:1000',
            'resolution_action'    => 'nullable|string|max:1000',
            'resolution_date'      => 'nullable|date|after_or_equal:today',
            'follow_up_action'     => 'nullable|string|max:1000',
            'follow_up_date'       => 'nullable|date|after_or_equal:today',
        ]);

        $validated['status'] = $validated['resolution_type'] === 'resolved' ? 'resolved' : 'dismissed';

        $complaint->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Complaint resolved successfully'),
        ]);
    }

    public function resolve_data(int $id)
    {
        $complaint = Complaint::findOrFail($id);

        return response()->json([
            'resolution_type'     => $complaint->resolution_type,
            'resolution_date'     => $complaint->resolution_date,
            'investigation_notes' => $complaint->investigation_notes,
            'resolution_action'   => $complaint->resolution_action,
            'follow_up_action'    => $complaint->follow_up_action,
            'follow_up_date'      => $complaint->follow_up_date,
        ]);
    }

    public function follow_up_data(int $id)
    {
        $complaint = Complaint::findOrFail($id);

        return response()->json([
            'follow_up_action' => $complaint->follow_up_action,
            'follow_up_date'   => $complaint->follow_up_date,
            'feedback'         => $complaint->feedback,
        ]);
    }

    public function follow_up(Request $request, int $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'follow_up_action' => 'nullable|string|max:1000',
            'follow_up_date'   => 'nullable|date|after_or_equal:today',
            'feedback'         => 'nullable|string|max:1000',
        ]);

        $complaint->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Follow-up updated successfully'),
        ]);
    }
}