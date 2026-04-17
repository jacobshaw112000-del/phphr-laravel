@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Advance</h2>

    <form method="POST" action="{{ route('advances.update', $advance->id) }}">
        @csrf
        @method('PUT')

        <!-- Employee -->
        <div class="mb-3">
            <label class="form-label">Employee</label>
            <select name="employee_id" class="form-control" required>
                @foreach($employees as $id => $name)
                    <option value="{{ $id }}"
                        {{ $advance->employee_id == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Amount -->
        <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number"
                   name="amount"
                   class="form-control"
                   value="{{ $advance->amount }}"
                   required>
        </div>

        <!-- Date -->
        <div class="mb-3">
            <label class="form-label">Advance Date</label>
            <input type="date"
                   name="advance_date"
                   class="form-control"
                   value="{{ $advance->advance_date }}"
                   required>
        </div>

        <button class="btn btn-success">Update Advance</button>
        <a href="{{ route('advances.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection