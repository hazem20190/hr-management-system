<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\EmployeeTrainingRequest;
use App\Models\employee\Employee;
use App\Models\Training\EmployeeTraining;
use App\Models\Training\TrainingProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmployeeTrainingController extends Controller
{
    public function list(Request $request)
    {

        $query = EmployeeTraining::with('trainingProgram', 'employee')->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $employeeTraining = $query->get();
        } else {
            $employeeTraining = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('training.employee_training.table', compact('employeeTraining'))->render();
        }

        return view('training.employee_training.list', compact('employeeTraining'));
    }


    public function store(EmployeeTrainingRequest $request)
    {
        $validated = $request->validated();
        $validated['is_passed'] = $request->boolean('is_passed');

        DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('certification_path')) {
                $validated['certification_path'] = $request->file('certification_path')->store('training/certifications', 'public');
            }
            EmployeeTraining::create($validated);
        });

        return response()->json(['msg' => translate('Employee Training created successfully')]);
    }


    public function table(Request $request)
    {
        $query = EmployeeTraining::with('trainingProgram', 'employee');

        if ($request->show_all) {
            $employeeTraining = $query->get();
        } else {
            $employeeTraining = $query->paginate(10);
        }

        return view('training.employee_training.table', compact('employeeTraining'));
    }


    public function edit(int $id)
    {
        $employeeTraining = EmployeeTraining::findOrFail($id);
        return response()->json($employeeTraining);
    }


    public function update(EmployeeTrainingRequest $request, int $id)
    {
        $validated = $request->validated();
        $validated['is_passed'] = $request->boolean('is_passed');

        $employeeTraining = EmployeeTraining::findOrFail($id);

        DB::transaction(function () use ($request, $validated, $employeeTraining) {

            if ($request->hasFile('certification_path')) {
                if ($employeeTraining->certification_path) {
                    Storage::disk('public')->delete($employeeTraining->certification_path);
                }
                $validated['certification_path'] = $request->file('certification_path')->store('training/certifications', 'public');
            }
            $employeeTraining->update($validated);
        });
        return response()->json(['msg' => translate('Employee Training updated successfully')]);
    }


    public function delete(int $id)
    {
        $employeeTraining = EmployeeTraining::findOrFail($id);

        DB::transaction(function () use ($employeeTraining) {

            if ($employeeTraining->certification_path) {
                Storage::disk('public')->delete($employeeTraining->certification_path);
            }
            $employeeTraining->delete();
        });
        return response()->json([
            'msg' => translate('Employee Training deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $employeeTraining = $id ? EmployeeTraining::with('trainingProgram', 'employee')->findOrFail($id) : null;
        $trainingPrograms = TrainingProgram::select(['id', 'name'])->get();
        $employees = Employee::select(['id', 'name', 'code'])->get();

        return view('training.employee_training.form', compact('employeeTraining', 'trainingPrograms', 'employees'));
    }


    public function search_form(Request $request)
    {
        return view('training.employee_training.search');
    }


    public function search_results(Request $request)
    {
        $query = EmployeeTraining::with('trainingProgram', 'employee');
        if ($request->name) {
            $query->where(function ($query) use ($request) {
                $query->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('trainingProgram', function ($q1) use ($request) {
                        $q1->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('employees', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $employeeTraining = $query->paginate(10);
        return view('training.employee_training.table', compact('employeeTraining'))->render();
    }
}