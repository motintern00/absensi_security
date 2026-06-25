<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::create([
            'name' => 'Security GPA',
            'code' => 'SEC-GPA',
        ]);

        $employees = [
            ['name' => 'Timot', 'code' => 'SEC-001'],
            ['name' => 'Timoty', 'code' => 'SEC-002'],
            ['name' => 'Timoti', 'code' => 'SEC-003'],
            ['name' => 'Timothy', 'code' => 'SEC-004'],
            ['name' => 'Timotot', 'code' => 'SEC-005'],
        ];

        foreach ($employees as $emp) {
            Employee::create([
                'name' => $emp['name'],
                'employee_code' => $emp['code'],
                'department_id' => $department->id,
                'is_active' => true,
            ]);
        }

        $shifts = [
            [
                'name' => 'Shift Pagi',
                'start_time' => '07:00:00',
                'end_time' => '14:00:00',
            ],
            [
                'name' => 'Shift Siang',
                'start_time' => '14:00:00',
                'end_time' => '21:00:00',
            ],
            [
                'name' => 'Shift Malam',
                'start_time' => '21:00:00',
                'end_time' => '04:00:00',
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::create([
                'name' => $shift['name'],
                'start_time' => $shift['start_time'],
                'end_time' => $shift['end_time'],
                'is_active' => true,
            ]);
        }
    }
}
