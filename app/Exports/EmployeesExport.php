<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::select(
            'employee_code',
            'name',
            'email',
            'phone',
            'position',
            'department',
            'salary',
            'date_joined'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'Name',
            'Email',
            'Phone',
            'Position',
            'Department',
            'Salary',
            'Date Joined'
        ];
    }
}