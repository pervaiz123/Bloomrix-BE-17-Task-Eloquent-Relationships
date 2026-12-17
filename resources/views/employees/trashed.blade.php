@extends('layouts.app')

@section('title', 'Deleted Employees')

@section('content')
    <div class="card">
        <h1>Deleted Employees</h1>

        <p>Restore employees that were previously soft deleted.</p>

        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            Back to Employees
        </a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Employee Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Deleted At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_code }}</td>
                        <td>{{ $employee->full_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->department->name }}</td>
                        <td>{{ $employee->deleted_at->format('d M Y H:i') }}</td>
                        <td>
                            <form method="POST" action="{{ route('employees.restore', $employee->id) }}">
                                @csrf
                                @method('PUT')

                                <button class="btn-success" type="submit">
                                    Restore
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No deleted employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $employees->links() }}
    </div>
@endsection