<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Support\HrisCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HrisModulesTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin HR',
            'email' => 'admin@hrisku.test',
            'password' => Hash::make('password123'),
            'role' => 'admin_hr',
        ]);
    }

    private function createEmployee(string $email = 'emp@hrisku.test', string $number = 'EMP001', ?int $deptId = null): array
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'employee',
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_number' => $number,
            'department_id' => $deptId,
            'position' => 'Staff IT',
            'hire_date' => '2025-01-10',
            'employment_status' => 'active',
        ]);

        return [$user, $employee];
    }

    public function test_auth_and_role_middleware_work(): void
    {
        $admin = $this->createAdmin();
        [$empUser] = $this->createEmployee();

        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/employee/dashboard')->assertStatus(403);

        $this->actingAs($empUser)->get('/employee/dashboard')->assertStatus(200);
        $this->actingAs($empUser)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_departments_crud_and_cache_invalidation(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post('/admin/departments', [
                'name' => 'Engineering',
                'description' => 'Tim Teknis',
            ])
            ->assertRedirect('/admin/departments');

        $dept = Department::where('name', 'Engineering')->firstOrFail();
        $this->assertCount(1, HrisCache::departmentsSelect());

        $this->actingAs($admin)
            ->put("/admin/departments/{$dept->id}", [
                'name' => 'Technology',
                'description' => 'Updated',
            ])
            ->assertRedirect('/admin/departments');

        $this->assertEquals('Technology', HrisCache::departmentsSelect()->first()->name);

        $this->actingAs($admin)
            ->delete("/admin/departments/{$dept->id}")
            ->assertRedirect('/admin/departments');

        $this->assertCount(0, HrisCache::departmentsSelect());
    }

    public function test_employees_crud_and_dashboard_stats_cache_invalidation(): void
    {
        $admin = $this->createAdmin();
        $dept = Department::create(['name' => 'HRD', 'description' => 'Human Resources']);

        // Prime cache with 0 employees
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);

        $this->actingAs($admin)
            ->post('/admin/employees', [
                'name' => 'Siti Aminah',
                'email' => 'siti@hrisku.test',
                'password' => 'password123',
                'employee_number' => 'EMP100',
                'department_id' => $dept->id,
                'position' => 'HR Staff',
                'hire_date' => '2025-02-01',
                'employment_status' => 'active',
            ])
            ->assertRedirect('/admin/employees');

        $emp = Employee::where('employee_number', 'EMP100')->firstOrFail();

        $this->actingAs($admin)->get('/admin/employees')->assertStatus(200);
        $this->actingAs($admin)->get("/admin/employees/{$emp->id}")->assertStatus(200);
        $this->actingAs($admin)->get("/admin/employees/{$emp->id}/edit")->assertStatus(200);

        $this->actingAs($admin)
            ->put("/admin/employees/{$emp->id}", [
                'name' => 'Siti Aminah Updated',
                'email' => 'siti@hrisku.test',
                'employee_number' => 'EMP100',
                'department_id' => $dept->id,
                'position' => 'Senior HR',
                'hire_date' => '2025-02-01',
                'employment_status' => 'active',
            ])
            ->assertRedirect("/admin/employees/{$emp->id}");

        $this->actingAs($admin)
            ->patch("/admin/employees/{$emp->id}/toggle-status")
            ->assertRedirect();

        $this->assertEquals('inactive', $emp->fresh()->employment_status);
    }

    public function test_attendance_checkin_checkout_and_history(): void
    {
        // Pastikan absensi bisa dilakukan setiap hari termasuk akhir pekan (Minggu 07:45 WIB)
        Carbon::setTestNow(Carbon::create(2026, 12, 20, 7, 45, 0, 'Asia/Jakarta'));

        $admin = $this->createAdmin();
        [$empUser, $employee] = $this->createEmployee();

        $this->actingAs($empUser)->get('/employee/attendance')->assertStatus(200);
        $this->actingAs($empUser)->post('/employee/attendance/check-in')->assertSessionHas('success');

        // Normalisasi format tanggal di SQLite :memory: agar setara kolom DATE PostgreSQL untuk uji check-out
        \Illuminate\Support\Facades\DB::table('attendances')
            ->where('employee_id', $employee->id)
            ->update(['attendance_date' => '2026-12-20']);

        $this->actingAs($empUser)->post('/employee/attendance/check-out')->assertSessionHas('success');
        $this->actingAs($empUser)->get('/employee/attendance/history')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/attendances')->assertStatus(200);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'hadir',
        ]);

        Carbon::setTestNow();
    }

    public function test_leave_request_workflow(): void
    {
        $admin = $this->createAdmin();
        [$empUser, $employee] = $this->createEmployee();

        $this->actingAs($empUser)->get('/employee/leave/create')->assertStatus(200);

        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $this->actingAs($empUser)
            ->post('/employee/leave', [
                'leave_type' => 'tahunan',
                'start_date' => $today,
                'end_date' => $today,
                'reason' => 'Keperluan keluarga',
            ])
            ->assertRedirect('/employee/leave');

        $lr = LeaveRequest::where('employee_id', $employee->id)->firstOrFail();

        $this->actingAs($empUser)->get('/employee/leave')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/leave-requests')->assertStatus(200);

        $this->actingAs($admin)
            ->patch("/admin/leave-requests/{$lr->id}/approve")
            ->assertSessionHas('success');

        $this->assertEquals('approved', $lr->fresh()->status);
    }
}

