<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validEmployeeData(): array
    {
        $department = Department::factory()->create();

        $designation = Designation::factory()->create([
            'department_id' => $department->id,
        ]);

        return [
            'first_name' => 'Pervaiz',
            'last_name' => 'Ahmed',
            'email' => fake()->unique()->safeEmail(),
            'phone' => '03001234567',
            'department_id' => $department->id,
            'designation_id' => $designation->id,
            'date_of_joining' => '2025-01-15',
            'employment_type' => 'permanent',
            'salary' => 75000,
            'status' => 'active',
            'address' => 'Karachi, Pakistan',
        ];
    }

    public function test_employee_listing_displays_records(): void
    {
        $employee = Employee::factory()->create();

        $this->get(route('employees.index'))
            ->assertOk()
            ->assertSee($employee->email);
    }

    public function test_employee_can_be_created(): void
    {
        $data = $this->validEmployeeData();

        $this->post(route('employees.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('employees', [
            'email' => $data['email'],
            'first_name' => 'Pervaiz',
        ]);
    }

    public function test_employee_details_can_be_viewed(): void
    {
        $employee = Employee::factory()->create();

        $this->get(route('employees.show', $employee))
            ->assertOk()
            ->assertSee($employee->email);
    }

    public function test_employee_can_be_updated(): void
    {
        $employee = Employee::factory()->create();

        $data = $this->validEmployeeData();

        $this->put(route('employees.update', $employee), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'first_name' => 'Pervaiz',
            'email' => $data['email'],
        ]);
    }

    public function test_employee_can_be_soft_deleted_and_restored(): void
    {
        $employee = Employee::factory()->create();

        $this->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertSoftDeleted('employees', [
            'id' => $employee->id,
        ]);

        $this->get(route('employees.trashed'))
            ->assertOk()
            ->assertSee($employee->email);

        $this->put(route('employees.restore', $employee->id))
            ->assertRedirect(route('employees.show', $employee));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'deleted_at' => null,
        ]);
    }

    public function test_employee_can_be_searched_by_name(): void
    {
        $employee = Employee::factory()->create([
            'first_name' => 'SearchablePerson',
        ]);

        Employee::factory()->create([
            'first_name' => 'DifferentPerson',
        ]);

        $this->get(route('employees.index', [
            'search' => 'SearchablePerson',
        ]))
            ->assertOk()
            ->assertSee($employee->email)
            ->assertDontSee('DifferentPerson');
    }

    public function test_employee_cannot_be_created_with_an_invalid_designation(): void
    {
        $department = Department::factory()->create();
        $anotherDepartment = Department::factory()->create();

        $designation = Designation::factory()->create([
            'department_id' => $anotherDepartment->id,
        ]);

        $data = $this->validEmployeeData();

        $data['department_id'] = $department->id;
        $data['designation_id'] = $designation->id;

        $this->post(route('employees.store'), $data)
            ->assertSessionHasErrors('designation_id');
    }
}