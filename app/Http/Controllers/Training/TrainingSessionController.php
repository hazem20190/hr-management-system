<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\TrainingSessionRequest;
use App\Models\employee\Employee;
use App\Models\Training\TrainingProgram;
use App\Models\Training\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingSessionController extends Controller
{
    public function list(Request $request)
    {

        $query = TrainingSession::with('trainingProgram', 'trainers')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $trainingSession = $query->get();
        } else {
            $trainingSession = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('training.training_Session.table', compact('trainingSession'))->render();
        }

        return view('training.training_Session.list', compact('trainingSession'));
    }


    public function store(TrainingSessionRequest $request)
    {
        $validated = $request->validated();
        $validated['is_recurring'] = $request->boolean('is_recurring');
        unset($validated['trainer_ids']);

        DB::transaction(function () use ($request, $validated) {
            $trainingSession = TrainingSession::create($validated);
            $trainingSession->trainers()->sync($request->trainer_ids);
        });

        return response()->json(['msg' => translate('Training Session created successfully')]);
    }


    public function table(Request $request)
    {
        $query = TrainingSession::with('trainingProgram', 'trainers');

        if ($request->show_all) {
            $trainingSession = $query->get();
        } else {
            $trainingSession = $query->paginate(10);
        }

        return view('training.training_Session.table', compact('trainingSession'));
    }


    public function edit(int $id)
    {
        $trainingSession = TrainingSession::findOrFail($id);
        return response()->json($trainingSession);
    }


    public function update(TrainingSessionRequest $request, int $id)
    {
        $validated = $request->validated();
        $validated['is_recurring'] = $request->boolean('is_recurring');
        unset($validated['trainer_ids']);

        $trainingSession = TrainingSession::findOrFail($id);

        DB::transaction(function () use ($request, $validated, $trainingSession) {
            $trainingSession->update($validated);
            $trainingSession->trainers()->sync($request->trainer_ids);
        });

        return response()->json(['msg' => translate('Training Session updated successfully')]);
    }


    public function delete(int $id)
    {
        $trainingSession = TrainingSession::findOrFail($id);
        $trainingSession->delete();

        return response()->json([
            'msg' => translate('Training Session deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $trainingSession = $id ? TrainingSession::with('trainingProgram', 'trainers')->findOrFail($id) : null;
        $trainingPrograms = TrainingProgram::select(['id', 'name'])->get();
        $trainers = Employee::select(['id', 'name'])->get();

        return view('training.training_Session.form', compact('trainingSession', 'trainingPrograms', 'trainers'));
    }


    public function search_form(Request $request)
    {
        return view('training.training_Session.search');
    }


    public function search_results(Request $request)
    {
        $query = TrainingSession::with('trainingProgram', 'trainers');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('trainingProgram', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('trainers', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $trainingSession = $query->paginate(10);
        return view('training.training_Session.table', compact('trainingSession'))->render();
    }
}