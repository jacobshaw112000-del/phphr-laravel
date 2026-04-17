@if($employees->count() > 0)
    @foreach($employees as $emp)
        <tr class="employee-row" data-id="{{ $emp->id }}">
            <td class="text-center">
                @if(!empty($emp->photo) && file_exists(public_path('uploads/employees/'.$emp->photo)))
                    <img src="{{ asset('uploads/employees/'.$emp->photo) }}" width="50" height="50" class="rounded-circle" style="object-fit: cover;">
                @else
                    <span class="badge bg-secondary">No Image</span>
                @endif
            </td>

            <td>{{ $emp->name }}</td>
            <td>{{ $emp->phone }}</td>
            <td>{{ $emp->position }}</td>
            <td>{{ number_format($emp->salary, 2) }}</td>
            <td>{{ $emp->department }}</td>

            <td class="text-center">
                <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $emp->id }}">
                    Edit
                </button>

                <button class="btn btn-primary btn-sm view-btn" data-id="{{ $emp->id }}">
                    View
                </button>

                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $emp->id }}">
                    Delete
                </button>
            </td>
        </tr>
    @endforeach

    <tr>
        <td colspan="7" class="text-center">
            {!! $employees->links('pagination::bootstrap-5') !!}
        </td>
    </tr>
@else
    <tr>
        <td colspan="7" class="text-center">No employees found.</td>
    </tr>
@endif