<?php

namespace App\Http\Controllers\performance;

use App\Http\Controllers\Controller;
use App\Models\employee\Employee;
use App\Models\performance\EmployeeReview;
use App\Models\performance\Indicator;
use App\Models\performance\IndicatorCategory;
use App\Models\performance\ReviewCycle;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeReviewController extends Controller
{
    public function list(Request $request)
    {
        // $query = EmployeeReview::with(['employee', 'reviewer', 'reviewCycle'])->orderBy('created_at', 'desc');
        $query = EmployeeReview::with(['employee', 'reviewer', 'reviewCycle'])
            ->select('employee_id', 'reviewer_id', 'review_cycle_id', 'review_date', 'status')
            ->selectRaw('ROUND(AVG(indicator_rating),1) as avg_rating')
            ->groupBy('employee_id', 'reviewer_id', 'review_cycle_id', 'review_date', 'status');

        if ($request->show_all) {
            $employeeReview = $query->get();
        } else {
            $employeeReview = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('performance.employee_review.table', compact('employeeReview'))->render();
        }

        return view('performance.employee_review.list', compact('employeeReview'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id|different:reviewer_id',
            'reviewer_id' => 'required|integer|exists:employees,id',
            'review_cycle_id' => 'required|integer|exists:review_cycles,id',
            'ratings' => 'required|array',
            'review_date' => 'required|date',
            'completion_date' => [Rule::requiredIf($request->status == 'completed'), 'nullable', 'date', 'after_or_equal:review_date'],
            'status' => 'required|string|in:scheduled,in_progress,completed',
        ]); 
        foreach ($request->ratings as $indicatorId => $data) {
            EmployeeReview::create([
                'employee_id' => $request->employee_id,
                'reviewer_id' => $request->reviewer_id,
                'review_cycle_id' => $request->review_cycle_id,
                'indicator_id' => $indicatorId,
                'indicator_rating' => $data['rating'],
                'indicator_comments' => $data['comment'],
                'review_date' => Carbon::parse($request->review_date)->format('Y-m-d'),
                'completion_date' => Carbon::parse($request->completion_date)->format('Y-m-d') ?? null,
                'status' => $request->status,
            ]);
        }
        return response()->json(['msg' => translate('employeeReview created successfully')]);
    }

    public function table(Request $request)
    {
        $query = EmployeeReview::with(['employee', 'reviewer', 'reviewCycle'])
            ->select('employee_id', 'reviewer_id', 'review_cycle_id', 'review_date', 'status')
            ->selectRaw('ROUND(AVG(indicator_rating),1) as avg_rating')
            ->selectRaw('MIN(id) as id')
            ->groupBy('employee_id', 'reviewer_id', 'review_cycle_id', 'review_date', 'status');

        if ($request->show_all) {
            $employeeReview = $query->get();
        } else {
            $employeeReview = $query->paginate(10);
        }

        return view('performance.employee_review.table', compact('employeeReview'));
    }

    public function edit(int $id)
    {
        $employeeReview = employeeReview::select($id)->get();
        return response()->json($employeeReview);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id|different:reviewer_id',
            'reviewer_id' => 'required|integer|exists:employees,id',
            'review_cycle_id' => 'required|integer|exists:review_cycles,id',
            'indicator_id' => 'required|integer|exists:indicators,id',
            'indicator_rating' => [Rule::requiredIf($request->status == 'completed'), 'nullable', 'numeric', 'between:1,5'],
            'indicator_comments' => 'nullable|string|max:1000',
            'review_date' => 'required|date',
            'completion_date' => [Rule::requiredIf($request->status == 'completed'), 'nullable', 'date', 'after_or_equal:review_date'],
            'status' => 'required|string|in:scheduled,in_progress,completed',
        ]);

        $employeeReview = EmployeeReview::findOrFail($id);

        $employeeReview->update($validated);

        return response()->json(['msg' => translate('Employee Review updated successfully')]);
    }

    public function delete(int $id)
    {
        $employeeReview = EmployeeReview::findOrFail($id);
        $employeeReview->delete();

        return response()->json([
            'msg' => translate('Employee Review deleted successfully'),
            'status' => 200,
        ]);
    }

    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $employeeReview = $id ? EmployeeReview::with(['employee', 'reviewer', 'reviewCycle', 'indicators'])->findOrFail($id) : null;

        $employees = Employee::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();
        $managers = User::select(['id', 'name'])->where('status', 'active')->whereHas('role', function ($q) {
            $q->where('reviewer', true);
        })->orderBy('name', 'asc')->get();
        $reviewCycles = ReviewCycle::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        $indicatorCategories = IndicatorCategory::with('indicators')->where('status', 'active')->get();

        $indicators = Indicator::select(['id', 'name'])->where('status', 'active')->orderBy('name', 'asc')->get();

        return view('performance.employee_review.form', compact(['managers', 'employeeReview', 'employees', 'reviewCycles', 'indicatorCategories', 'indicators']));
    }

    public function search_form(Request $request)
    {
        return view('performance.employee_review.search');
    }

    public function search_results(Request $request)
    {
        $query = employeeReview::with(['employee', 'reviewer', 'reviewCycle']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('employee', function ($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->name . '%')->where('status', 'active');
                })->orWhereHas('reviewer', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%')->where('status', 'active');
                })->orWhereHas('reviewCycle', function ($q3) use ($request) {
                    $q3->where('name', 'like', '%' . $request->name . '%')->where('status', 'active');
                });
            });
        }
        $employeeReview = $query->paginate(10);
        return view('performance.employee_review.table', compact('employeeReview'))->render();
    }
}
