<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();

$today = now()->toDateString();

/* TODAY TOTAL (all statuses except leave optional) */
$todayAttendance = DB::table('attendance_summary')
    ->where('attendance_date', $today)
    ->count();

/* PRESENT */
$presentToday = DB::table('attendance_summary')
    ->where('attendance_date', $today)
    ->where('status', 'Present')
    ->count();

/* LATE */
$lateToday = DB::table('attendance_summary')
    ->where('attendance_date', $today)
    ->where('status', 'Late')
    ->count();

/* ABSENT */
$absentToday = $totalEmployees - ($presentToday + $lateToday);

       $currentMonth = now()->format('Y-m');

$monthSalary = DB::table('salary_summary')
    ->where('salary_month', $currentMonth)
    ->sum('net_salary');

        $totalUsers = DB::table('users')->count();

        $monthlyAttendance = [];

for ($i = 1; $i <= 12; $i++) {
    $monthlyAttendance[] = DB::table('attendance_summary')
        ->whereMonth('attendance_date', $i)
        ->whereYear('attendance_date', now()->year)
        ->count();
}

        return view('dashboard', compact(
    'totalEmployees',
    'todayAttendance',
    'monthSalary',
    'totalUsers',
    'monthlyAttendance',
    'presentToday',
    'lateToday',
    'absentToday'
));
    }
}