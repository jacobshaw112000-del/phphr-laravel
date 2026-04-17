<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Employee</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
    <label>Photo</label>
    <input type="file" name="photo" class="form-control">

    @if($employee->photo)
        <img src="{{ asset('uploads/employees/'.$employee->photo) }}" width="80" class="mt-2">
    @endif
</div>
        
        <div class="mb-3">
            <label>Employee Code</label>
            <input type="text" name="employee_code" value="{{ $employee->employee_code }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $employee->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation" value="{{ $employee->designation }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Salary</label>
            <input type="number" name="salary" value="{{ $employee->salary }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            Update Employee
        </button>
    </form>
</div>
</body>
</html>