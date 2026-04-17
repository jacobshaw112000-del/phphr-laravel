<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdvanceController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('salary_advances')
            ->join('employees', 'salary_advances.employee_id', '=', 'employees.id')
            ->select('salary_advances.*', 'employees.name');

        if ($request->employee) {
            $query->where('employees.name', 'like', '%' . $request->employee . '%');
        }

        if ($request->month) {
            $query->where('month', $request->month);
        }

        $advances = $query->orderBy('advance_date', 'desc')->paginate(15);

        $employees = DB::table('employees')->pluck('name', 'id');

        return view('advances.index', compact('advances', 'employees'));
    }

    public function create()
    {
        $employees = DB::table('employees')->pluck('name', 'id');
        return view('advances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        DB::table('salary_advances')->insert([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'advance_date' => $request->advance_date,
            'month' => date('Y-m', strtotime($request->advance_date))
        ]);

        return redirect()->route('advances.index')->with('success', 'Advance added successfully');
    }

    public function edit($id)
    {
        $advance = DB::table('salary_advances')->where('id', $id)->first();
        $employees = DB::table('employees')->pluck('name', 'id');

        return view('advances.edit', compact('advance', 'employees'));
    }

    public function update(Request $request, $id)
    {
        DB::table('salary_advances')->where('id', $id)->update([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'advance_date' => $request->advance_date,
            'month' => date('Y-m', strtotime($request->advance_date))
        ]);

        return redirect()->route('advances.index')->with('success', 'Advance updated');
    }

    public function destroy($id)
    {
        DB::table('salary_advances')->where('id', $id)->delete();
        return back()->with('success', 'Advance deleted');
    }
}