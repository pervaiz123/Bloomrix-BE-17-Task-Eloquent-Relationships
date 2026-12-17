<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignationCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeDepartment(): Department
    {
        return Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
            'description' => 'Engineering department.',
        ]);
    }

    private function makeDesignation(Department $department): Designation
    {
        return Designation::create([
            'department_id' => $department->id,
            'name' => 'Software Developer',
            'code' => 'SD',
            'description' => 'Software development role.',
        ]);
    }

    public function test_designation_pages_load_successfully(): void
    {
        $department = $this->makeDepartment();
        $designation = $this->makeDesignation($department);

        $this->get(route('designations.index'))
            ->assertOk()
            ->assertSee('Software Developer');

        $this->get(route('designations.create'))
            ->assertOk();

        $this->get(route('designations.show', $designation))
            ->assertOk()
            ->assertSee('Software Developer');

        $this->get(route('designations.edit', $designation))
            ->assertOk();
    }

    public function test_designation_can_be_created(): void
    {
        $department = $this->makeDepartment();

        $data = [
            'department_id' => $department->id,
            'name' => 'Project Manager',
            'code' => 'PM',
            'description' => 'Project management role.',
        ];

        $this->post(route('designations.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('designations', [
            'department_id' => $department->id,
            'name' => 'Project Manager',
            'code' => 'PM',
        ]);
    }

    public function test_designation_can_be_updated(): void
    {
        $department = $this->makeDepartment();
        $designation = $this->makeDesignation($department);

        $this->put(route('designations.update', $designation), [
            'department_id' => $department->id,
            'name' => 'Senior Developer',
            'code' => 'SDEV',
            'description' => 'Senior software development role.',
        ])->assertRedirect(route('designations.show', $designation));

        $this->assertDatabaseHas('designations', [
            'id' => $designation->id,
            'name' => 'Senior Developer',
            'code' => 'SDEV',
        ]);
    }

    public function test_designation_cannot_be_deleted_while_employees_are_linked(): void
    {
        $department = $this->makeDepartment();
        $designation = $this->makeDesignation($department);

        $employee = Employee::create([
            'first_name' => 'Test',
            'last_name' => 'Employee',
            'email' => fake()->unique()->safeEmail(),
            'department_id' => $department->id,
            'designation_id' => $designation->id,
            'date_of_joining' => '2025-01-15',
            'employment_type' => 'permanent',
            'salary' => 75000,
            'status' => 'active',
        ]);

        $employee->delete();

        $this->from(route('designations.index'))
            ->delete(route('designations.destroy', $designation))
            ->assertRedirect(route('designations.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('designations', [
            'id' => $designation->id,
        ]);
    }

    public function test_unused_designation_can_be_deleted(): void
    {
        $department = $this->makeDepartment();
        $designation = $this->makeDesignation($department);

        $this->delete(route('designations.destroy', $designation))
            ->assertRedirect(route('designations.index'));

        $this->assertDatabaseMissing('designations', [
            'id' => $designation->id,
        ]);
    }
}