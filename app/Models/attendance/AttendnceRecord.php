<?php

namespace App\Models\attendance;

use App\Models\employee\Employee;
use App\Models\leave\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class AttendnceRecord extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'date'              => 'date:Y-m-d',
        'clockin'           => 'datetime:H:i:s',
        'clockout'          => 'datetime:H:i:s',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function regularization(): BelongsTo
    {
        return $this->belongsTo(Regularization::class, 'regularization_id', 'id');
    }

    public function biometric(): BelongsTo
    {
        return $this->belongsTo(Biometric::class, 'biometric_id', 'id');
    }




    public static function getMonthDays(int $year, int $month)
    {
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $days = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($year, $month, $day);
            $days[] = [
                'day'   => $day,
                'date'  => $date,
                'day_name' => $date->format('D'),
                'is_weekend' => $date->isWeekend()
            ];
        }
        return $days;
    }

    public static function employeeAttendance(int $id, string $date)
    {
        $employee = Employee::with('shift')->findOrFail($id);
        $attendance = self::where('employee_id', $id)->where('date', $date)->get();
        $is_leaving = Application::where('employee_id', $id)->where('start_date', '<=', $date)->where('end_date', '>=', $date)->exists();

        if ($attendance->isEmpty()) {
            return [
                'id'                => null,
                'regularization_id' => null,
                'source'            => null,
                'shiftIn'           => $employee->shift?->from,
                'shiftOut'          => $employee->shift?->to,
                'attendanceIn'      => null,
                'attendanceOut'     => null,
                'overtime'          => 0,
                'late'              => 0,
                'early'             => 0,
                'is_leaving'        => $is_leaving,
            ];
        }

        return [
            'id'                => $attendance->first()->id,
            'regularization_id' => $attendance->last()?->regularization_id,
            'source'            => $attendance->last()->source,
            'shiftIn'           => $employee->shift?->from,
            'shiftOut'          => $employee->shift?->to,
            'attendanceIn'      => $attendance->first()?->clockin,
            'attendanceOut'     => $attendance->last()?->clockout,
            'overtime'          => Carbon::parse($employee->shift?->to)->diffInMinutes(Carbon::parse($attendance->last()?->clockout)),
            'late'              => Carbon::parse($employee->shift?->from)->diffInMinutes(Carbon::parse($attendance->first()?->clockin)),
            'early'             => Carbon::parse($attendance->last()?->clockout)->diffInMinutes(Carbon::parse($employee->shift?->to)),
            'is_leaving'        => $is_leaving,
        ];
    }

    public static function getWorkingDays(int $year, int $month, $id = null)
    {
        $startMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        $workingDays = $startMonth->diffInWeekdays($endMonth) + 1;
        $attendanceDays = self::where('employee_id', $id)->whereYear('date', $year)->whereMonth('date', $month)->whereNotNull('clockin')->count();
        $lop = $workingDays - $attendanceDays;
        return [
            'working_days' => $workingDays,
            'attendance_days' => $attendanceDays,
            'lop' => $lop
        ];
    }
}