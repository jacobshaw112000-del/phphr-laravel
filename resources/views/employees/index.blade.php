@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <h2 class="mb-4">Employees List</h2>

    <!-- Filters and Add/Export Buttons -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="Search Employee...">
        </div>
        <div class="col-md-3">
            <select id="departmentFilter" class="form-control">
                <option value="">All Departments</option>
                <option value="Sales">Sales</option>
                <option value="Admin">Admin</option>
                <option value="HR">HR</option>
                <option value="IT">IT</option>
            </select>
        </div>
        <div class="col-md-5 text-end">
            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi bi-plus-circle"></i> Add Employee
            </button>
            <a href="{{ route('employees.export') }}" class="btn btn-primary">
                <i class="bi bi-download"></i> Export to Excel
            </a>
        </div>
    </div>

    <!-- Loader -->
    <div id="loader" style="display:none; text-align:center;">
        <img src="{{ asset('assets/images/loader.gif') }}" width="50">
    </div>

    <!-- Employee Table -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="employeeBody">
            <!-- AJAX data will load here -->
        </tbody>
    </table>
</div>

<!-- ===================================== -->
<!-- MODALS -->
<!-- ===================================== -->

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Employee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="addEmployeeModalBody">
        Loading...
      </div>
    </div>
  </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Employee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="editModalBody">
        Loading...
      </div>
    </div>
  </div>
</div>

<!-- View Employee Modal -->
<div class="modal fade" id="profileModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Employee Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalBody">
        Loading...
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteEmployeeModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Delete Employee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this employee?
      </div>
      <div class="modal-footer">
        <form id="deleteEmployeeForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showToast(message, type = 'success') {
    let bgClass = type === 'success' ? 'bg-success' : 'bg-danger';

    let toastHtml = `
        <div class="toast align-items-center text-white ${bgClass} border-0 position-fixed top-0 end-0 m-3"
             role="alert" style="z-index:9999;">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    $('body').append(toastHtml);

    let toastEl = $('.toast').last()[0];
    let toast = new bootstrap.Toast(toastEl);
    toast.show();

    setTimeout(() => {
        $(toastEl).remove();
    }, 3000);
}
$(document).ready(function(){

    // -----------------------------
    // Load Employees via AJAX
    // -----------------------------
    function loadEmployees(page = 1){
        let search = $('#searchInput').val();
        let department = $('#departmentFilter').val();

        $('#loader').show();

        $.ajax({
            url: "{{ route('employees.ajax') }}",
            type: "GET",
            data: { page: page, search: search, department: department },
            success: function(data){
                $('#employeeBody').html(data);
                $('#loader').hide();
            },
            error: function(){
                $('#employeeBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data</td></tr>');
                $('#loader').hide();
            }
        });
    }

    loadEmployees();

    // -----------------------------
    // Search & Filter
    // -----------------------------
    $('#searchInput, #departmentFilter').on('input change', function(){
        loadEmployees();
    });

    // -----------------------------
    // Pagination (delegated)
    // -----------------------------
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadEmployees(page);
    });

    // -----------------------------
    // Load Add Employee Modal
    // -----------------------------
    $('[data-bs-target="#addEmployeeModal"]').click(function(){
        $('#addEmployeeModalBody').html('Loading...');
        $.get("{{ route('employees.create') }}", function(data){
            $('#addEmployeeModalBody').html(data);
        });
    });

    // -----------------------------
    // Submit Add Employee Form via AJAX
    // -----------------------------
    $(document).on('submit', '#addEmployeeForm', function(e){
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('employees.store') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
    showToast(response.message, 'success');

    let modal = bootstrap.Modal.getInstance(document.getElementById('addEmployeeModal'));
    modal.hide();

    $('#addEmployeeModalBody form')[0].reset();

    loadEmployees();
},
error: function(xhr){
    showToast('Error saving employee', 'error');
}
        });
    });

    // -----------------------------
    // Load Edit Modal
    // -----------------------------
    $(document).on('click', '.edit-btn', function(){
        let empId = $(this).data('id');
        $('#editModalBody').html('Loading...');
        let modal = new bootstrap.Modal(document.getElementById('editEmployeeModal'));
        modal.show();

        $.get("{{ url('employees') }}/"+empId+"/edit", function(data){
            $('#editModalBody').html(data);
        });
    });

    // -----------------------------
    // Submit Edit Form via AJAX
    // -----------------------------
    $(document).on('submit', '#editEmployeeForm', function(e){
        e.preventDefault();
        let form = $(this);
        let formData = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
    showToast(response.message, 'success');

    let modal = bootstrap.Modal.getInstance(document.getElementById('editEmployeeModal'));
    modal.hide();

    loadEmployees();
},
error: function(xhr){
    showToast('Error updating employee', 'error');
}
        });
    });

    // -----------------------------
    // View Employee
    // -----------------------------
    $(document).on('click', '.view-btn', function(){
        let empId = $(this).data('id');
        $('#modalBody').html('Loading...');
        let modal = new bootstrap.Modal(document.getElementById('profileModal'));
        modal.show();

        $.get("{{ route('employees.profile') }}", { id: empId }, function(data){
            $('#modalBody').html(data);
        });
    });

    // -----------------------------
    // Delete Employee
    // -----------------------------
    $(document).on('click', '.delete-btn', function(){
        let empId = $(this).data('id');
        $('#deleteEmployeeForm').attr('action', "{{ url('employees') }}/"+empId);
        let modal = new bootstrap.Modal(document.getElementById('deleteEmployeeModal'));
        modal.show();
    });

    $(document).on('submit', '#deleteEmployeeForm', function(e){
    e.preventDefault(); // STOP normal form submit

    let form = $(this);

    $.ajax({
        url: form.attr('action'),
        type: "POST",
        data: form.serialize(),
        success: function(response){

            // REMOVE browser alert ❌
            // alert('Employee deleted successfully');

            // CLOSE modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('deleteEmployeeModal'));
            modal.hide();

            // RELOAD table
            loadEmployees();
        },
        error: function(xhr){
            console.log(xhr.responseText);
        }
    });
});

});
</script>
@endsection