<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateSalarySummary extends Command
{
    protected $signature = 'salary:generate';

    protected $description = 'Generate monthly salary summary';

    public function handle()
    {
        $month = date('Y-m');

        $employees = DB::table('employees')->get();

        foreach ($employees as $employee) {

            $basicSalary = $employee->salary ?? 0;

if ($basicSalary <= 0) {
    continue;
}
            $perDaySalary = $basicSalary / 22;

            $absentDays = DB::table('attendance_summary')
                ->where('employee_id', $employee->id)
                ->where('status', 'Absent')
                ->where('attendance_date', 'like', $month . '%')
                ->count();

            $lateCount = DB::table('attendance_summary')
                ->where('employee_id', $employee->id)
                ->where('status', 'Late')
                ->where('attendance_date', 'like', $month . '%')
                ->count();

            $lateDeductionDays = floor($lateCount / 3);

            $advanceAmount = DB::table('salary_advances')
    ->where('employee_id', $employee->id)
    ->where('month', $month)
    ->sum('amount');

            $totalDeductionDays = $absentDays + $lateDeductionDays;

            $deductionAmount = ($perDaySalary * $totalDeductionDays) + $advanceAmount;

            $netSalary = $basicSalary - $deductionAmount;

            DB::table('salary_summary')->updateOrInsert(
                [
                    'employee_id' => $employee->id,
                    'salary_month' => $month
                ],
                [
                    'basic_salary' => $basicSalary,
                    'absent_days' => $absentDays,
                    'late_count' => $lateCount,
                    'late_deduction_days' => $lateDeductionDays,
                    'total_deduction_days' => $totalDeductionDays,
                    'advance_amount' => $advanceAmount,
                    'deduction_amount' => $deductionAmount,
                    'net_salary' => $netSalary
                ]
            );
        }

        $this->info('Salary summary generated successfully');
    }
}