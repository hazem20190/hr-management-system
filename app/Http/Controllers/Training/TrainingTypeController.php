<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\Training\TrainingType;
use Illuminate\Http\Request;

class TrainingTypeController extends Controller
{
    public function list(Request $request)
    {

        $query = TrainingType::with('branch', 'departments')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $trainingTypes = $query->get();
        } else {
            $trainingTypes = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('training.training_type.table', compact('trainingTypes'))->render();
        }

        return view('training.training_type.list', compact('trainingTypes'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'branch_id' => 'required|integer|exists:branches,id'
        ]);

        TrainingType::create($validated);

        return response()->json(['msg' => translate('Training Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = TrainingType::with('branch', 'departments');

        if ($request->show_all) {
            $trainingTypes = $query->get();
        } else {
            $trainingTypes = $query->paginate(10);
        }

        return view('training.training_type.table', compact('trainingTypes'));
    }


    public function edit(int $id)
    {
        $trainingType = TrainingType::findOrFail($id);
        return response()->json($trainingType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'branch_id' => 'required|integer|exists:branches,id'
        ]);
        $trainingType = TrainingType::findOrFail($id);

        if ($validated['branch_id'] !== $trainingType->branch_id) {
            $trainingType->departments()->detach();
        }

        $trainingType->update($validated);

        return response()->json(['msg' => translate('Training Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $trainingType = TrainingType::findOrFail($id);
        $trainingType->departments()->detach();
        $trainingType->delete();

        return response()->json([
            'msg' => translate('Training Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $trainingType = $id ? TrainingType::with('branch')->findOrFail($id) : null;
        $branches = Branch::select(['id', 'name'])->where('status', 'active')->get();

        return view('training.training_type.form', compact('trainingType', 'branches'));
    }


    public function search_form(Request $request)
    {
        return view('training.training_type.search');
    }


    public function search_results(Request $request)
    {
        $query = TrainingType::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $trainingTypes = $query->paginate(10);
        return view('training.training_type.table', compact('trainingTypes'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $trainingType = TrainingType::findOrFail($id);

        $validated = $request->validate([
            'departments' => 'nullable|array',
            'departments.*' => 'integer|exists:departments,id'
        ]);

        $trainingType->departments()->sync($validated['departments'] ?? []);

        return response()->json([
            'status' => 200,
            'msg' => translate('Assign Departments successfully'),
        ]);
    }

    public function departments_by_branch(Request $request)
    {
        $departments = Department::select(['id', 'name'])
            ->where('branch_id', $request->branch_id)
            ->get();

        return response()->json($departments);
    }
}