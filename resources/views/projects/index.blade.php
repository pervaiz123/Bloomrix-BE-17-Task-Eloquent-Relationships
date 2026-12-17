@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="card">
        <h1>Projects</h1>

        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            <label for="name">Project Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="150" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="actions" style="margin-top:20px">
                <button type="submit">Create Project</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Projects ({{ $projects->count() }})</h2>

        <table>
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Description</th>
                    <th>Assigned Employees</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ $project->description ?? 'Not provided' }}</td>
                        <td>{{ $project->employees_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
