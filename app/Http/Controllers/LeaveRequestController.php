<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequestRequest;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Support\HrisCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeaveRequestController extends Controller
{
    // ─── Helper: dapatkan employee yang sedang login ─────────────────────────
    private function getAuthEmployee(): Employee
    {
        $employee = auth()->user()->employee;

        if (! $employee) {
            abort(403, 'Akun Anda tidak terhubung dengan data karyawan.');
        }

        return $employee;
    }

    // ─── Employee: form pengajuan cuti ───────────────────────────────────────
    public function create(): Response
    {
        return Inertia::render('Employee/Leave/Create');
    }

    // ─── Employee: simpan pengajuan ──────────────────────────────────────────
    public function store(StoreLeaveRequestRequest $request): RedirectResponse
    {
        $employee  = $this->getAuthEmployee();
        $validated = $request->validated();

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type'  => $validated['leave_type'],
            'start_date'  => $validated['start_date'],
            'end_date'    => $validated['end_date'],
            'reason'      => $validated['reason'],
            'status'      => 'pending',
            'approved_by' => null,
        ]);

        HrisCache::forgetAdminDashboardStats();

        return redirect()->route('employee.leave.index')
            ->with('success', 'Pengajuan cuti berhasil disubmit. Menunggu persetujuan Admin HR.');
    }

    // ─── Employee: riwayat pengajuan milik sendiri ───────────────────────────
    public function index(Request $request): Response
    {
        $employee = $this->getAuthEmployee();
        $filters  = $request->only(['status']);

        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->when(
                isset($filters['status']) && $filters['status'] !== '',
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Employee/Leave/Index', [
            'leaveRequests' => $leaveRequests,
            'filters'       => $filters,
        ]);
    }

    // ─── Admin HR: seluruh pengajuan cuti ────────────────────────────────────
    public function adminIndex(Request $request): Response
    {
        $filters = $request->only(['search', 'leave_type', 'status', 'date_from', 'date_to']);

        $leaveRequests = LeaveRequest::with([
                'employee:id,user_id,employee_number',
                'employee.user:id,name',
            ])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->whereHas('employee', function ($eq) use ($search) {
                    $eq->where('employee_number', 'ilike', "%{$search}%")
                       ->orWhereHas('user', fn ($uq) => $uq->where('name', 'ilike', "%{$search}%"));
                });
            })
            ->when(
                isset($filters['leave_type']) && $filters['leave_type'] !== '',
                fn ($q) => $q->where('leave_type', $filters['leave_type'])
            )
            ->when(
                isset($filters['status']) && $filters['status'] !== '',
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->when($filters['date_from'] ?? null, fn ($q, $v) => $q->where('start_date', '>=', $v))
            ->when($filters['date_to']   ?? null, fn ($q, $v) => $q->where('start_date', '<=', $v))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/LeaveRequests/Index', [
            'leaveRequests' => $leaveRequests,
            'filters'       => $filters,
        ]);
    }

    // ─── Admin HR: setujui pengajuan ─────────────────────────────────────────
    public function approve(LeaveRequest $leaveRequest): RedirectResponse
    {
        // Tolak jika sudah diproses
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $leaveRequest->update([
            'status'           => 'approved',
            'approved_by'      => auth()->id(),
            'rejection_reason' => null,
        ]);

        HrisCache::forgetAdminDashboardStats();

        return back()->with('success', 'Pengajuan cuti berhasil disetujui.');
    }

    // ─── Admin HR: tolak pengajuan ───────────────────────────────────────────
    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        // Tolak jika sudah diproses
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $leaveRequest->update([
            'status'           => 'rejected',
            'approved_by'      => auth()->id(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        HrisCache::forgetAdminDashboardStats();

        return back()->with('success', 'Pengajuan cuti berhasil ditolak.');
    }
}
