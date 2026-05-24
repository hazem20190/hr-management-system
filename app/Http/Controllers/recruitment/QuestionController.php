<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function list(Request $request)
    {

        $query = Question::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $question = $query->get();
        } else {
            $question = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.question.table', compact('question'))->render();
        }

        return view('recruitment.question.list', compact('question'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000', Rule::unique('questions', 'question')],
            'required' => 'boolean',
        ]);

        Question::create($validated);

        return response()->json(['msg' => translate('Question created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Question::query();

        if ($request->show_all) {
            $question = $query->get();
        } else {
            $question = $query->paginate(10);
        }

        return view('recruitment.question.table', compact('question'));
    }


    public function edit(int $id)
    {
        $question = Question::findOrFail($id);
        return response()->json($question);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000', Rule::unique('questions', 'question')->ignore($id)],
            'required' => 'boolean',
        ]);

        $validated['required'] = $request->boolean('required');

        $question = Question::findOrFail($id);

        $question->update($validated);

        return response()->json(['msg' => translate('Question updated successfully')]);
    }


    public function delete(int $id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return response()->json([
            'msg' => translate('Question deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $question = $id ? Question::findOrFail($id) : null;

        return view('recruitment.question.form', compact('question'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.question.search');
    }


    public function search_results(Request $request)
    {
        $query = Question::query();
        if ($request->name) {
            $query->where("question", 'like', "%" . $request->name . "%");
        }

        $question = $query->paginate(10);
        return view('recruitment.question.table', compact('question'))->render();
    }
}
