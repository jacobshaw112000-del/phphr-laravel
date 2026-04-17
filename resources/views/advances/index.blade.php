@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Advance Management</h2>

    <a href="{{ route('advances.create') }}" class="btn btn-primary mb-3">+ Add Advance</a>

    <form class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="employee" placeholder="Search Employee" class="form-control">
        </div>
        <div class="col-md-4">
            <input type="month" name="month" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100">Filter</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Employee</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Month</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($advances as $row)
            <tr>
                <td>{{ $row->name }}</td>
                <td>{{ number_format($row->amount,2) }}</td>
                <td>{{ $row->advance_date }}</td>
                <td>{{ $row->month }}</td>
                <td>
                    <a href="{{ route('advances.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('advances.destroy', $row->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $advances->links() }}
</div>
@endsection