<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\JobPostingRequest;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\recruitment\JobLocation;
use App\Models\recruitment\JobPosting;
use App\Models\recruitment\JobType;
use App\Models\recruitment\Question;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function list(Request $request)
    {
        $query = JobPosting::with('jobLocation')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $jobPosting = $query->get();
        } else {
            $jobPosting = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.job_posting.table', compact('jobPosting'))->render();
        }

        return view('recruitment.job_posting.list', compact('jobPosting'));
    }


    public function store(JobPostingRequest $request)
    {
        $validated = $request->validated();


        $jobPosting = JobPosting::create($validated);
        $jobPosting->questions()->sync($validated['questions'] ?? []);
        return response()->json(['msg' => translate('Job Posting created successfully')]);
    }


    public function table(Request $request)
    {
        $query = JobPosting::with('jobLocation');

        if ($request->show_all) {
            $jobPosting = $query->get();
        } else {
            $jobPosting = $query->paginate(10);
        }

        return view('recruitment.job_posting.table', compact('jobPosting'));
    }


    public function edit(int $id)
    {
        $jobPosting = JobPosting::findOrFail($id);
        return response()->json($jobPosting);
    }


    public function update(JobPostingRequest $request, int $id)
    {
        $validated = $request->validated();

        $jobPosting = JobPosting::findOrFail($id);

        $jobPosting->update($validated);
        $jobPosting->questions()->sync($validated['questions'] ?? []);


        return response()->json(['msg' => translate('Job Posting updated successfully')]);
    }


    public function delete(int $id)
    {
        $jobPosting = JobPosting::findOrFail($id);
        $jobPosting->delete();

        return response()->json([
            'msg' => translate('Job Posting deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $jobPosting = $id ? JobPosting::findOrFail($id) : null;
        $branches = Branch::select(['id', 'name'])->where('status', 'active')->get();
        $departments = Department::select(['id', 'name', 'branch_id'])->where('status', 'active')->get();
        $jobLocations = JobLocation::select(['id', 'name'])->where('status', 'active')->get();
        $jobTypes = JobType::select(['id', 'name'])->where('status', 'active')->get();
        $questions = Question::select('id', 'question')->where('required', true)->get();

        return view('recruitment.job_posting.form', compact('jobPosting', 'branches', 'departments', 'jobLocations', 'jobTypes', 'questions'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.job_posting.search');
    }


    public function search_results(Request $request)
    {
        $query = JobPosting::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $jobPosting = $query->paginate(10);
        return view('recruitment.job_posting.table', compact('jobPosting'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $id = $request->id ?? null;
        $jobPosting = $id ? JobPosting::findOrFail($id) : null;
        $validated = $request->validate(['status' => 'required|string|in:draft,published,closed']);

        $jobPosting->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }
}