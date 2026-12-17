<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EmployeeProjectRelationshipTest extends TestCase
{
    use RefreshDatabase;

    private function createEmployee(): Employee
    {
        $department = Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
            'description' => 'Engineering department.',
        ]);

        $designation = Designation::create([
            'department_id' => $department->id,
            'name' => 'Software Developer',
            'code' => 'SD',
            'description' => 'Software development role.',
        ]);

        return Employee::create([
            'first_name' => 'Test',
            'last_name' => 'Employee',
            'email' => 'test.employee@example.com',
            'department_id' => $department->id,
            'designation_id' => $designation->id,
            'date_of_joining' => '2025-01-15',
            'employment_type' => 'permanent',
            'salary' => 75000,
            'status' => 'active',
        ]);
    }

    private function createProject(): Project
    {
        return Project::create([
            'name' => 'Employee Portal',
            'description' => 'Internal employee portal.',
        ]);
    }

    public function test_projects_can_be_created_and_listed(): void
    {
        $this->get(route('projects.index'))->assertOk();

        $this->post(route('projects.store'), [
            'name' => 'Customer Portal',
            'description' => 'Customer-facing portal.',
        ])->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'name' => 'Customer Portal',
            'description' => 'Customer-facing portal.',
        ]);
    }

    public function test_employee_can_be_assigned_to_a_project_with_pivot_fields(): void
    {
        $employee = $this->createEmployee();
        $project = $this->createProject();

        $this->post(route('employees.projects.store', $employee), [
            'project_id' => $project->id,
            'assigned_date' => '2026-12-17',
            'project_role' => 'Developer',
            'assignment_status' => 'assigned',
        ])->assertRedirect(route('employees.show', $employee));

        $this->assertDatabaseHas('employee_project', [
            'employee_id' => $employee->id,
            'project_id' => $project->id,
            'assigned_date' => '2026-12-17',
            'project_role' => 'Developer',
            'assignment_status' => 'assigned',
        ]);
    }

    public function test_duplicate_project_assignment_is_rejected(): void
    {
        $employee = $this->createEmployee();
        $project = $this->createProject();

        $employee->projects()->attach($project->id, [
            'assigned_date' => '2026-12-17',
            'project_role' => 'Developer',
            'assignment_status' => 'assigned',
        ]);

        $this->from(route('employees.show', $employee))
            ->post(route('employees.projects.store', $employee), [
                'project_id' => $project->id,
                'assigned_date' => '2026-12-18',
                'project_role' => 'Tester',
                'assignment_status' => 'assigned',
            ])
            ->assertRedirect(route('employees.show', $employee))
            ->assertSessionHasErrors('project_id');

        $this->assertDatabaseCount('employee_project', 1);
    }

    public function test_employee_can_remove_a_project_assignment(): void
    {
        $employee = $this->createEmployee();
        $project = $this->createProject();

        $employee->projects()->attach($project->id, [
            'assigned_date' => '2026-12-17',
            'project_role' => 'Developer',
            'assignment_status' => 'assigned',
        ]);

        $this->delete(route('employees.projects.destroy', [$employee, $project]))
            ->assertRedirect(route('employees.show', $employee));

        $this->assertDatabaseMissing('employee_project', [
            'employee_id' => $employee->id,
            'project_id' => $project->id,
        ]);
    }

    public function test_employee_details_display_department_designation_and_project_assignment(): void
    {
        $employee = $this->createEmployee();
        $project = $this->createProject();

        $employee->projects()->attach($project->id, [
            'assigned_date' => '2026-12-17',
            'project_role' => 'Developer',
            'assignment_status' => 'in_progress',
        ]);

        $this->get(route('employees.show', $employee))
            ->assertOk()
            ->assertSee('Engineering')
            ->assertSee('Software Developer')
            ->assertSee('Employee Portal')
            ->assertSee('Developer')
            ->assertSee('in_progress');
    }

    public function test_department_details_display_all_employees_and_designations(): void
    {
        $employee = $this->createEmployee();

        $this->get(route('departments.show', $employee->department))
            ->assertOk()
            ->assertSee('Test Employee')
            ->assertSee('Software Developer');
    }

    public function test_eager_loading_reduces_employee_department_and_designation_queries(): void
    {
        $department = Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
            'description' => 'Engineering department.',
        ]);

        $designation = Designation::create([
            'department_id' => $department->id,
            'name' => 'Software Developer',
            'code' => 'SD',
            'description' => 'Software development role.',
        ]);

        foreach (range(1, 3) as $number) {
            Employee::create([
                'first_name' => 'Employee',
                'last_name' => (string) $number,
                'email' => "employee{$number}@example.com",
                'department_id' => $department->id,
                'designation_id' => $designation->id,
                'date_of_joining' => '2025-01-15',
                'employment_type' => 'permanent',
                'salary' => 75000,
                'status' => 'active',
            ]);
        }

        $connection = DB::connection();
        $connection->flushQueryLog();
        $connection->enableQueryLog();

        $lazyEmployees = Employee::query()->get();

        foreach ($lazyEmployees as $employee) {
            $employee->department->name;
            $employee->designation->name;
        }

        $lazyQueryCount = count($connection->getQueryLog());

        $connection->flushQueryLog();

        $eagerEmployees = Employee::query()
            ->with(['department', 'designation'])
            ->get();

        foreach ($eagerEmployees as $employee) {
            $employee->department->name;
            $employee->designation->name;
        }

        $eagerQueryCount = count($connection->getQueryLog());
        $connection->disableQueryLog();

        $this->assertSame(7, $lazyQueryCount);
        $this->assertSame(3, $eagerQueryCount);
        $this->assertGreaterThan($eagerQueryCount, $lazyQueryCount);
    }
}
