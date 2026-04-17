@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Add Advance</h2>

    <form method="POST" action="{{ route('advances.store') }}">
        @csrf

        <div class="mb-3">
            <label>Employee</label>
            <select name="employee_id" class="form-control">
                @foreach($employees as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control">
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="advance_date" class="form-control">
        </div>

        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection