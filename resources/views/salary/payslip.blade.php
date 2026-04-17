<!DOCTYPE html>
<html>
<head>
    <title>Payslip</title>
    <style>
        body { font-family: Arial; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #000; padding: 8px; }
    </style>
</head>
<body>

    <h2>Salary Slip</h2>

    <table>
        <tr>
            <th>Employee</th>
            <td>{{ $salary->name }}</td>
        </tr>
        <tr>
            <th>Month</th>
            <td>{{ $salary->salary_month }}</td>
        </tr>
        <tr>
            <th>Basic Salary</th>
            <td>{{ number_format($salary->basic_salary, 2) }}</td>
        </tr>
        <tr>
            <th>Absent Days</th>
            <td>{{ $salary->absent_days }}</td>
        </tr>
        <tr>
            <th>Late Count</th>
            <td>{{ $salary->late_count }}</td>
        </tr>
        <tr>
            <th>Deduction</th>
            <td>{{ number_format($salary->deduction_amount, 2) }}</td>
        </tr>
        <tr>
            <th>Net Salary</th>
            <td>{{ number_format($salary->net_salary, 2) }}</td>
        </tr>
    </table>

</body>
</html>