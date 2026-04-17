<p>Total Employees: {{ count($employees) }}</p>

<form id="attendanceForm">
    @csrf

    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            @foreach($employees as $emp)
                <option value="{{ $emp->id }}">
                    {{ $emp->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Leave">Leave</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Save Attendance
    </button>
</form>