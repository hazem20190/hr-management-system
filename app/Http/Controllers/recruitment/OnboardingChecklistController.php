<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\OnboardingChecklist;
use Illuminate\Http\Request;

class OnboardingChecklistController extends Controller
{
    public function list(Request $request)
    {

        $query = OnboardingChecklist::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $onboardingChecklist = $query->get();
        } else {
            $onboardingChecklist = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.onboarding_checklist.table', compact('onboardingChecklist'))->render();
        }

        return view('recruitment.onboarding_checklist.list', compact('onboardingChecklist'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:onboarding_checklists,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['default'] = $request->boolean('default');
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        OnboardingChecklist::create($validated);

        return response()->json(['msg' => translate('Onboarding Checklist created successfully')]);
    }


    public function table(Request $request)
    {
        $query = OnboardingChecklist::query();

        if ($request->show_all) {
            $onboardingChecklist = $query->get();
        } else {
            $onboardingChecklist = $query->paginate(10);
        }

        return view('recruitment.onboarding_checklist.table', compact('onboardingChecklist'));
    }


    public function edit(int $id)
    {
        $onboardingChecklist = OnboardingChecklist::findOrFail($id);
        return response()->json($onboardingChecklist);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:onboarding_checklists,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['default'] = $request->boolean('default');
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $onboardingChecklist = OnboardingChecklist::findOrFail($id);

        $onboardingChecklist->update($validated);

        return response()->json(['msg' => translate('Onboarding Checklist updated successfully')]);
    }


    public function delete(int $id)
    {
        $onboardingChecklist = OnboardingChecklist::findOrFail($id);
        $onboardingChecklist->delete();

        return response()->json([
            'msg' => translate('Onboarding Checklist deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $onboardingChecklist = $id ? OnboardingChecklist::findOrFail($id) : null;

        return view('recruitment.onboarding_checklist.form', compact('onboardingChecklist'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.onboarding_checklist.search');
    }


    public function search_results(Request $request)
    {
        $query = OnboardingChecklist::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $onboardingChecklist = $query->paginate(10);
        return view('recruitment.onboarding_checklist.table', compact('onboardingChecklist'))->render();
    }
}