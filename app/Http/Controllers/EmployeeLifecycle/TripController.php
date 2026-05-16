<?php

namespace App\Http\Controllers\EmployeeLifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeLifecycle\TripRequest;
use App\Models\employee\Employee;
use App\Models\EmployeeLifecycle\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    public function list(Request $request)
    {
        $query = Trip::with('employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $trip = $query->get();
        } else {
            $trip = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('EmployeeLifecycle.trip.table', compact('trip'))->render();
        }

        return view('EmployeeLifecycle.trip.list', compact('trip'));
    }

    public function store(TripRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {

            if ($request->hasFile('document_path')) {
                $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
            } else {
                unset($validated['document_path']);
            }

            Trip::create($validated);
        });

        return response()->json(['msg' => translate('trip Created Successfully')]);
    }

    public function table(Request $request)
    {
        $query = Trip::with('employee');

        if ($request->show_all) {
            $trip = $query->get();
        } else {
            $trip = $query->paginate(10);
        }

        return view('EmployeeLifecycle.trip.table', compact('trip'));
    }

    public function edit(int $id)
    {
        $trip = Trip::findOrFail($id);
        return response()->json($trip);
    }

    public function update(TripRequest $request, int $id)
    {
        $trip = Trip::findOrFail($id);

        if ($trip->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed trips Cannot Be Edited')
            ], 422);
        }
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $trip, $request) {

            if ($request->hasFile('document_path')) {
                if ($trip->document_path) {
                    Storage::disk('public')->delete($trip->document_path);
                    $validated['document_path'] = $request->file('document_path')->store('EmployeeLifecycle/Documents', 'public');
                }
            } else {
                unset($validated['document_path']);
            }

            $trip->update($validated);
        });

        return response()->json(['msg' => translate('trip updated successfully')]);
    }

    public function delete(int $id)
    {
        $trip = Trip::with('expenses')->findOrFail($id);

        if ($trip->status === 'completed') {
            return response()->json([
                'msg' => translate('Completed trips cannot be deleted')
            ], 422);
        }

        if ($trip->document_path) {
            Storage::disk('public')->delete($trip->document_path);
        }
        if ($trip->expense->receipt_path) {
            Storage::disk('public')->delete($trip->expense->receipt_path);
        }
        $trip->delete();

        return response()->json([
            'msg' => translate('trip deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;

        $trip = $id ? Trip::with('employee')->findOrFail($id) : null;

        $employees = Employee::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        return view('EmployeeLifecycle.trip.form', compact(['trip', 'employees']));
    }

    public function search_form(Request $request)
    {
        return view('EmployeeLifecycle.trip.search');
    }

    public function search_results(Request $request)
    {
        $query = Trip::with('employee');
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('employee', function ($q1) use ($request) {
                    $q1->where('name', 'like', '%' . $request->name . '%');
                });
            });
        }
        $trip = $query->paginate(10);
        return view('EmployeeLifecycle.trip.table', compact('trip'))->render();
    }

    public function change_status(Request $request, int $id)
    {
        $trip = Trip::findOrFail($id);

        $allowed = ['ongoing', 'cancelled', 'completed'];

        if ($trip->status == 'completed' || $trip->status == 'cancelled' || !in_array($request->code, $allowed)) {
            return response()->json(['msg' => translate('Invalid status transition')], 422);
        }

        $trip->update(['status' => $request->code]);

        return response()->json([
            'msg' => translate('Status updated successfully'),
            'status' => 200,
        ]);
    }
    public function change_advance_status(Request $request, int $id)
    {
        $trip = Trip::findOrFail($id);

        $allowed = ['requested', 'approved', 'paid', 'reconciled'];

        if (!in_array($request->code, $allowed)) {
            return response()->json(['msg' => translate('Invalid advance status transition')], 422);
        }

        // $trip->update(['advance_status' => $request->code]);

        // return response()->json([
        //     'msg' => translate('Status updated successfully'),
        //     'status' => 200,
        // ]);
    }
}