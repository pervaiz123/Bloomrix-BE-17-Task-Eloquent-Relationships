<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentCrudTest extends TestCase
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

    public function test_department_pages_load_successfully(): void
    {
        $department = $this->makeDepartment();

        $this->get(route('departments.index'))
            ->assertOk()
            ->assertSee('Engineering');

        $this->get(route('departments.create'))
            ->assertOk();

        $this->get(route('departments.show', $department))
            ->assertOk()
            ->assertSee('Engineering');

        $this->get(route('departments.edit', $department))
            ->assertOk();
    }

    public function test_department_can_be_created(): void
    {
        $data = [
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'Human resources department.',
        ];

        $this->post(route('departments.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('departments', [
            'name' => 'Human Resources',
            'code' => 'HR',
        ]);
    }

    public function test_department_can_be_updated(): void
    {
        $department = $this->makeDepartment();

        $this->put(route('departments.update', $department), [
            'name' => 'Software Engineering',
            'code' => 'SE',
            'description' => 'Software engineering department.',
        ])->assertRedirect(route('departments.show', $department));

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Software Engineering',
            'code' => 'SE',
        ]);
    }

    public function test_department_cannot_be_deleted_when_designations_exist(): void
    {
        $department = $this->makeDepartment();

        Designation::create([
            'department_id' => $department->id,
            'name' => 'Software Developer',
            'code' => 'SD',
            'description' => 'Software development role.',
        ]);

        $this->from(route('departments.index'))
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
        ]);
    }

    public function test_unused_department_can_be_deleted(): void
    {
        $department = $this->makeDepartment();

        $this->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', [
            'id' => $department->id,
        ]);
    }
}