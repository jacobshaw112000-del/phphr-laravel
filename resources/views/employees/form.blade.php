<div class="container-fluid">
    <form id="addEmployeeForm" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Father/Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Guardian Profession</label>
                <input type="text" name="guardian_profession" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control">
            </div>

            <div class="col-md-12 mb-3">
                <label>Address</label>
                <input type="text" name="address" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>CNIC</label>
                <input type="text" name="cnic" placeholder="xxxxx-xxxxxxx-x" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Position</label>
                <input type="text" name="position" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Department</label>
                <select name="department" class="form-control">
                    <option value="Sales">Sales</option>
                    <option value="Admin">Admin</option>
                    <option value="HR">HR</option>
                    <option value="IT">IT</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Date Joined</label>
                <input type="date" name="date_joined" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Salary (PKR)</label>
                <input type="number" name="salary" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Employee Photo</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Marital Status</label>
                <select name="marital_status" class="form-control">
                    <option>Single</option>
                    <option>Married</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Religion</label>
                <select name="religion" class="form-control">
                    <option>Muslim</option>
                    <option>Christian</option>
                    <option>Hindu</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Bank Account</label>
                <input type="text" name="bank_account" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Referred By</label>
                <input type="text" name="referred_by" class="form-control">
            </div>
        </div>

        <hr>

        <!-- Education -->
        <h5>Education <button type="button" id="addEduRow" class="btn btn-sm btn-primary">Add Row</button></h5>
        <table class="table table-bordered" id="edu_table">
            <tr>
                <th>Institute</th>
                <th>Degree</th>
                <th>Duration</th>
                <th>Division</th>
                <th>Action</th>
            </tr>
            <tr>
                <td><input type="text" name="edu_institute[]" class="form-control"></td>
                <td><input type="text" name="edu_degree[]" class="form-control"></td>
                <td><input type="text" name="edu_duration[]" class="form-control"></td>
                <td><input type="text" name="edu_division[]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
            </tr>
        </table>

        <hr>

        <!-- Experience -->
        <h5>Experience <button type="button" id="addExpRow" class="btn btn-sm btn-primary">Add Row</button></h5>
        <table class="table table-bordered" id="exp_table">
            <tr>
                <th>Company</th>
                <th>Position</th>
                <th>Duration</th>
                <th>Responsibilities</th>
                <th>Action</th>
            </tr>
            <tr>
                <td><input type="text" name="exp_company[]" class="form-control"></td>
                <td><input type="text" name="exp_position[]" class="form-control"></td>
                <td><input type="text" name="exp_duration[]" class="form-control"></td>
                <td><input type="text" name="exp_responsibilities[]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
            </tr>
        </table>

        <button type="submit" class="btn btn-success mt-3">Add Employee</button>
    </form>
</div>

<!-- JS for dynamic rows -->
<script>
$(document).ready(function(){

    // Add Education Row
    $(document).on('click', '#addEduRow', function(){
        $('#edu_table').append(`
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
    $(document).on('click', '#addExpRow', function(){
        $('#exp_table').append(`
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