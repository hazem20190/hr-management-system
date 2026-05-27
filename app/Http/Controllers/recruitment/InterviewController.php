<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\InterviewRequest;
use App\Models\recruitment\Candidate;
use App\Models\recruitment\Interview;
use App\Models\recruitment\InterviewRound;
use App\Models\recruitment\InterviewTypes;
use App\Models\User;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function list(Request $request)
    {

        $query = Interview::with('candidate', 'user', 'interviewType', 'interviewRound')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $interview = $query->get();
        } else {
            $interview = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.interview.table', compact('interview'))->render();
        }

        return view('recruitment.interview.list', compact('interview'));
    }


    public function store(InterviewRequest $request)
    {
        $validated = $request->validated();

        Interview::create($validated);

        return response()->json(['msg' => translate('Interview created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Interview::with('candidate', 'user', 'interviewType', 'interviewRound');

        if ($request->show_all) {
            $interview = $query->get();
        } else {
            $interview = $query->paginate(10);
        }

        return view('recruitment.interview.table', compact('interview'));
    }


    public function edit(int $id)
    {
        $interview = Interview::findOrFail($id);
        return response()->json($interview);
    }


    public function update(InterviewRequest $request, int $id)
    {
        $validated = $request->validated();

        $interview = Interview::findOrFail($id);

        $interview->update($validated);

        return response()->json(['msg' => translate('Interview updated successfully')]);
    }


    public function delete(int $id)
    {
        $interview = Interview::findOrFail($id);
        $interview->delete();

        return response()->json([
            'msg' => translate('Interview deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $interview = $id ? Interview::with('candidate', 'user', 'interviewType', 'interviewRound')->findOrFail($id) : null;
        $candidates = Candidate::select(['id', 'name', 'job_posting_id'])->get();
        $users = User::select(['id', 'name'])->where('status', 'active')->get();
        $interviewRounds = InterviewRound::select(['id', 'name', 'job_posting_id'])->where('status', 'active')->get();
        $interviewTypes = InterviewTypes::select(['id', 'name'])->where('status', 'active')->get();

        return view('recruitment.interview.form', compact('interview', 'candidates', 'users', 'interviewRounds', 'interviewTypes'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.interview.search');
    }


    public function search_results(Request $request)
    {
        $query = Interview::with('candidate', 'user', 'interviewType', 'interviewRound');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('candidate', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('user', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('interviewType', function ($q3) use ($request) {
                        $q3->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('interviewRound', function ($q4) use ($request) {
                        $q4->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $interview = $query->paginate(10);
        return view('recruitment.interview.table', compact('interview'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $id = $request->id ?? null;
        $interview = $id ? Interview::findOrFail($id) : null;
        $validated = $request->validate(['status' => 'required|string|in:sheduled,completed,cancelled,no_show']);

        $interview->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }
}