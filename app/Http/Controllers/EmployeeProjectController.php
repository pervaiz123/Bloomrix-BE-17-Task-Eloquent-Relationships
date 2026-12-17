<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeProjectController extends Controller
{
    public function store(Request $request, Employee $employee): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'assigned_date' => ['required', 'date'],
            'project_role' => ['required', 'string', 'max:100'],
            'assignment_status' => ['required', 'string', 'max:30'],
        ]);

        if ($employee->projects()->whereKey($data['project_id'])->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'project_id' => 'This employee is already assigned to this project.',
                ]);
        }

        $employee->projects()->attach($data['project_id'], [
            'assigned_date' => $data['assigned_date'],
            'project_role' => $data['project_role'],
            'assignment_status' => $data['assignment_status'],
        ]);

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Project assigned successfully.');
    }

    public function destroy(Employee $employee, Project $project): RedirectResponse
    {
        if (!$employee->projects()->whereKey($project->getKey())->exists()) {
            abort(404);
        }

        $employee->projects()->detach($project->getKey());

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Project assignment removed successfully.');
    }
}
