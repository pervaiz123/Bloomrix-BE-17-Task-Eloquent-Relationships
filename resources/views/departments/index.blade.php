@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="card">
        <div class="actions">
            <h1>Departments</h1>
            <a href="{{ route('departments.create') }}" class="btn">Create Department</a>
        </div>

        <p>Manage departments and their related employees and designations.</p>

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Employees</th>
                        <th>Designations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>{{ $department->name }}</td>
                            <td>{{ $department->code }}</td>
                            <td>{{ $department->employees_count }}</td>
                            <td>{{ $department->designations_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('departments.show', $department) }}" class="btn">View</a>
                                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('departments.destroy', $department) }}"
                                        onsubmit="return confirm('Delete this department?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $departments->links() }}
    </div>
@endsection
