<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\CandidateOnboardingRequest;
use App\Models\employee\Employee;
use App\Models\recruitment\CandidateOnboarding;
use App\Models\recruitment\OnboardingChecklist;
use Illuminate\Http\Request;

class CandidateOnboardingController extends Controller
{
    public function list(Request $request)
    {
        $query = CandidateOnboarding::with('employee', 'buddyEmployee', 'onboardingChecklist')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $candidateOnboarding = $query->get();
        } else {
            $candidateOnboarding = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.candidate_onboarding.table', compact('candidateOnboarding'))->render();
        }

        return view('recruitment.candidate_onboarding.list', compact('candidateOnboarding'));
    }


    public function store(CandidateOnboardingRequest $request)
    {
        $validated = $request->validated();

        CandidateOnboarding::create($validated);

        return response()->json(['msg' => translate('Candidate Onboarding created successfully')]);
    }


    public function table(Request $request)
    {
        $query = CandidateOnboarding::with('employee', 'buddyEmployee', 'onboardingChecklist');

        if ($request->show_all) {
            $candidateOnboarding = $query->get();
        } else {
            $candidateOnboarding = $query->paginate(10);
        }

        return view('recruitment.candidate_onboarding.table', compact('candidateOnboarding'));
    }


    public function edit(int $id)
    {
        $candidateOnboarding = CandidateOnboarding::findOrFail($id);
        return response()->json($candidateOnboarding);
    }


    public function update(CandidateOnboardingRequest $request, int $id)
    {
        $validated = $request->validated();

        $candidateOnboarding = CandidateOnboarding::findOrFail($id);

        $candidateOnboarding->update($validated);

        return response()->json(['msg' => translate('Candidate Onboarding updated successfully')]);
    }


    public function delete(int $id)
    {
        $candidateOnboarding = CandidateOnboarding::findOrFail($id);
        $candidateOnboarding->delete();

        return response()->json([
            'msg' => translate('Candidate Onboarding deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $candidateOnboarding = $id ? CandidateOnboarding::with('employee', 'buddyEmployee', 'onboardingChecklist')->findOrFail($id) : null;
        $employees = Employee::select(['id', 'name'])->where('status', 'active')->get();
        $onboardingChecklists = OnboardingChecklist::select(['id', 'name'])->where('status', 'active')->get();
        return view('recruitment.candidate_onboarding.form', compact('candidateOnboarding', 'employees', 'onboardingChecklists'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.candidate_onboarding.search');
    }


    public function search_results(Request $request)
    {
        $query = CandidateOnboarding::with('employee', 'buddyEmployee', 'onboardingChecklist');
        if ($request->name) {
            $query->where(function ($q1) use ($request) {
                $q1->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('employee', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('buddyEmployee', function ($q3) use ($request) {
                        $q3->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('onboardingChecklist', function ($q4) use ($request) {
                        $q4->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $candidateOnboarding = $query->paginate(10);
        return view('recruitment.candidate_onboarding.table', compact('candidateOnboarding'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $id = $request->id ?? null;
        $CandidateOnboarding = $id ? CandidateOnboarding::findOrFail($id) : null;
        $validated = $request->validate(['status' => 'required|string|in:pending,in_progress,completed']);

        $CandidateOnboarding->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }
}