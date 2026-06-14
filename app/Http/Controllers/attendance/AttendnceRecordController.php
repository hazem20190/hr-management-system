<?php

namespace App\Http\Controllers\attendance;

use App\Http\Controllers\Controller;
use App\Models\attendance\AttendnceRecord;
use App\Models\attendance\Policy;
use App\Models\employee\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendnceRecordController extends Controller
{
    public function list(Request $request)
    {
        if ($request->filled('employee_id')) {
            $employees = Employee::select(['id', 'name', 'code'])->where('status', 'active')->where('id', $request->employee_id)->get();
        } else {
            $employees = Employee::select(['id', 'name', 'code'])->where('status', 'active')->get();
        }
        $filter_employees = Employee::select(['id', 'name', 'code'])->where('status', 'active')->get();

        if ($request->filled('month') && $request->filled('year')) {
            $query = AttendnceRecord::with('employee')->whereMonth('date', $request->month)->whereYear('date', $request->year);
        } else {
            $query = AttendnceRecord::with('employee')->orderBy('created_at', 'desc');
        }

        $policy = Policy::where('status', 'active')->first();

        $date = Carbon::parse($query->first()?->date);
        $year = $date->format('Y');
        $digitMonth = $date->month;
        $month = $date->format('F');
        $getMonthDays = AttendnceRecord::getMonthDays($year, $digitMonth);

        if ($request->show_all) {
            $attendanceRecord = $query->get();
        } else {
            $attendanceRecord = $query->paginate(10);
        }

        $data = get_defined_vars();
        unset($data['query']);

        if ($request->ajax()) {
            return view('attendance.attendance_record.table', $data)->render();
        }

        return view('attendance.attendance_record.list', $data);
    }
    public function table(Request $request)
    {
        $query = AttendnceRecord::with('employee');
        $employees = Employee::select(['id', 'name', 'code'])->where('status', 'active')->get();

        if ($request->show_all) {
            $attendanceRecord = $query->get();
        } else {
            $attendanceRecord = $query->paginate(10);
        }

        return view('attendance.attendance_record.table', compact('attendanceRecord', 'employees'));
    }


    public function search_form(Request $request)
    {
        return view('attendance.attendance_record.search');
    }

    public function search_results(Request $request)
    {
        $query = AttendnceRecord::with('employee');
        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }
        $attendanceRecord = $query->paginate(10);
        return view('attendance.attendance_record.table', compact('attendanceRecord'))->render();
    }
}