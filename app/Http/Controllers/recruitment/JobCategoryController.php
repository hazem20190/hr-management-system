<?php

namespace App\Http\Controllers\recruitment;

use App\Http\Controllers\Controller;
use App\Models\recruitment\JobCategory;
use Illuminate\Http\Request;

class JobCategoryController extends Controller
{
    public function list(Request $request)
    {

        $query = JobCategory::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $jobCategory = $query->get();
        } else {
            $jobCategory = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('recruitment.job_category.table', compact('jobCategory'))->render();
        }

        return view('recruitment.job_category.list', compact('jobCategory'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:job_categories,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        JobCategory::create($validated);

        return response()->json(['msg' => translate('Job Category created successfully')]);
    }


    public function table(Request $request)
    {
        $query = JobCategory::query();

        if ($request->show_all) {
            $jobCategory = $query->get();
        } else {
            $jobCategory = $query->paginate(10);
        }

        return view('recruitment.job_category.table', compact('jobCategory'));
    }


    public function edit(int $id)
    {
        $jobCategory = JobCategory::findOrFail($id);
        return response()->json($jobCategory);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:job_categories,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['status'] = $request->has('status') ? 'active' : 'inactive';

        $jobCategory = JobCategory::findOrFail($id);

        $jobCategory->update($validated);

        return response()->json(['msg' => translate('Job Category updated successfully')]);
    }


    public function delete(int $id)
    {
        $jobCategory = JobCategory::findOrFail($id);
        $jobCategory->delete();

        return response()->json([
            'msg' => translate('Job Category deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $jobCategory = $id ? JobCategory::findOrFail($id) : null;

        return view('recruitment.job_category.form', compact('jobCategory'));
    }


    public function search_form(Request $request)
    {
        return view('recruitment.job_category.search');
    }


    public function search_results(Request $request)
    {
        $query = JobCategory::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $jobCategory = $query->paginate(10);
        return view('recruitment.job_category.table', compact('jobCategory'))->render();
    }
}
