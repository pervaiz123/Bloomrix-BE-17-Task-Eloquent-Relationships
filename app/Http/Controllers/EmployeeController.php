<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->with(['department', 'designation'])
            ->search($request->input('search'))
            ->when(
                $request->filled('department_id'),
                fn(Builder $query) => $query->where(
                    'department_id',
                    $request->integer('department_id')
                )
            )
            ->when(
                $request->filled('status'),
                fn(Builder $query) => $query->where(
                    'status',
                    $request->input('status')
                )
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = Employee::create(
            $this->validatedEmployeeData($request)
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): View
    {
        $employee->load([
            'department',
            'designation',
            'documents',
            'projects',
        ]);

        $availableProjects = Project::query()
            ->whereDoesntHave('employees', function (Builder $query) use ($employee) {
                $query->whereKey($employee->getKey());
            })
            ->orderBy('name')
            ->get();

        return view('employees.show', compact('employee', 'availableProjects'));
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
        ]);
    }

    public function update(
        Request $request,
        Employee $employee
    ): RedirectResponse {
        $employee->update(
            $this->validatedEmployeeData($request, $employee)
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee moved to trash successfully.');
    }

    public function trashed(): View
    {
        $employees = Employee::onlyTrashed()
            ->with(['department', 'designation'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('employees.trashed', compact('employees'));
    }

    public function restore(int $id): RedirectResponse
    {
        $employee = Employee::onlyTrashed()->findOrFail($id);

        $employee->restore();

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee restored successfully.');
    }

    private function validatedEmployeeData(
        Request $request,
        ?Employee $employee = null
    ): array {
        $emailRule = Rule::unique('employees', 'email');

        if ($employee !== null) {
            $emailRule->ignore($employee->getKey());
        }

        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', $emailRule],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'designation_id' => [
                'required',
                'integer',
                Rule::exists('designations', 'id')
                    ->where(fn($query) => $query->where(
                        'department_id',
                        $request->input('department_id')
                    )),
            ],
            'date_of_joining' => ['required', 'date'],
            'employment_type' => ['required', Rule::in(['permanent', 'contract', 'part_time'])],
            'salary' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
            'address' => ['nullable', 'string'],
        ]);
    }
}
