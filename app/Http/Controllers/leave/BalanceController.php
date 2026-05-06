<?php

namespace App\Http\Controllers\leave;

use App\Http\Controllers\Controller;
use App\Models\leave\Balance;
use App\Models\leave\LeaveType;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function list(Request $request)
    {
        $query = Balance::with(['employee:id,name,code', 'leaveType:id,name'])
            ->orderBy('employee_id');
        $leaveTypes = LeaveType::with('balances')->where('status', 'active')->get();
        // $employees = Employee::with(['balances'])->select('id', 'name', 'code')->get();

        if ($request->show_all) {
            $Balances = $query->get();
        } else {
            $Balances = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('leave.balance.table', compact(['Balances', 'leaveTypes']))->render();
        }

        return view('leave.balance.list', compact(['Balances', 'leaveTypes']));

    }

    public function table(Request $request)
    {
        $Balances = Balance::with(['employee:id,name,code', 'leaveType:id,name'])
            ->orderBy('employee_id')->get();
        $leaveTypes = LeaveType::with('balances')->where('status', 'active')->get();

        return view('leave.balance.table', compact(['Balances', 'leaveTypes']));
    }

    public function search_results(Request $request)
    {
        $query = Balance::with(['employee', 'leaveType']);

        if ($request->name) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        $Balances = $query->paginate();

        return view('leave.balance.table', compact('Balances'))->render();
    }
}
