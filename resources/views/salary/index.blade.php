@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Salary Summary</h2>

    <div class="row mb-3 align-items-end">
    
    <!-- Month Filter -->
    <div class="col-md-4">
        <label class="form-label fw-bold">Month Filter</label>
        <form method="GET" id="monthFilterForm">
            <input type="month"
                   name="month"
                   class="form-control"
                   value="{{ request('month') }}"
                   onchange="document.getElementById('monthFilterForm').submit();">
        </form>
    </div>

    <!-- Employee Search -->
    <div class="col-md-4 offset-md-4">
        <label class="form-label fw-bold">Employee Search</label>
        <input type="text" id="employeeSearch" class="form-control"
               placeholder="Type employee name...">
    </div>

</div>

    <table id="salaryTable" class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Employee Name</th>
                <th>Month</th>
                <th>Basic Salary</th>
                <th>Absent</th>
                <th>Late</th>
                <th>Advance</th>
                <th>Deduction</th>
                <th>Net Salary</th>
                <th>Payslip</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salary as $row)
            <tr>
                <td>{{ $row->name }}</td>
                <td>{{ $row->salary_month }}</td>
                <td>{{ number_format($row->basic_salary, 2) }}</td>
                <td>{{ $row->absent_days }}</td>
                <td>{{ $row->late_count }}</td>
                <td>{{ number_format($row->advance_amount, 2) }}</td>
                <td>{{ number_format($row->deduction_amount, 2) }}</td>
                <td>{{ number_format($row->net_salary, 2) }}</td>
                <td>
                    <a href="{{ route('salary.payslip', $row->id) }}" class="btn btn-sm btn-primary">
                        Download PDF
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {

    var table = $('#salaryTable').DataTable({
        order: [[1, 'desc']],
        pageLength: 10,

        // THIS LINE CONTROLS LAYOUT
        dom: 'rt<"row mt-3"<"col-md-4"i><"col-md-4"l><"col-md-4 text-end"p>>'
        
    });

    // Custom Employee Search
    $('#employeeSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

});
</script>
@endsection