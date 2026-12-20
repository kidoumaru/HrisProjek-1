<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Support\HrisCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    // ─── Konstanta aturan bisnis ────────────────────────────────────────────
    private const CHECKIN_HOUR   = 8;   // 08:00
    private const CHECKOUT_HOUR  = 17;  // 17:00

    // ─── Shared: dapatkan employee yang sedang login ─────────────────────────
    private function getAuthEmployee(): Employee
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            abort(403, 'Akun Anda tidak terhubung dengan data karyawan.');
        }

        return $employee;
    }

    // ─── Employee: status absensi hari ini + form check-in/out ─────────────
    public function today(): Response
    {
        $employee  = $this->getAuthEmployee();
        $today     = Carbon::now('Asia/Jakarta')->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('attendance_date', $today)
            ->first();

        return Inertia::render('Employee/Attendance/Today', [
            'attendance' => $attendance,
            'today'      => $today,
        ]);
    }

    // ─── Employee: check-in ──────────────────────────────────────────────────
    public function checkIn(): RedirectResponse
    {
        $employee = $this->getAuthEmployee();
        $now      = Carbon::now('Asia/Jakarta');
        $today    = $now->toDateString();

        // Validasi: karyawan nonaktif
        if ($employee->employment_status !== 'active') {
            return back()->with('error', 'Karyawan nonaktif tidak dapat melakukan absensi.');
        }

        // Gunakan transaksi + lock untuk mencegah race condition absensi ganda
        try {
            DB::transaction(function () use ($employee, $now, $today) {
                // Lock row jika sudah ada, atau cek secara ekslusif
                $existing = Attendance::where('employee_id', $employee->id)
                    ->where('attendance_date', $today)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    throw new \RuntimeException('Anda sudah melakukan check-in hari ini.');
                }

                // Bangun cutoff dari tanggal yang sama dengan $now agar perbandingan
                // tidak dipengaruhi perbedaan tanggal server dengan tanggal absensi
                $cutoff = Carbon::createFromFormat(
                    'Y-m-d H:i:s',
                    $today . ' ' . sprintf('%02d:00:00', self::CHECKIN_HOUR),
                    'Asia/Jakarta'
                );
                $status = $now->lte($cutoff) ? 'hadir' : 'terlambat';

                Attendance::create([
                    'employee_id'     => $employee->id,
                    'attendance_date' => $today,
                    'check_in'        => $now->format('H:i:s'),
                    'check_out'       => null,
                    'status'          => $status,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        HrisCache::forgetAdminDashboardStats();

        return back()->with('success', 'Check-in berhasil.');
    }

    // ─── Employee: check-out ─────────────────────────────────────────────────
    public function checkOut(): RedirectResponse
    {
        $employee = $this->getAuthEmployee();
        $now      = Carbon::now('Asia/Jakarta');
        $today    = $now->toDateString();

        // Validasi: karyawan nonaktif
        if ($employee->employment_status !== 'active') {
            return back()->with('error', 'Karyawan nonaktif tidak dapat melakukan absensi.');
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('attendance_date', $today)
            ->first();

        // Validasi: belum check-in
        if (! $attendance) {
            return back()->with('error', 'Anda belum melakukan check-in hari ini.');
        }

        // Validasi: sudah check-out sebelumnya
        if ($attendance->check_out !== null) {
            return back()->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        $attendance->update(['check_out' => $now->format('H:i:s')]);
        HrisCache::forgetAdminDashboardStats();

        return back()->with('success', 'Check-out berhasil.');
    }

    // ─── Employee: riwayat absensi milik sendiri ─────────────────────────────
    public function history(Request $request): Response
    {
        $employee = $this->getAuthEmployee();
        $filters  = $request->only(['date_from', 'date_to', 'status']);

        $query = Attendance::where('employee_id', $employee->id)
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->where('attendance_date', '>=', $v))
            ->when($filters['date_to']   ?? null, fn ($q, $v) => $q->where('attendance_date', '<=', $v))
            ->when(
                isset($filters['status']) && $filters['status'] !== '',
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->orderBy('attendance_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Employee/Attendance/History', [
            'attendances' => $query,
            'filters'     => $filters,
        ]);
    }

    // ─── Admin HR: seluruh data absensi ──────────────────────────────────────
    public function index(Request $request): Response
    {
        $filters = $request->only(['date_from', 'date_to', 'search', 'department_id', 'status']);

        $attendances = Attendance::with([
                'employee:id,user_id,department_id,employee_number',
                'employee.user:id,name',
                'employee.department:id,name',
            ])
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->where('attendance_date', '>=', $v))
            ->when($filters['date_to']   ?? null, fn ($q, $v) => $q->where('attendance_date', '<=', $v))
            ->when(
                isset($filters['status']) && $filters['status'] !== '',
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->when($filters['department_id'] ?? null, function ($q, $deptId) {
                $q->whereHas('employee', fn ($eq) => $eq->where('department_id', $deptId));
            })
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->whereHas('employee', function ($eq) use ($search) {
                    $eq->where('employee_number', 'ilike', "%{$search}%")
                       ->orWhereHas('user', fn ($uq) => $uq->where('name', 'ilike', "%{$search}%"));
                });
            })
            ->orderBy('attendance_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        $departments = HrisCache::departmentsSelect();

        return Inertia::render('Admin/Attendances/Index', [
            'attendances' => $attendances,
            'departments' => $departments,
            'filters'     => $filters,
        ]);
    }
}
