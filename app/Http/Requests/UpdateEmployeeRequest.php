<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin_hr';
    }

    public function rules(): array
    {
        // Ambil employee dari route parameter
        $employee = $this->route('employee');

        return [
            'name'              => ['required', 'string', 'max:255'],
            'email'             => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($employee->user_id),
            ],
            'employee_number'   => [
                'required', 'string', 'max:50',
                Rule::unique('employees', 'employee_number')->ignore($employee->id),
            ],
            'phone'             => ['nullable', 'string', 'max:20'],
            'gender'            => ['nullable', 'in:male,female'],
            'address'           => ['nullable', 'string', 'max:1000'],
            'department_id'     => ['nullable', 'integer', 'exists:departments,id'],
            'position'          => ['required', 'string', 'max:255'],
            'hire_date'         => ['required', 'date'],
            'employment_status' => ['required', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'            => 'Nama lengkap wajib diisi.',
            'email.required'           => 'Email wajib diisi.',
            'email.email'              => 'Format email tidak valid.',
            'email.unique'             => 'Email sudah digunakan.',
            'employee_number.required' => 'Nomor induk karyawan wajib diisi.',
            'employee_number.unique'   => 'Nomor induk karyawan sudah digunakan.',
            'position.required'        => 'Jabatan wajib diisi.',
            'hire_date.required'       => 'Tanggal masuk kerja wajib diisi.',
            'hire_date.date'           => 'Format tanggal masuk tidak valid.',
            'employment_status.required' => 'Status karyawan wajib diisi.',
            'employment_status.in'     => 'Status karyawan tidak valid.',
            'gender.in'                => 'Jenis kelamin tidak valid.',
            'department_id.exists'     => 'Departemen tidak ditemukan.',
        ];
    }
}
