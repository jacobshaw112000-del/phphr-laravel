<!DOCTYPE html>
<html>
<head>
    <title>Employee Profile PDF</title>
    <style>
        @page {
            margin: 20px;
        }

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #000;
            line-height: 1.3;
        }

        .header{
            text-align: center;
            margin-bottom: 12px;
        }

        .top-section{
            width: 100%;
            margin-bottom: 12px;
        }

        .photo-box{
            width: 140px;
            text-align: center;
            vertical-align: top;
        }

        .photo-box img{
            width: 110px;
            height: 110px;
            border-radius: 55px;
            border: 1px solid #000;
            object-fit: cover;
        }

        .details-box{
            width: calc(100% - 150px);
            vertical-align: top;
        }

        .main-table,
        .record-table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .main-table td{
            border: 1px solid #000;
            padding: 5px;
            width: 25%;
        }

        .record-table th,
        .record-table td{
            border: 1px solid #000;
            padding: 4px;
            font-size: 9px;
        }

        .section-title{
            font-size: 12px;
            font-weight: bold;
            margin: 8px 0 5px 0;
        }

        h2{
            margin: 0;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Employee Profile Report</h2>
    </div>

    @php
        $photoPath = !empty($employee->photo) &&
                     file_exists(public_path('uploads/employees/'.$employee->photo))
                     ? public_path('uploads/employees/'.$employee->photo)
                     : public_path('uploads/employees/default.png');
    @endphp

    {{-- TOP SECTION --}}
    <table class="top-section">
        <tr>
            <td class="photo-box">
                <img src="{{ $photoPath }}" alt="Employee Photo">
            </td>

            <td class="details-box">
                <table class="main-table">
                    <tr>
                        <td><strong>Code</strong></td>
                        <td>{{ $employee->employee_code ?? 'N/A' }}</td>
                        <td><strong>Name</strong></td>
                        <td>{{ $employee->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>{{ $employee->email ?? 'N/A' }}</td>
                        <td><strong>Phone</strong></td>
                        <td>{{ $employee->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Position</strong></td>
                        <td>{{ $employee->position ?? 'N/A' }}</td>
                        <td><strong>Department</strong></td>
                        <td>{{ $employee->department ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>CNIC</strong></td>
                        <td>{{ $employee->cnic ?? 'N/A' }}</td>
                        <td><strong>Salary</strong></td>
                        <td>{{ number_format($employee->salary ?? 0,2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Joined</strong></td>
                        <td>{{ $employee->date_joined ?? 'N/A' }}</td>
                        <td><strong>Status</strong></td>
                        <td>{{ $employee->marital_status ?? 'N/A' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- EXTRA DETAILS --}}
    <table class="main-table">
        <tr>
            <td><strong>Guardian</strong></td>
            <td>{{ $employee->guardian_name ?? 'N/A' }}</td>
            <td><strong>Profession</strong></td>
            <td>{{ $employee->guardian_profession ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Emergency</strong></td>
            <td>{{ $employee->emergency_contact ?? 'N/A' }}</td>
            <td><strong>Religion</strong></td>
            <td>{{ $employee->religion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Bank</strong></td>
            <td>{{ $employee->bank_account ?? 'N/A' }}</td>
            <td><strong>Reference</strong></td>
            <td>{{ $employee->referred_by ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td colspan="3">{{ $employee->address ?? 'N/A' }}</td>
        </tr>
    </table>

    {{-- EDUCATION --}}
    <div class="section-title">Educational Record</div>
    <table class="record-table">
        <tr>
            <th>Institute</th>
            <th>Degree</th>
            <th>Duration</th>
            <th>Division</th>
        </tr>

        @forelse($employee->education as $edu)
        <tr>
            <td>{{ $edu->institute }}</td>
            <td>{{ $edu->degree }}</td>
            <td>{{ $edu->duration }}</td>
            <td>{{ $edu->division }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" align="center">No education record</td>
        </tr>
        @endforelse
    </table>

    {{-- EXPERIENCE --}}
    <div class="section-title">Experience Record</div>
    <table class="record-table">
        <tr>
            <th>Company</th>
            <th>Position</th>
            <th>Duration</th>
            <th>Responsibilities</th>
        </tr>

        @forelse($employee->experience as $exp)
        <tr>
            <td>{{ $exp->company }}</td>
            <td>{{ $exp->position }}</td>
            <td>{{ $exp->duration }}</td>
            <td>{{ $exp->responsibilities }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" align="center">No experience record</td>
        </tr>
        @endforelse
    </table>

</body>
</html>