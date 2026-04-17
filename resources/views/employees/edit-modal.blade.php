<div class="container-fluid">
    <form id="editEmployeeForm" method="POST" action="{{ route('employees.update', $employee->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <!-- Left Column: Photo & Name -->
            <div class="col-md-3 text-center border-end">
                <div class="mb-3">
                    <label>Photo</label>
                    <input type="file" name="photo" class="form-control">
                    @if(!empty($employee->photo) && file_exists(public_path('uploads/employees/'.$employee->photo)))
                        <img src="{{ asset('uploads/employees/'.$employee->photo) }}" width="150" class="rounded-circle mt-2">
                    @else
                        <img src="{{ asset('uploads/employees/default.png') }}" width="150" class="rounded-circle mt-2">
                    @endif
                </div>

                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
                </div>

                <div class="mb-3">
                    <label>Position</label>
                    <input type="text" name="position" class="form-control" value="{{ $employee->position }}">
                </div>
            </div>

            <!-- Right Column: All Details -->
            <div class="col-md-9">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Employee Code</label>
                        <input type="text" name="employee_code" class="form-control" value="{{ $employee->employee_code }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Father/Guardian Name</label>
                        <input type="text" name="guardian_name" class="form-control" value="{{ $employee->guardian_name }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Guardian Profession</label>
                        <input type="text" name="guardian_profession" class="form-control" value="{{ $employee->guardian_profession }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $employee->email }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Emergency Contact</label>
                        <input type="text" name="emergency_contact" class="form-control" value="{{ $employee->emergency_contact }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $employee->address }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>CNIC</label>
                        <input type="text" name="cnic" class="form-control" value="{{ $employee->cnic }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Department</label>
                        <select name="department" class="form-control">
                            <option value="Sales" {{ $employee->department == 'Sales' ? 'selected' : '' }}>Sales</option>
                            <option value="Admin" {{ $employee->department == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="HR" {{ $employee->department == 'HR' ? 'selected' : '' }}>HR</option>
                            <option value="IT" {{ $employee->department == 'IT' ? 'selected' : '' }}>IT</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Date Joined</label>
                        <input type="date" name="date_joined" class="form-control" value="{{ $employee->date_joined }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Salary</label>
                        <input type="number" name="salary" class="form-control" value="{{ $employee->salary }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Marital Status</label>
                        <input type="text" name="marital_status" class="form-control" value="{{ $employee->marital_status }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Religion</label>
                        <input type="text" name="religion" class="form-control" value="{{ $employee->religion }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Bank Account</label>
                        <input type="text" name="bank_account" class="form-control" value="{{ $employee->bank_account }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Referred By</label>
                        <input type="text" name="referred_by" class="form-control" value="{{ $employee->referred_by }}">
                    </div>

                </div>
            </div>
        </div>

        <hr>

        <!-- Education -->
        <h5>Education <button type="button" id="addEduRowEdit" class="btn btn-sm btn-primary">Add Row</button></h5>
        <table class="table table-bordered" id="edu_table_edit">
            <tr>
                <th>Institute</th>
                <th>Degree</th>
                <th>Duration</th>
                <th>Division</th>
                <th>Action</th>
            </tr>
            @foreach($employee->education as $edu)
                <tr>
                    <td><input type="text" name="edu_institute[]" class="form-control" value="{{ $edu->institute }}"></td>
                    <td><input type="text" name="edu_degree[]" class="form-control" value="{{ $edu->degree }}"></td>
                    <td><input type="text" name="edu_duration[]" class="form-control" value="{{ $edu->duration }}"></td>
                    <td><input type="text" name="edu_division[]" class="form-control" value="{{ $edu->division }}"></td>
                    <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
                </tr>
            @endforeach
        </table>

        <!-- Experience -->
        <h5>Experience <button type="button" id="addExpRowEdit" class="btn btn-sm btn-primary">Add Row</button></h5>
        <table class="table table-bordered" id="exp_table_edit">
            <tr>
                <th>Company</th>
                <th>Position</th>
                <th>Duration</th>
                <th>Responsibilities</th>
                <th>Action</th>
            </tr>
            @foreach($employee->experience as $exp)
                <tr>
                    <td><input type="text" name="exp_company[]" class="form-control" value="{{ $exp->company }}"></td>
                    <td><input type="text" name="exp_position[]" class="form-control" value="{{ $exp->position }}"></td>
                    <td><input type="text" name="exp_duration[]" class="form-control" value="{{ $exp->duration }}"></td>
                    <td><input type="text" name="exp_responsibilities[]" class="form-control" value="{{ $exp->responsibilities }}"></td>
                    <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
                </tr>
            @endforeach
        </table>

        <button type="submit" class="btn btn-warning mt-3">Update Employee</button>
    </form>
</div>

<script>
$(document).ready(function(){

    // Add Education Row
    $(document).on('click', '#addEduRowEdit', function(){
        $('#edu_table_edit').append(`
            <tr>
                <td><input type="text" name="edu_institute[]" class="form-control"></td>
                <td><input type="text" name="edu_degree[]" class="form-control"></td>
                <td><input type="text" name="edu_duration[]" class="form-control"></td>
                <td><input type="text" name="edu_division[]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
            </tr>
        `);
    });

    // Add Experience Row
    $(document).on('click', '#addExpRowEdit', function(){
        $('#exp_table_edit').append(`
            <tr>
                <td><input type="text" name="exp_company[]" class="form-control"></td>
                <td><input type="text" name="exp_position[]" class="form-control"></td>
                <td><input type="text" name="exp_duration[]" class="form-control"></td>
                <td><input type="text" name="exp_responsibilities[]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
            </tr>
        `);
    });

    // Remove Row
    $(document).on('click', '.removeRow', function(){
        $(this).closest('tr').remove();
    });

});
</script>