<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\CandidateAssessmentRequest;
use App\Models\recruitment\Candidate;
use App\Models\recruitment\CandidateAssessment;
use App\Models\User;
use Illuminate\Http\Request;

class CandidateAssessmentController extends Controller
{
    public function list(Request $request)
    {

        $query = CandidateAssessment::with('candidate', 'user')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $candidateAssessment = $query->get();
        } else {
            $candidateAssessment = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.candidate_assessment.table', compact('candidateAssessment'))->render();
        }

        return view('recruitment.candidate_assessment.list', compact('candidateAssessment'));
    }


    public function store(CandidateAssessmentRequest $request)
    {
        $validated = $request->validated();

        CandidateAssessment::create($validated);

        return response()->json(['msg' => translate('Candidate Assessment created successfully')]);
    }


    public function table(Request $request)
    {
        $query = CandidateAssessment::with('candidate', 'user');

        if ($request->show_all) {
            $candidateAssessment = $query->get();
        } else {
            $candidateAssessment = $query->paginate(10);
        }

        return view('recruitment.candidate_assessment.table', compact('candidateAssessment'));
    }


    public function edit(int $id)
    {
        $candidateAssessment = CandidateAssessment::findOrFail($id);
        return response()->json($candidateAssessment);
    }


    public function update(CandidateAssessmentRequest $request, int $id)
    {
        $validated = $request->validated();

        $candidateAssessment = CandidateAssessment::findOrFail($id);

        $candidateAssessment->update($validated);

        return response()->json(['msg' => translate('Candidate Assessment updated successfully')]);
    }


    public function delete(int $id)
    {
        $candidateAssessment = CandidateAssessment::findOrFail($id);
        $candidateAssessment->delete();

        return response()->json([
            'msg' => translate('Candidate Assessment deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $candidateAssessment = $id ? CandidateAssessment::with('candidate', 'user')->findOrFail($id) : null;
        $candidates = Candidate::select(['id', 'name'])->get();
        $users = User::select(['id', 'name'])->where('status', 'active')->get();

        return view('recruitment.candidate_assessment.form', compact('candidateAssessment', 'candidates', 'users'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.candidate_assessment.search');
    }


    public function search_results(Request $request)
    {
        $query = CandidateAssessment::with('candidate', 'user');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('candidate', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('user', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $candidateAssessment = $query->paginate(10);
        return view('recruitment.candidate_assessment.table', compact('candidateAssessment'))->render();
    }
}