@extends('layouts.app')

@section('title', 'Designation Details')

@section('content')
    <div class="card">
        <h1>Designation Details</h1>

        <div class="actions">
            <a href="{{ route('designations.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('designations.edit', $designation) }}" class="btn">Edit Designation</a>
            <form method="POST" action="{{ route('designations.destroy', $designation) }}"
                onsubmit="return confirm('Delete this designation?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Delete Designation</button>
            </form>
        </div>

        <table>
            <tr>
                <th>Name</th>
                <td>{{ $designation->name }}</td>
            </tr>
            <tr>
                <th>Code</th>
                <td>{{ $designation->code }}</td>
            </tr>
            <tr>
                <th>Department</th>
                <td>{{ $designation->department->name }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $designation->description ?? 'Not provided' }}</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2>Employees</h2>
        <table>
            <thead>
                <tr>
                    <th>Employee Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($designation->employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_code }}</td>
                        <td>{{ $employee->full_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>
                            <a href="{{ route('employees.show', $employee) }}" class="btn">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
