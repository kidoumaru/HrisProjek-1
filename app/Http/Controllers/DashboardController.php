<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Support\HrisCache;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    // ─── Admin HR Dashboard ───────────────────────────────────────────────────
    public function admin(): Response
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $stats = HrisCache::adminDashboardStats($today, function () use ($today) {
            // Gabungkan hitung aktif & nonaktif dalam satu query agregasi
            $employeeCounts = Employee::selectRaw('employment_status, COUNT(*) as total')
                ->groupBy('employment_status')
                ->pluck('total', 'employment_status');

            $totalActive   = (int) ($employeeCounts['active'] ?? 0);
            $totalInactive = (int) ($employeeCounts['inactive'] ?? 0);
            $totalDepts    = Department::count();

            // Hitung absensi hari ini langsung di SQL tanpa memuat semua baris ke memori
            $attendanceCounts = Attendance::where('attendance_date', $today)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $hadirCount        = (int) ($attendanceCounts['hadir'] ?? 0);
            $terlambatCount    = (int) ($attendanceCounts['terlambat'] ?? 0);
            $checkedInCount    = $hadirCount + $terlambatCount;
            $belumCheckinCount = max(0, $totalActive - $checkedInCount);

            $cutiPending = LeaveRequest::where('status', 'pending')->count();

            return [
                'total_active'      => $totalActive,
                'total_inactive'    => $totalInactive,
                'total_departments' => $totalDepts,
                'hadir_today'       => $hadirCount,
                'terlambat_today'   => $terlambatCount,
                'belum_checkin'     => $belumCheckinCount,
                'cuti_pending'      => $cutiPending,
            ];
        });

        // Daftar kehadiran terbaru (5 record, batasi kolom & eager load relasi)
        $recentAttendances = Attendance::select(['id', 'employee_id', 'attendance_date', 'check_in', 'status'])
            ->with([
                'employee:id,user_id,employee_number',
                'employee.user:id,name',
            ])
            ->orderBy('attendance_date', 'desc')
            ->orderBy('check_in', 'desc')
            ->limit(5)
            ->get();

        // Daftar pengajuan cuti terbaru (5 record, batasi kolom & eager load relasi)
        $recentLeaveRequests = LeaveRequest::select(['id', 'employee_id', 'leave_type', 'start_date', 'status', 'created_at'])
            ->with([
                'employee:id,user_id,employee_number',
                'employee.user:id,name',
            ])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats'               => $stats,
            'recentAttendances'   => $recentAttendances,
            'recentLeaveRequests' => $recentLeaveRequests,
            'today'               => $today,
        ]);
    }

    // ─── Employee Dashboard ───────────────────────────────────────────────────
    public function employee(): Response
    {
        $employee = auth()->user()->employee;
        $today    = Carbon::now('Asia/Jakarta')->toDateString();

        // Jika akun belum terhubung ke data employee
        if (! $employee) {
            return Inertia::render('Employee/Dashboard', [
                'todayAttendance'     => null,
                'recentAttendances'   => [],
                'leaveStats'          => ['pending' => 0, 'approved' => 0, 'rejected' => 0],
                'recentLeaveRequests' => [],
                'today'               => $today,
            ]);
        }

        // Absensi hari ini
        $todayAttendance = Attendance::select(['id', 'employee_id', 'attendance_date', 'check_in', 'check_out', 'status'])
            ->where('employee_id', $employee->id)
            ->where('attendance_date', $today)
            ->first();

        // Riwayat absensi terbaru (5 record)
        $recentAttendances = Attendance::select(['id', 'employee_id', 'attendance_date', 'check_in', 'check_out', 'status'])
            ->where('employee_id', $employee->id)
            ->orderBy('attendance_date', 'desc')
            ->limit(5)
            ->get();

        // Statistik cuti
        $leaveStats = LeaveRequest::where('employee_id', $employee->id)
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $leaveStats = [
            'pending'  => $leaveStats['pending']  ?? 0,
            'approved' => $leaveStats['approved'] ?? 0,
            'rejected' => $leaveStats['rejected'] ?? 0,
        ];

        // Pengajuan cuti terbaru (5 record)
        $recentLeaveRequests = LeaveRequest::select(['id', 'employee_id', 'leave_type', 'start_date', 'status', 'created_at'])
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Employee/Dashboard', [
            'todayAttendance'     => $todayAttendance,
            'recentAttendances'   => $recentAttendances,
            'leaveStats'          => $leaveStats,
            'recentLeaveRequests' => $recentLeaveRequests,
            'today'               => $today,
        ]);
    }
}
