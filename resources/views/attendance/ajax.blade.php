@if($attendance->count() > 0)
    @foreach($attendance as $row)
        <tr>
            <td>{{ $row->employee_name }}</td>
            <td>{{ $row->date }}</td>
            
            <td>{{ $row->check_in ? date('h:i A', strtotime($row->check_in)) : '---' }}</td>
            
            <td>{{ $row->check_out ? date('h:i A', strtotime($row->check_out)) : '---' }}</td>
            
            <td>
                @php
                    $checkInTime = $row->check_in ? date('H:i:s', strtotime($row->check_in)) : null;
                @endphp

                @if(!$checkInTime)
                    <span class="badge bg-secondary">No Data</span>
                @elseif($checkInTime > '09:10:00')
                    <span class="badge bg-danger">Late</span>
                @else
                    <span class="badge bg-success">On Time</span>
                @endif
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="5" class="text-center">
            <div class="d-flex justify-content-center mt-3">
                {!! $attendance->links('pagination::bootstrap-5') !!}
            </div>
        </td>
    </tr>
@else
    <tr>
        <td colspan="5" class="text-center">No attendance record found.</td>
    </tr>
@endif