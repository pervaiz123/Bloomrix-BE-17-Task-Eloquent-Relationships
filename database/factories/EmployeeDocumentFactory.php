<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => fn() =>
                Employee::query()->inRandomOrder()->value('id')
                ?? Employee::factory()->create()->id,

            'document_type' => fake()->randomElement([
                'Resume',
                'CNIC',
                'Employment Contract',
                'Certificate',
                'Experience Letter',
            ]),

            'document_number' => fake()->optional()->bothify('DOC-########'),
            'file_name' => fake()->word() . '.pdf',
            'file_path' => 'documents/sample/' . fake()->uuid() . '.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(20000, 5000000),
        ];
    }
}