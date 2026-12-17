@extends('layouts.app')

@section('title', 'Designations')

@section('content')
    <div class="card">
        <div class="actions">
            <h1>Designations</h1>
            <a href="{{ route('designations.create') }}" class="btn">Create Designation</a>
        </div>

        <p>Manage job designations within each department.</p>

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Employees</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($designations as $designation)
                        <tr>
                            <td>{{ $designation->name }}</td>
                            <td>{{ $designation->code }}</td>
                            <td>{{ $designation->department->name }}</td>
                            <td>{{ $designation->employees_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('designations.show', $designation) }}" class="btn">View</a>
                                    <a href="{{ route('designations.edit', $designation) }}" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('designations.destroy', $designation) }}"
                                        onsubmit="return confirm('Delete this designation?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No designations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $designations->links() }}
    </div>
@endsection
