<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateAttendanceSummary extends Command
{
    protected $signature = 'attendance:summary';

    protected $description = 'Generate daily attendance summary from punch logs';

    public function handle()
    {
        $dates = DB::table('attendance_logs')
            ->selectRaw('DATE(punch_time) as attendance_date')
            ->distinct()
            ->orderBy('attendance_date', 'asc')
            ->get();

        $employees = DB::table('employees')->get();

        foreach ($dates as $dateRow) {

            $date = $dateRow->attendance_date;

$dayName = date('l', strtotime($date));

if (in_array($dayName, ['Saturday', 'Sunday'])) {
    continue;
}

            foreach ($employees as $employee) {

                $firstPunch = DB::table('attendance_logs')
                    ->where('employee_id', $employee->id)
                    ->whereDate('punch_time', $date)
                    ->orderBy('punch_time', 'asc')
                    ->first();

                if (!$firstPunch) {
                    $status = 'Absent';
                    $checkIn = null;
                } else {
                    $checkIn = date('H:i:s', strtotime($firstPunch->punch_time));

                    $status = ($checkIn <= '09:10:00')
                        ? 'Present'
                        : 'Late';
                }

                DB::table('attendance_summary')->updateOrInsert(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date
                    ],
                    [
                        'check_in_time' => $checkIn,
                        'status' => $status
                    ]
                );
            }
        }

        $this->info('Attendance summary generated successfully');
    }
}