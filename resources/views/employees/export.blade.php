<table border="1">
    <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Position</th>
        <th>Department</th>
        <th>Salary</th>
    </tr>

    @foreach($employees as $emp)
    <tr>
        <td>{{ $emp->name }}</td>
        <td>{{ $emp->phone }}</td>
        <td>{{ $emp->position }}</td>
        <td>{{ $emp->department }}</td>
        <td>{{ $emp->salary }}</td>
    </tr>
    @endforeach
</table>