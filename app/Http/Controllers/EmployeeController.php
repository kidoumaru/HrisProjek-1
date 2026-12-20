<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Support\HrisCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function index(): Response
    {
        $filters = request()->only(['search', 'department_id', 'employment_status']);

        $employees = Employee::with(['user:id,name,email', 'department:id,name'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('employee_number', 'ilike', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'ilike', "%{$search}%"));
                });
            })
            ->when($filters['department_id'] ?? null, function ($query, $deptId) {
                $query->where('department_id', $deptId);
            })
            ->when(isset($filters['employment_status']) && $filters['employment_status'] !== '', function ($query) use ($filters) {
                $query->where('employment_status', $filters['employment_status']);
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $departments = HrisCache::departmentsSelect();

        return Inertia::render('Admin/Employees/Index', [
            'employees'   => $employees,
            'departments' => $departments,
            'filters'     => $filters,
        ]);
    }

    public function create(): Response
    {
        $departments = HrisCache::departmentsSelect();

        return Inertia::render('Admin/Employees/Create', [
            'departments' => $departments,
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'employee',
            ]);

            Employee::create([
                'user_id'           => $user->id,
                'employee_number'   => $validated['employee_number'],
                'phone'             => $validated['phone'] ?? null,
                'gender'            => $validated['gender'] ?? null,
                'address'           => $validated['address'] ?? null,
                'department_id'     => $validated['department_id'] ?? null,
                'position'          => $validated['position'],
                'hire_date'         => $validated['hire_date'],
                'employment_status' => $validated['employment_status'],
            ]);
        });

        HrisCache::forgetAdminDashboardStats();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee): Response
    {
        $employee->load(['user', 'department']);

        return Inertia::render('Admin/Employees/Show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee): Response
    {
        $employee->load(['user', 'department']);
        $departments = HrisCache::departmentsSelect();

        return Inertia::render('Admin/Employees/Edit', [
            'employee'    => $employee,
            'departments' => $departments,
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $employee) {
            // Update data user (nama dan email saja, role tidak diizinkan berubah)
            $employee->user->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
            ]);

            // Update data employee
            $employee->update([
                'employee_number'   => $validated['employee_number'],
                'phone'             => $validated['phone'] ?? null,
                'gender'            => $validated['gender'] ?? null,
                'address'           => $validated['address'] ?? null,
                'department_id'     => $validated['department_id'] ?? null,
                'position'          => $validated['position'],
                'hire_date'         => $validated['hire_date'],
                'employment_status' => $validated['employment_status'],
            ]);
        });

        HrisCache::forgetAdminDashboardStats();

        return redirect()->route('admin.employees.show', $employee->id)
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function toggleStatus(Employee $employee): RedirectResponse
    {
        $newStatus = $employee->employment_status === 'active' ? 'inactive' : 'active';
        $employee->update(['employment_status' => $newStatus]);
        HrisCache::forgetAdminDashboardStats();

        $label = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()
            ->with('success', "Karyawan berhasil {$label}.");
    }
}
