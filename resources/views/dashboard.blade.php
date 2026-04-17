@extends('layouts.app')

@section('content')

<div class="container-fluid">

<style>
.dashboard-title{
    color: #000;
    font-weight: 700;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.18);
    letter-spacing: 0.5px;
}

.stat-card {
    border: none;
    border-radius: 15px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.card-blue {
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    color: white;
}

.card-red {
    background: linear-gradient(135deg, #dc3545, #b02a37);
    color: white;
}

.card-green {
    background: linear-gradient(135deg, #198754, #146c43);
    color: white;
}

.card-dark {
    background: linear-gradient(135deg, #212529, #343a40);
    color: white;
}

.chart-card,
.table-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.table thead {
    background: #0d6efd;
    color: white;
}
</style>

    <h2 class="mb-4 dashboard-title">Dashboard Overview</h2>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6 col-12">
    <a href="{{ route('employees.index') }}" style="text-decoration: none; color: inherit;">
        <div class="card stat-card card-dark p-4 shadow h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6>Total Employees</h6>
                    <h2>{{ $totalEmployees }}</h2>
                </div>
                <i class="bi bi-people-fill fs-1 opacity-75"></i>
            </div> 
        </div>
    </a>
</div>

        <div class="col-lg-3 col-md-6 col-12">
            <a href="{{ route('attendance.index') }}" style="text-decoration: none; color: inherit;">
            <div class="card stat-card card-green p-4 shadow h-100">
                <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6>Today's Attendance</h6>
                    <h2>{{ $todayAttendance }}</h2>
                </div>
                <i class="bi bi-calendar-check-fill fs-1 opacity-75"></i>
            </div>
            </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <a href="{{ route('salary.index') }}" style="text-decoration: none; color: inherit;">
            <div class="card stat-card card-red p-4 shadow h-100">
                <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6>This Month Salaries</h6>
                    <h2>{{ number_format($monthSalary) }}</h2>
                    <small>PKR</small>
                </div>
                <i class="bi bi-cash-stack fs-1 opacity-75"></i>
            </div>
            </div>
</a>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="card stat-card card-blue p-4 shadow h-100">
                <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6>System Users</h6>
                    <h2>{{ $totalUsers }}</h2>
                </div>
                <i class="bi bi-person-badge-fill fs-1 opacity-75"></i>
            </div>
            </div>
        </div>

    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">

    <!-- PRESENT -->
    <a href="{{ route('attendance.index', ['status' => 'Present']) }}"
       class="btn btn-success btn-sm px-3 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        Present <span class="badge bg-light text-dark">{{ $presentToday }}</span>
    </a>

    <!-- LATE -->
    <a href="{{ route('attendance.index', ['status' => 'Late']) }}"
       class="btn btn-danger btn-sm px-3 d-flex align-items-center gap-2">
        <i class="bi bi-clock-fill"></i>
        Late <span class="badge bg-light text-dark">{{ $lateToday }}</span>
    </a>

    <!-- ABSENT -->
    <a href="{{ route('attendance.index', ['status' => 'Absent']) }}"
       class="btn btn-dark btn-sm px-3 d-flex align-items-center gap-2">
        <i class="bi bi-person-x-fill"></i>
        Absent <span class="badge bg-light text-dark">{{ $absentToday }}</span>
    </a>

</div>

</div>

    <!-- Recent Employees -->
    <div class="card table-card mt-4">
        <div class="card-header fw-bold bg-white border-0 pt-4 ps-4">
            Recent Employees
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Position</th>
                            <th>Department</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach(\App\Models\Employee::orderBy('id', 'desc')->take(5)->get() as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>{{ $employee->department }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            label: 'Monthly Attendance',
            data: @json($monthlyAttendance),
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

@endsection