<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::firstOrCreate(
            ['name' => 'IT'],
            ['description' => 'Departemen Teknologi Informasi']
        );

        $user = User::updateOrCreate(
            ['email' => 'employee@hrisku.com'],
            [
                'name' => 'Budi Santoso',
                'password' => 'Employee123!',
                'role' => 'employee',
            ]
        );

        Employee::updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_number' => 'EMP001',
                'phone' => '081234567890',
                'gender' => 'male',
                'address' => 'Jakarta',
                'department_id' => $department->id,
                'position' => 'Staff IT',
                'hire_date' => '2026-01-01',
                'employment_status' => 'active',
            ]
        );
    }
}