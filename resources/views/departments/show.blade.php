@extends('layouts.app')

@section('title', 'Department Details')

@section('content')
    <div class="card">
        <h1>Department Details</h1>

        <div class="actions">
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('departments.edit', $department) }}" class="btn">Edit Department</a>
            <form method="POST" action="{{ route('departments.destroy', $department) }}"
                onsubmit="return confirm('Delete this department?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Delete Department</button>
            </form>
        </div>

        <table>
            <tr><th>Name</th><td>{{ $department->name }}</td></tr>
            <tr><th>Code</th><td>{{ $department->code }}</td></tr>
            <tr><th>Description</th><td>{{ $department->description ?? 'Not provided' }}</td></tr>
        </table>
    </div>

    <div class="card">
        <h2>Designations</h2>
        <table>
            <thead>
                <tr><th>Name</th><th>Code</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($department->designations as $designation)
                    <tr>
                        <td>{{ $designation->name }}</td>
                        <td>{{ $designation->code }}</td>
                        <td><a href="{{ route('designations.show', $designation) }}" class="btn">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="3">No designations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Employees</h2>
        <table>
            <thead>
                <tr><th>Employee Code</th><th>Name</th><th>Email</th><th>Designation</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($department->employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_code }}</td>
                        <td>{{ $employee->full_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->designation->name }}</td>
                        <td><a href="{{ route('employees.show', $employee) }}" class="btn">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
