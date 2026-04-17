<div id="printArea" class="card shadow-sm border-0 p-4">

    <div class="row">

        <!-- Profile Image Section -->
        <div class="col-md-3 text-center border-end">
            @if(!empty($employee->photo) && file_exists(public_path('uploads/employees/'.$employee->photo)))
                <img src="{{ asset('uploads/employees/'.$employee->photo) }}"
                     width="150"
                     height="150"
                     class="rounded-circle shadow-sm"
                     style="object-fit: cover;">
            @else
                <img src="{{ asset('uploads/employees/default.png') }}"
                     width="150"
                     height="150"
                     class="rounded-circle shadow-sm"
                     style="object-fit: cover;">
            @endif

            <h4 class="mt-3 fw-bold">{{ $employee->name }}</h4>
            <p class="text-muted">{{ $employee->position ?? 'N/A' }}</p>
        </div>

        <!-- Employee Details -->
        <div class="col-md-9">

            <table class="table table-bordered">
                <tr>
                    <th width="35%">Employee Code</th>
                    <td>{{ $employee->employee_code ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Father / Guardian Name</th>
                    <td>{{ $employee->guardian_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Guardian Profession</th>
                    <td>{{ $employee->guardian_profession ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $employee->email ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $employee->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Emergency Contact</th>
                    <td>{{ $employee->emergency_contact ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $employee->address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>CNIC</th>
                    <td>{{ $employee->cnic ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Position</th>
                    <td>{{ $employee->position ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Department</th>
                    <td>{{ $employee->department ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Date Joined</th>
                    <td>{{ $employee->date_joined ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Salary</th>
                    <td>{{ number_format($employee->salary ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Marital Status</th>
                    <td>{{ $employee->marital_status ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Religion</th>
                    <td>{{ $employee->religion ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Bank Account</th>
                    <td>{{ $employee->bank_account ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Referred By</th>
                    <td>{{ $employee->referred_by ?? 'N/A' }}</td>
                </tr>
            </table>

            <!-- Education -->
            <h4 class="mt-4 fw-bold">Educational Record</h4>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Institute</th>
                        <th>Degree</th>
                        <th>Duration</th>
                        <th>Division</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($employee->education) && count($employee->education) > 0)
                        @foreach($employee->education as $edu)
                            <tr>
                                <td>{{ $edu->institute }}</td>
                                <td>{{ $edu->degree }}</td>
                                <td>{{ $edu->duration }}</td>
                                <td>{{ $edu->division }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">No education record found</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Experience -->
            <h4 class="mt-4 fw-bold">Experience Record</h4>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Duration</th>
                        <th>Responsibilities</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($employee->experience) && count($employee->experience) > 0)
                        @foreach($employee->experience as $exp)
                            <tr>
                                <td>{{ $exp->company }}</td>
                                <td>{{ $exp->position }}</td>
                                <td>{{ $exp->duration }}</td>
                                <td>{{ $exp->responsibilities }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">No experience record found</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Buttons -->
            <div class="mt-4">
    <button onclick="window.print()" class="btn btn-primary me-2">
        Print
    </button>

    <a href="{{ route('employees.pdf', $employee->id) }}"
       class="btn btn-danger">
        Download PDF
    </a>
</div>

        </div>
    </div>
</div>