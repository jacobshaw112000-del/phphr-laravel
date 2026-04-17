@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Attendance Management</h2>

    <div class="row mb-3">
        <div class="col-md-3">
            <input type="date" id="dateFilter" class="form-control">
        </div>

        <div class="col-md-3">
            <select id="statusFilter" class="form-control">
                <option value="">All Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
            </select>
        </div>

        <div class="col-md-6 text-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#attendanceModal">
                Mark Attendance
            </button>
        </div>
    </div>

    <table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Employee Name</th>
            <th>Date</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody id="attendanceBody">
    </tbody>
</table>
</div>

<!-- Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body" id="attendanceModalBody">
                Loading...
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){

    function loadAttendance(page = 1){
        $.ajax({
            url: "{{ route('attendance.ajax') }}?page=" + page, // Ensure page is sent
            type: "GET",
            data: {
                date: $('#dateFilter').val(),
                status: $('#statusFilter').val()
            },
            success: function(data){
                $('#attendanceBody').html(data);
            }
        });
    }
    // Handle Pagination Clicks
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadAttendance(page);
    });

    loadAttendance();

    $('#dateFilter, #statusFilter').on('change', function(){
        loadAttendance();
    });

    $('[data-bs-target="#attendanceModal"]').click(function(){
        $.get("{{ route('attendance.create') }}", function(data){
            $('#attendanceModalBody').html(data);
        });
    });

    $(document).on('submit', '#attendanceForm', function(e){
        e.preventDefault();

        $.ajax({
            url: "{{ route('attendance.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                alert(response.message);

                let modal = bootstrap.Modal.getInstance(document.getElementById('attendanceModal'));
                modal.hide();

                loadAttendance();
            },
            error: function(xhr){
                alert(xhr.responseJSON.message);
            }
        });
    });

});
</script>
@endsection