@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
    <div class="card">
        <h1>Employee Details</h1>

        <div class="actions">
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('employees.edit', $employee) }}" class="btn">Edit Employee</a>

            <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                onsubmit="return confirm('Move this employee to trash?')">
                @csrf
                @method('DELETE')
                <button class="btn-danger" type="submit">Delete Employee</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2>{{ $employee->full_name }}</h2>

        <table>
            <tr><th>Employee Code</th><td>{{ $employee->employee_code }}</td></tr>
            <tr><th>Email</th><td>{{ $employee->email }}</td></tr>
            <tr><th>Phone</th><td>{{ $employee->phone ?? 'Not provided' }}</td></tr>
            <tr><th>Department</th><td>{{ $employee->department->name }}</td></tr>
            <tr><th>Designation</th><td>{{ $employee->designation->name }}</td></tr>
            <tr><th>Joining Date</th><td>{{ $employee->date_of_joining->format('d M Y') }}</td></tr>
            <tr><th>Employment Type</th><td>{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</td></tr>
            <tr><th>Salary</th><td>Rs. {{ number_format((float) $employee->salary, 2) }}</td></tr>
            <tr><th>Status</th><td>{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</td></tr>
            <tr><th>Address</th><td>{{ $employee->address ?? 'Not provided' }}</td></tr>
        </table>
    </div>

    <div class="card">
        <h2>Project Assignments</h2>

        <form method="POST" action="{{ route('employees.projects.store', $employee) }}">
            @csrf

            <label for="project_id">Project</label>
            <select id="project_id" name="project_id" required>
                <option value="">Select project</option>
                @foreach ($availableProjects as $project)
                    <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
            @error('project_id')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="assigned_date">Assigned Date</label>
            <input type="date" id="assigned_date" name="assigned_date"
                value="{{ old('assigned_date', now()->toDateString()) }}" required>
            @error('assigned_date')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="project_role">Project Role</label>
            <input type="text" id="project_role" name="project_role" value="{{ old('project_role') }}"
                maxlength="100" required>
            @error('project_role')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="assignment_status">Assignment Status</label>
            <input type="text" id="assignment_status" name="assignment_status"
                value="{{ old('assignment_status', 'assigned') }}" maxlength="30" required>
            @error('assignment_status')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="actions" style="margin-top:20px">
                <button type="submit" @disabled($availableProjects->isEmpty())>Assign Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Manage Projects</a>
            </div>
            @if ($availableProjects->isEmpty())
                <p>No unassigned projects are available. Create a project before assigning one.</p>
            @endif
        </form>
    </div>

    <div class="card">
        <h2>Assigned Projects ({{ $employee->projects->count() }})</h2>

        <table>
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Assigned Date</th>
                    <th>Project Role</th>
                    <th>Assignment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employee->projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($project->pivot->assigned_date)->format('d M Y') }}</td>
                        <td>{{ $project->pivot->project_role }}</td>
                        <td>{{ $project->pivot->assignment_status }}</td>
                        <td>
                            <form method="POST"
                                action="{{ route('employees.projects.destroy', [$employee, $project]) }}"
                                onsubmit="return confirm('Remove this project assignment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No projects assigned.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Employee Documents</h2>

        <table>
            <thead>
                <tr>
                    <th>Document Type</th>
                    <th>Document Number</th>
                    <th>File Name</th>
                    <th>File Size</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employee->documents as $document)
                    <tr>
                        <td>{{ $document->document_type }}</td>
                        <td>{{ $document->document_number ?? 'N/A' }}</td>
                        <td>{{ $document->file_name }}</td>
                        <td>{{ $document->file_size ? number_format($document->file_size / 1024, 2) . ' KB' : 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No documents found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
