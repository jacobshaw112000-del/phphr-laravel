<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('salary_summary')
            ->join('employees', 'salary_summary.employee_id', '=', 'employees.id')
            ->select(
                'salary_summary.*',
                'employees.name'
            );

        // Search by employee name
        if ($request->employee_name) {
            $query->where('employees.name', 'like', '%' . $request->employee_name . '%');
        }

        // Filter by month
        if ($request->month) {
            $query->where('salary_month', $request->month);
        }

        // Sorting
        if ($request->sort_by) {
            $query->orderBy($request->sort_by, 'desc');
        } else {
            $query->orderBy('salary_month', 'desc');
        }

        $salary = $query->get();

        return view('salary.index', compact('salary'));
    }
    public function downloadPayslip($id)
    {
        $salary = DB::table('salary_summary')
            ->join('employees', 'salary_summary.employee_id', '=', 'employees.id')
            ->where('salary_summary.id', $id)
            ->select(
                'salary_summary.*',
                'employees.name'
            )
            ->first();

        $pdf = Pdf::loadView('salary.payslip', compact('salary'));

        return $pdf->download($salary->name . '_Payslip.pdf');
    }
}
