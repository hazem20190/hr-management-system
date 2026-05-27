<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\InterviewFeedbackRequest;
use App\Models\recruitment\Interview;
use App\Models\recruitment\InterviewFeedback;
use Illuminate\Http\Request;

class InterviewFeedbackController extends Controller
{
    public function list(Request $request)
    {

        $query = InterviewFeedback::with('interview')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $interviewFeedback = $query->get();
        } else {
            $interviewFeedback = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.interview_feedback.table', compact('interviewFeedback'))->render();
        }

        return view('recruitment.interview_feedback.list', compact('interviewFeedback'));
    }


    public function store(InterviewFeedbackRequest $request)
    {
        $validated = $request->validated();

        InterviewFeedback::create($validated);

        return response()->json(['msg' => translate('Interview Feedback created successfully')]);
    }


    public function table(Request $request)
    {
        $query = InterviewFeedback::with('interview');

        if ($request->show_all) {
            $interviewFeedback = $query->get();
        } else {
            $interviewFeedback = $query->paginate(10);
        }

        return view('recruitment.interview_feedback.table', compact('interviewFeedback'));
    }


    public function edit(int $id)
    {
        $interviewFeedback = InterviewFeedback::findOrFail($id);
        return response()->json($interviewFeedback);
    }


    public function update(InterviewFeedbackRequest $request, int $id)
    {
        $validated = $request->validated();

        $interviewFeedback = InterviewFeedback::findOrFail($id);

        $interviewFeedback->update($validated);

        return response()->json(['msg' => translate('Interview Feedback updated successfully')]);
    }


    public function delete(int $id)
    {
        $interviewFeedback = InterviewFeedback::findOrFail($id);
        $interviewFeedback->delete();

        return response()->json([
            'msg' => translate('Interview Feedback deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $interviewFeedback = $id ? InterviewFeedback::with('interview')->findOrFail($id) : null;
        $interviews = Interview::with('candidate', 'interviewRound', 'interviewType', 'user')->where('status', 'completed')->get();

        return view('recruitment.interview_feedback.form', compact('interviewFeedback', 'interviews'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.interview_feedback.search');
    }


    public function search_results(Request $request)
    {
        $query = InterviewFeedback::with('interview');
        if ($request->comments) {
            $query->where(function ($query) use ($request) {
                $query->where("comments", 'like', "%" . $request->comments . "%");
            });
        }

        $interviewFeedback = $query->paginate(10);
        return view('recruitment.interview_feedback.table', compact('interviewFeedback'))->render();
    }
}