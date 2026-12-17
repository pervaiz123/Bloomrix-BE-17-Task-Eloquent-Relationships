<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Database\Seeder;

class EmployeeDocumentSeeder extends Seeder
{
    public function run(): void
    {
        Employee::query()->each(function (Employee $employee): void {
            EmployeeDocument::factory()
                ->count(2)
                ->create([
                    'employee_id' => $employee->id,
                ]);
        });
    }
}