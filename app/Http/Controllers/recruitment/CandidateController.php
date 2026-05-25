<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\recruitment\CandidateRequest;
use App\Models\employee\Employee;
use App\Models\recruitment\Candidate;
use App\Models\recruitment\CandidateSource;
use App\Models\recruitment\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function list(Request $request)
    {
        $query = Candidate::with('jobposting', 'candidateSource')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $candidate = $query->get();
        } else {
            $candidate = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.candidate.table', compact('candidate'))->render();
        }

        return view('recruitment.candidate.list', compact('candidate'));
    }


    public function store(CandidateRequest $request)
    {
        DB::transaction(function () use ($request) {

            $validated = $request->validated();

            $validated['terms_and_conditions'] = $request->boolean('terms_and_conditions');

            if ($request->hasFile('document_path')) {
                $validated['document_path'] = $request->file('document_path')->store('recruitment/Documents', 'public');
            }

            $candidate = Candidate::create($validated);

            $candidate->questions()->sync(collect($validated['answers'] ?? [])
                ->mapWithKeys(fn($answer, $id) => [$id => ['answer' => $answer]])->toArray());
        });

        return response()->json(['msg' => translate('Candidate created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Candidate::with('jobPosting', 'candidateSource');

        if ($request->show_all) {
            $candidate = $query->get();
        } else {
            $candidate = $query->paginate(10);
        }

        return view('recruitment.candidate.table', compact('candidate'));
    }


    public function edit(int $id)
    {
        $candidate = Candidate::findOrFail($id);
        return response()->json($candidate);
    }


    public function update(CandidateRequest $request, int $id)
    {

        DB::transaction(function () use ($request, $id) {

            $validated = $request->validated();

            $candidate = Candidate::findOrFail($id);

            if ($request->hasFile('document_path')) {
                if ($candidate->document_path) {
                    Storage::disk('public')->delete($candidate->document_path);
                }
                $validated['document_path'] = $request->file('document_path')->store('recruitment/Documents', 'public');
            }
            $validated['terms_and_conditions'] = $request->boolean('terms_and_conditions');

            $candidate->update($validated);

            $candidate->questions()->sync(collect($validated['answers'] ?? [])
                ->mapWithKeys(fn($answer, $id) => [$id => ['answer' => $answer]])->toArray());
        });

        return response()->json(['msg' => translate('Candidate updated successfully')]);
    }


    public function delete(int $id)
    {
        $candidate = Candidate::findOrFail($id);
        if ($candidate->document_path) {
            Storage::disk('public')->delete($candidate->document_path);
        }
        $candidate->delete();

        return response()->json([
            'msg' => translate('Candidate deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request, int $jobId)
    {
        $jobPosting = JobPosting::findOrFail($jobId);

        if ($jobPosting->status != 'published') {
            return response()->json([
                'msg' => translate('The Job Posting Not Avaliable'),
                'status' => 200,
            ]);
        }

        $id = $request->id ?? null;
        $candidate = $id ? Candidate::findOrFail($id) : null;
        $candidateSources = CandidateSource::where('status', 'active')->get();

        return view('recruitment.candidate.form', compact('candidate', 'jobPosting', 'candidateSources'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.candidate.search');
    }


    public function search_results(Request $request)
    {
        $query = Candidate::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $candidate = $query->paginate(10);
        return view('recruitment.candidate.table', compact('candidate'))->render();
    }

    public function update_status(Request $request, int $id)
    {
        $id = $request->id ?? null;
        $candidate = $id ? Candidate::findOrFail($id) : null;
        $validated = $request->validate(['status' => 'required|string|in:new,screening,interview,offer,hired,rejected']);

        $candidate->update($validated);

        return response()->json([
            'status' => 200,
            'msg'    => translate('Status updated successfully'),
        ]);
    }

    public function employee_converted(Request $request, int $id)
    {
        $last = Employee::max('id') + 1;
        $code = 'EMP-' . str_pad($last, 5, 0, STR_PAD_LEFT);
        DB::transaction(function () use ($code, $id) {
            $candidate = Candidate::findOrFail($id);
            $candidate->update(['employee_converted' => true]);
            Employee::create([
                'code'              => $code,
                'name'              => $candidate->name,
                'email'             => $candidate->email,
                'phone'             => $candidate->phone,
                'address_line_1'    => $candidate->address,
                'city'              => $candidate->city,
                'state'             => $candidate->state,
                'country'           => $candidate->country,
                'zip_code'          => $candidate->zip_code,
                'date_of_birth'     => $candidate->date_of_birth,
                'gender'            => $candidate->gender,
                'salary'            => $candidate->expected_salary,
                'department_id'     => $candidate->jobPosting->department_id,
                'branch_id'         => $candidate->jobPosting->branch_id,
                'status'            => 'probation',
            ]);
        });

        return response()->json([
            'status' => 200,
            'msg'    => translate('Candidate Converted To Employee successfully'),
        ]);
    }
}