<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            ['department' => 'IT', 'code' => 'IT-SWE', 'name' => 'Software Engineer'],
            ['department' => 'IT', 'code' => 'IT-SUP', 'name' => 'IT Support Specialist'],

            ['department' => 'HR', 'code' => 'HR-OFF', 'name' => 'HR Officer'],
            ['department' => 'HR', 'code' => 'HR-TAL', 'name' => 'Talent Acquisition Specialist'],

            ['department' => 'FIN', 'code' => 'FIN-ACC', 'name' => 'Accountant'],
            ['department' => 'FIN', 'code' => 'FIN-MGR', 'name' => 'Finance Manager'],

            ['department' => 'OPS', 'code' => 'OPS-OFF', 'name' => 'Operations Officer'],
            ['department' => 'OPS', 'code' => 'OPS-MGR', 'name' => 'Operations Manager'],

            ['department' => 'SALES', 'code' => 'SAL-EXE', 'name' => 'Sales Executive'],
            ['department' => 'SALES', 'code' => 'SAL-MGR', 'name' => 'Sales Manager'],
        ];

        foreach ($designations as $data) {
            $department = Department::where('code', $data['department'])->firstOrFail();

            Designation::updateOrCreate(
                ['code' => $data['code']],
                [
                    'department_id' => $department->id,
                    'name' => $data['name'],
                    'description' => $data['name'] . ' designation.',
                ]
            );
        }
    }
}