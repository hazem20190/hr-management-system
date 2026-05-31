<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\TrainingProgramRequest;
use App\Models\Training\TrainingProgram;
use App\Models\Training\TrainingType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrainingProgramController extends Controller
{
    public function list(Request $request)
    {

        $query = TrainingProgram::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $trainingProgram = $query->get();
        } else {
            $trainingProgram = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('training.training_program.table', compact('trainingProgram'))->render();
        }

        return view('training.training_program.list', compact('trainingProgram'));
    }


    public function store(TrainingProgramRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('material_path')) {
            $validated['material_path'] = $request->file('material_path')->store('training/Documents', 'public');
        }


        TrainingProgram::create($validated);

        return response()->json(['msg' => translate('Training Program created successfully')]);
    }


    public function table(Request $request)
    {
        $query = TrainingProgram::query();

        if ($request->show_all) {
            $trainingProgram = $query->get();
        } else {
            $trainingProgram = $query->paginate(10);
        }

        return view('training.training_program.table', compact('trainingProgram'));
    }


    public function edit(int $id)
    {
        $trainingProgram = TrainingProgram::findOrFail($id);
        return response()->json($trainingProgram);
    }


    public function update(TrainingProgramRequest $request, int $id)
    {
        $validated = $request->validated();

        $trainingProgram = TrainingProgram::findOrFail($id);
        if ($request->hasFile('material_path')) {
            if ($trainingProgram->material_path) {
                Storage::disk('public')->delete($trainingProgram->material_path);
            }
            $validated['material_path'] = $request->file('material_path')->store('training/Documents', 'public');
        }

        $trainingProgram->update($validated);

        return response()->json(['msg' => translate('Training Program updated successfully')]);
    }


    public function delete(int $id)
    {
        $trainingProgram = TrainingProgram::findOrFail($id);
        if ($trainingProgram->material_path) {
            Storage::disk('public')->delete($trainingProgram->material_path);
        }
        $trainingProgram->delete();

        return response()->json([
            'msg' => translate('Training Program deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $trainingProgram = $id ? TrainingProgram::findOrFail($id) : null;
        $trainingTypes = TrainingType::select(['id', 'name'])->get();

        return view('training.training_program.form', compact('trainingProgram', 'trainingTypes'));
    }


    public function search_form(Request $request)
    {
        return view('training.training_program.search');
    }


    public function search_results(Request $request)
    {
        $query = TrainingProgram::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $trainingProgram = $query->paginate(10);
        return view('training.training_program.table', compact('trainingProgram'))->render();
    }
}