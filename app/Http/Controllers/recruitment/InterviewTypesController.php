<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\InterviewTypes;
use Illuminate\Http\Request;

class InterviewTypesController extends Controller
{
    public function list(Request $request)
    {

        $query = InterviewTypes::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $interviewType = $query->get();
        } else {
            $interviewType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.interview_type.table', compact('interviewType'))->render();
        }

        return view('recruitment.interview_type.list', compact('interviewType'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:interview_types,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        InterviewTypes::create($validated);

        return response()->json(['msg' => translate('Interview Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = InterviewTypes::query();

        if ($request->show_all) {
            $interviewType = $query->get();
        } else {
            $interviewType = $query->paginate(10);
        }

        return view('recruitment.interview_type.table', compact('interviewType'));
    }


    public function edit(int $id)
    {
        $interviewType = InterviewTypes::findOrFail($id);
        return response()->json($interviewType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:interview_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $interviewType = InterviewTypes::findOrFail($id);

        $interviewType->update($validated);

        return response()->json(['msg' => translate('Interview Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $interviewType = InterviewTypes::findOrFail($id);
        $interviewType->delete();

        return response()->json([
            'msg' => translate('Interview Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $interviewType = $id ? InterviewTypes::findOrFail($id) : null;

        return view('recruitment.interview_type.form', compact('interviewType'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.interview_type.search');
    }


    public function search_results(Request $request)
    {
        $query = InterviewTypes::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $interviewType = $query->paginate(10);
        return view('recruitment.interview_type.table', compact('interviewType'))->render();
    }
}