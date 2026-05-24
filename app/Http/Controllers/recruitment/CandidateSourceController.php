<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\CandidateSource;
use Illuminate\Http\Request;

class CandidateSourceController extends Controller
{
    public function list(Request $request)
    {

        $query = CandidateSource::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $candidateSource = $query->get();
        } else {
            $candidateSource = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.candidate_source.table', compact('candidateSource'))->render();
        }

        return view('recruitment.candidate_source.list', compact('candidateSource'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:candidate_sources,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        CandidateSource::create($validated);

        return response()->json(['msg' => translate('Candidate Source created successfully')]);
    }


    public function table(Request $request)
    {
        $query = CandidateSource::query();

        if ($request->show_all) {
            $candidateSource = $query->get();
        } else {
            $candidateSource = $query->paginate(10);
        }

        return view('recruitment.candidate_source.table', compact('candidateSource'));
    }


    public function edit(int $id)
    {
        $candidateSource = CandidateSource::findOrFail($id);
        return response()->json($candidateSource);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:candidate_sources,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $candidateSource = CandidateSource::findOrFail($id);

        $candidateSource->update($validated);

        return response()->json(['msg' => translate('Candidate Source updated successfully')]);
    }


    public function delete(int $id)
    {
        $candidateSource = CandidateSource::findOrFail($id);
        $candidateSource->delete();

        return response()->json([
            'msg' => translate('Candidate Source deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $candidateSource = $id ? CandidateSource::findOrFail($id) : null;

        return view('recruitment.candidate_source.form', compact('candidateSource'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.candidate_source.search');
    }


    public function search_results(Request $request)
    {
        $query = CandidateSource::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $candidateSource = $query->paginate(10);
        return view('recruitment.candidate_source.table', compact('candidateSource'))->render();
    }
}