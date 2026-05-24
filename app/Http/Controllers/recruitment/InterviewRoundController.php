<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\InterviewRoundRequest;
use App\Models\recruitment\InterviewRound;
use App\Models\recruitment\JobPosting;
use Illuminate\Http\Request;

class InterviewRoundController extends Controller
{
    public function list(Request $request)
    {
        $query = InterviewRound::with('jobPosting')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $interviewRound = $query->get();
        } else {
            $interviewRound = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.interview_round.table', compact('interviewRound'))->render();
        }

        return view('recruitment.interview_round.list', compact('interviewRound'));
    }


    public function store(InterviewRoundRequest $request)
    {
        $validated = $request->validated();
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        InterviewRound::create($validated);
        return response()->json(['msg' => translate('Interview Round created successfully')]);
    }


    public function table(Request $request)
    {
        $query = InterviewRound::with('jobPosting');

        if ($request->show_all) {
            $interviewRound = $query->get();
        } else {
            $interviewRound = $query->paginate(10);
        }

        return view('recruitment.interview_round.table', compact('interviewRound'));
    }


    public function edit(int $id)
    {
        $interviewRound = InterviewRound::findOrFail($id);
        return response()->json($interviewRound);
    }


    public function update(InterviewRoundRequest $request, int $id)
    {
        $validated = $request->validated();

        $interviewRound = InterviewRound::findOrFail($id);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $interviewRound->update($validated);

        return response()->json(['msg' => translate('Interview Round updated successfully')]);
    }


    public function delete(int $id)
    {
        $interviewRound = InterviewRound::findOrFail($id);
        $interviewRound->delete();

        return response()->json([
            'msg' => translate('Interview Round deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $interviewRound = $id ? InterviewRound::findOrFail($id) : null;
        $jobPostings = JobPosting::select(['id', 'code', 'name'])->get();

        return view('recruitment.interview_round.form', compact('interviewRound',  'jobPostings'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.interview_round.search');
    }


    public function search_results(Request $request)
    {
        $query = InterviewRound::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $interviewRound = $query->paginate(10);
        return view('recruitment.interview_round.table', compact('interviewRound'))->render();
    }
}