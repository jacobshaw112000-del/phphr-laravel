<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;

class AttendanceController extends Controller
{
    // Main attendance page
    public function index(Request $request)
{
    $status = $request->status;

    $query = \DB::table('attendance_summary')
        ->join('employees', 'attendance_summary.employee_id', '=', 'employees.id')
        ->select(
            'attendance_summary.employee_id',
            'employees.name as employee_name',
            'attendance_summary.attendance_date as date',
            'attendance_summary.check_in_time as check_in',
            'attendance_summary.status'
        );

    if ($status) {
        $query->where('attendance_summary.status', $status);
    }

    $attendance = $query->orderBy('attendance_summary.attendance_date', 'desc')
        ->paginate(10);

    return view('attendance.index', compact('attendance', 'status'));
}

    // AJAX table load
    public function ajax(Request $request)
{
    // Pointing to your machine logs table 'attendance_logs'
    $query = \Illuminate\Support\Facades\DB::table('attendance_logs')
        ->join('employees', 'attendance_logs.employee_id', '=', 'employees.id')
        ->select(
            'attendance_logs.employee_id',
            'employees.name as employee_name',
            \Illuminate\Support\Facades\DB::raw('DATE(attendance_logs.punch_time) as date'),
            \Illuminate\Support\Facades\DB::raw('MIN(attendance_logs.punch_time) as check_in'),
            \Illuminate\Support\Facades\DB::raw('MAX(attendance_logs.punch_time) as check_out')
        );

    // Filter by date if selected in your dashboard
    if ($request->date) {
        $query->whereDate('attendance_logs.punch_time', $request->date);
    }

    // Grouping by employee and date so you don't see duplicate rows
    $query->groupBy('attendance_logs.employee_id', 'employee_name', 'date');

    $attendance = $query->orderBy('date', 'desc')->paginate(10);

    return view('attendance.ajax', compact('attendance'))->render();
}

    // Load attendance form modal
    public function create()
    {
        $employees = Employee::orderBy('name', 'asc')->get();

        return view('attendance.form', compact('employees'));
    }

    // Save attendance
    public function store(Request $request)
{
    $exists = Attendance::where('employee_id', $request->employee_id)
        ->whereDate('date', $request->date)
        ->first();

    if ($exists) {
        return response()->json([
            'success' => false,
            'message' => 'Attendance already marked for this employee on selected date'
        ], 422);
    }

    Attendance::create([
        'employee_id' => $request->employee_id,
        'date' => $request->date,
        'status' => $request->status
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Attendance marked successfully'
    ]);
}
}