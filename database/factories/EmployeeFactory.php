<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_code' => fake()->unique()->bothify('EMP-#####'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('+92-3##-#######'),

            'department_id' => fn() =>
                Department::query()->inRandomOrder()->value('id')
                ?? Department::factory()->create()->id,

            'designation_id' => function (array $attributes) {
                $designationId = Designation::query()
                    ->where('department_id', $attributes['department_id'])
                    ->inRandomOrder()
                    ->value('id');

                return $designationId
                    ?? Designation::factory()->create([
                        'department_id' => $attributes['department_id'],
                    ])->id;
            },

            'date_of_joining' => fake()->dateTimeBetween('-8 years', 'now')
                ->format('Y-m-d'),

            'employment_type' => fake()->randomElement([
                'permanent',
                'contract',
                'part_time',
            ]),

            'salary' => fake()->randomFloat(2, 35000, 250000),

            'status' => fake()->randomElement([
                'active',
                'inactive',
                'on_leave',
            ]),

            'address' => fake()->address(),
        ];
    }
}