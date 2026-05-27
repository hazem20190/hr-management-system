<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\ChecklistItemRequest;
use App\Models\recruitment\ChecklistItem;
use App\Models\recruitment\OnboardingChecklist;
use Illuminate\Http\Request;

class ChecklistItemController extends Controller
{
    public function list(Request $request)
    {
        $query = ChecklistItem::with('onboardingChecklist')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $checklistItem = $query->get();
        } else {
            $checklistItem = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.checklist_Item.table', compact('checklistItem'))->render();
        }

        return view('recruitment.checklist_Item.list', compact('checklistItem'));
    }


    public function store(ChecklistItemRequest $request)
    {
        $validated = $request->validated();
        $validated['required'] = $request->boolean('required');
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        ChecklistItem::create($validated);

        return response()->json(['msg' => translate('Checklist Item created successfully')]);
    }


    public function table(Request $request)
    {
        $query = ChecklistItem::with('onboardingChecklist');

        if ($request->show_all) {
            $checklistItem = $query->get();
        } else {
            $checklistItem = $query->paginate(10);
        }

        return view('recruitment.checklist_Item.table', compact('checklistItem'));
    }


    public function edit(int $id)
    {
        $checklistItem = ChecklistItem::findOrFail($id);
        return response()->json($checklistItem);
    }


    public function update(ChecklistItemRequest $request, int $id)
    {
        $validated = $request->validated();
        $validated['required'] = $request->boolean('required');
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $checklistItem = ChecklistItem::findOrFail($id);

        $checklistItem->update($validated);

        return response()->json(['msg' => translate('Checklist Item updated successfully')]);
    }


    public function delete(int $id)
    {
        $checklistItem = ChecklistItem::findOrFail($id);
        $checklistItem->delete();

        return response()->json([
            'msg' => translate('Checklist Item deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $checklistItem = $id ? ChecklistItem::findOrFail($id) : null;
        $onboardingChecklist = OnboardingChecklist::where('status', 'active')->get();

        return view('recruitment.checklist_Item.form', compact('checklistItem', 'onboardingChecklist'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.checklist_Item.search');
    }


    public function search_results(Request $request)
    {
        $query = ChecklistItem::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $checklistItem = $query->paginate(10);
        return view('recruitment.checklist_Item.table', compact('checklistItem'))->render();
    }
}