<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => fn() =>
                Department::query()->inRandomOrder()->value('id')
                ?? Department::factory()->create()->id,

            'name' => fake()->unique()->jobTitle(),
            'code' => fake()->unique()->bothify('DSG-####'),
            'description' => fake()->sentence(),
        ];
    }
}