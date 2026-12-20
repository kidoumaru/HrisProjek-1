<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'employee';
    }

    public function rules(): array
    {
        return [
            'leave_type' => ['required', 'in:tahunan,sakit,pribadi'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'reason'     => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type.required'       => 'Jenis cuti wajib dipilih.',
            'leave_type.in'             => 'Jenis cuti tidak valid.',
            'start_date.required'       => 'Tanggal mulai wajib diisi.',
            'start_date.date'           => 'Format tanggal mulai tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'end_date.required'         => 'Tanggal selesai wajib diisi.',
            'end_date.date'             => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal'   => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.required'           => 'Alasan pengajuan wajib diisi.',
            'reason.max'                => 'Alasan maksimal 1000 karakter.',
        ];
    }
}
