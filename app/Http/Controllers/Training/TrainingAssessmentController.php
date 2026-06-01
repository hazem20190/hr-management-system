<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\TrainingAssessmentRequest;
use App\Models\Training\TrainingAssessment;
use App\Models\Training\TrainingProgram;
use Illuminate\Http\Request;

class TrainingAssessmentController extends Controller
{
    public function list(Request $request)
    {

        $query = TrainingAssessment::with('trainingProgram')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $trainingAssessment = $query->get();
        } else {
            $trainingAssessment = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('training.training_Assessment.table', compact('trainingAssessment'))->render();
        }

        return view('training.training_Assessment.list', compact('trainingAssessment'));
    }


    public function store(TrainingAssessmentRequest $request)
    {
        $validated = $request->validated();

        TrainingAssessment::create($validated);

        return response()->json(['msg' => translate('Training Assessment created successfully')]);
    }


    public function table(Request $request)
    {
        $query = TrainingAssessment::with('trainingProgram');

        if ($request->show_all) {
            $trainingAssessment = $query->get();
        } else {
            $trainingAssessment = $query->paginate(10);
        }

        return view('training.training_Assessment.table', compact('trainingAssessment'));
    }


    public function edit(int $id)
    {
        $trainingAssessment = TrainingAssessment::findOrFail($id);
        return response()->json($trainingAssessment);
    }


    public function update(TrainingAssessmentRequest $request, int $id)
    {
        $validated = $request->validated();

        $trainingAssessment = TrainingAssessment::findOrFail($id);

        $trainingAssessment->update($validated);

        return response()->json(['msg' => translate('Training Assessment updated successfully')]);
    }


    public function delete(int $id)
    {
        $trainingAssessment = TrainingAssessment::findOrFail($id);
        $trainingAssessment->delete();

        return response()->json([
            'msg' => translate('Training Assessment deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $trainingAssessment = $id ? TrainingAssessment::with('trainingProgram')->findOrFail($id) : null;
        $trainingPrograms = TrainingProgram::select(['id', 'name'])->get();

        return view('training.training_Assessment.form', compact('trainingAssessment', 'trainingPrograms'));
    }


    public function search_form(Request $request)
    {
        return view('training.training_Assessment.search');
    }


    public function search_results(Request $request)
    {
        $query = TrainingAssessment::with('trainingProgram');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('trainingProgram', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }
        $trainingAssessment = $query->paginate(10);
        return view('training.training_Assessment.table', compact('trainingAssessment'))->render();
    }
}