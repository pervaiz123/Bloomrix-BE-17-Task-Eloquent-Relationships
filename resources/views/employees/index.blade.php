@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="card">
        <h1>Employee Management</h1>

        <p>Manage, search and maintain employee records.</p>

        <a href="{{ route('employees.create') }}" class="btn">
            Register Employee
        </a>

        <a href="{{ route('employees.trashed') }}" class="btn btn-secondary">
            Deleted Employees
        </a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('employees.index') }}">
            <div class="filters">
                <div>
                    <label for="search">Search employees</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Name, email, code, department...">
                </div>

                <div>
                    <label for="department_id">Department</label>

                    <select name="department_id" id="department_id">
                        <option value="">All departments</option>

                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status">Status</label>

                    <select name="status" id="status">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        <option value="on_leave" @selected(request('status') === 'on_leave')>On Leave</option>
                    </select>
                </div>

                <div class="actions">
                    <button type="submit">Search</button>

                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Employees ({{ $employees->total() }})</h2>

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Employee Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->employee_code }}</td>
                            <td>{{ $employee->full_name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->department->name }}</td>
                            <td>{{ $employee->designation->name }}</td>
                            <td>
                                <span class="badge badge-{{ $employee->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn">
                                        View
                                    </a>

                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-secondary">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                                        onsubmit="return confirm('Move this employee to trash?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn-danger" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $employees->links() }}
    </div>
@endsection