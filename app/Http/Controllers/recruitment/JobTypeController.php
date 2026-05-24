<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\JobType;
use Illuminate\Http\Request;

class JobTypeController extends Controller
{
    public function list(Request $request)
    {

        $query = JobType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $jobType = $query->get();
        } else {
            $jobType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.job_type.table', compact('jobType'))->render();
        }

        return view('recruitment.job_type.list', compact('jobType'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:job_types,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        JobType::create($validated);

        return response()->json(['msg' => translate('Job Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = JobType::query();

        if ($request->show_all) {
            $jobType = $query->get();
        } else {
            $jobType = $query->paginate(10);
        }

        return view('recruitment.job_type.table', compact('jobType'));
    }


    public function edit(int $id)
    {
        $jobType = JobType::findOrFail($id);
        return response()->json($jobType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:job_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $jobType = JobType::findOrFail($id);

        $jobType->update($validated);

        return response()->json(['msg' => translate('Job Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $jobType = JobType::findOrFail($id);
        $jobType->delete();

        return response()->json([
            'msg' => translate('Job Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $jobType = $id ? JobType::findOrFail($id) : null;

        return view('recruitment.job_type.form', compact('jobType'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.job_type.search');
    }


    public function search_results(Request $request)
    {
        $query = JobType::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $jobType = $query->paginate(10);
        return view('recruitment.job_type.table', compact('jobType'))->render();
    }
}
