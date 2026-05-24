<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\JobLocationRequest;
use App\Models\recruitment\JobLocation;
use Illuminate\Http\Request;

class JobLocationController extends Controller
{
    public function list(Request $request)
    {

        $query = JobLocation::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $jobLocation = $query->get();
        } else {
            $jobLocation = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.job_location.table', compact('jobLocation'))->render();
        }

        return view('recruitment.job_location.list', compact('jobLocation'));
    }


    public function store(JobLocationRequest $request)
    {
        $validated = $request->validated();

        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        JobLocation::create($validated);

        return response()->json(['msg' => translate('Job location created successfully')]);
    }


    public function table(Request $request)
    {
        $query = JobLocation::query();

        if ($request->show_all) {
            $jobLocation = $query->get();
        } else {
            $jobLocation = $query->paginate(10);
        }

        return view('recruitment.job_location.table', compact('jobLocation'));
    }


    public function edit(int $id)
    {
        $jobLocation = JobLocation::findOrFail($id);
        return response()->json($jobLocation);
    }


    public function update(JobLocationRequest $request, int $id)
    {
        $validated = $request->validated();
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $jobLocation = JobLocation::findOrFail($id);

        $jobLocation->update($validated);

        return response()->json(['msg' => translate('Job location updated successfully')]);
    }


    public function delete(int $id)
    {
        $jobLocation = JobLocation::findOrFail($id);
        $jobLocation->delete();

        return response()->json([
            'msg' => translate('Job location deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $jobLocation = $id ? JobLocation::findOrFail($id) : null;

        return view('recruitment.job_location.form', compact('jobLocation'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.job_location.search');
    }


    public function search_results(Request $request)
    {
        $query = JobLocation::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $jobLocation = $query->paginate(10);
        return view('recruitment.job_location.table', compact('jobLocation'))->render();
    }
}
