<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import EmployeeLayout from '@/Layouts/EmployeeLayout.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

const props = defineProps({
    todayAttendance: Object,
    recentAttendances: Array,
    leaveStats: Object,
    recentLeaveRequests: Array,
    today: String,
});

const hasCheckedIn = computed(() => !!props.todayAttendance);
const hasCheckedOut = computed(() => !!props.todayAttendance?.check_out);

const attendanceStatusLabel = computed(() => {
    if (!hasCheckedIn.value) return 'Belum Check-in';
    return props.todayAttendance.status === 'hadir' ? 'Hadir' : 'Terlambat';
});
const attendanceStatusBg = computed(() => {
    if (!hasCheckedIn.value) return '#64748B';
    return props.todayAttendance.status === 'hadir' ? '#00C48C' : '#FFB822';
});

const formatDate = (d) => {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
};

const todayFormatted = computed(() => {
    if (!props.today) return '';
    return new Date(props.today).toLocaleDateString('id-ID', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
});

const statusLeaveBadge = (s) =>
    ({
        pending: 'bg-amber-50 text-amber-700 border-amber-200',
        approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        rejected: 'bg-red-50 text-red-700 border-red-200',
    }[s] ?? 'bg-gray-50 text-gray-600 border-gray-200');

const leaveTypeLabel = (t) => ({ tahunan: 'Tahunan', sakit: 'Sakit', pribadi: 'Pribadi' }[t] ?? t);
const statusLeaveLabel = (s) => ({ pending: 'Pending', approved: 'Disetujui', rejected: 'Ditolak' }[s] ?? s);
</script>

<template>
    <EmployeeLayout>
        <template #title>Dashboard</template>
        <template #breadcrumb>Dashboard</template>

        <!-- Bar Sapaan & Tombol Cepat -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-800">Selamat datang, {{ user?.name ?? 'Karyawan' }}</p>
                <p class="text-xs text-gray-500">{{ todayFormatted }}</p>
            </div>
            <Link
                href="/employee/attendance"
                class="inline-flex items-center gap-2 rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Absensi Hari Ini
            </Link>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <!-- Status Kehadiran -->
            <div
                class="flex items-center gap-4 rounded-lg px-5 py-4 text-white shadow-xs"
                :style="{ backgroundColor: attendanceStatusBg }"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white/15">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-white/90">Status Hari Ini</p>
                    <p class="mt-0.5 text-xl font-bold leading-tight">{{ attendanceStatusLabel }}</p>
                    <p class="mt-1 truncate text-[11px] text-white/80">
                        In: {{ todayAttendance?.check_in ?? '—' }} · Out: {{ todayAttendance?.check_out ?? '—' }}
                    </p>
                </div>
            </div>

            <!-- Cuti Pending -->
            <div class="flex items-center gap-4 rounded-lg bg-[#FFB822] px-5 py-4 text-white shadow-xs">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white/15">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-white/90">Cuti Pending</p>
                    <p class="mt-0.5 text-2xl font-bold leading-none">{{ leaveStats?.pending ?? 0 }}</p>
                    <p class="mt-1 text-[11px] text-white/80">Menunggu persetujuan</p>
                </div>
            </div>

            <!-- Cuti Disetujui -->
            <div class="flex items-center gap-4 rounded-lg bg-[#00C48C] px-5 py-4 text-white shadow-xs">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white/15">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-white/90">Cuti Disetujui</p>
                    <p class="mt-0.5 text-2xl font-bold leading-none">{{ leaveStats?.approved ?? 0 }}</p>
                    <p class="mt-1 text-[11px] text-white/80">Total disetujui</p>
                </div>
            </div>

            <!-- Cuti Ditolak -->
            <div class="flex items-center gap-4 rounded-lg bg-[#F45B5B] px-5 py-4 text-white shadow-xs">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white/15">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-white/90">Cuti Ditolak</p>
                    <p class="mt-0.5 text-2xl font-bold leading-none">{{ leaveStats?.rejected ?? 0 }}</p>
                    <p class="mt-1 text-[11px] text-white/80">Total ditolak</p>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Terbaru -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            <!-- Riwayat Kehadiran -->
            <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h2 class="text-sm font-semibold text-gray-800">Riwayat Kehadiran</h2>
                    </div>
                    <Link
                        href="/employee/attendance/history"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#2196F3] hover:underline"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <div v-if="!recentAttendances || recentAttendances.length === 0" class="px-5 py-8 text-center text-sm text-gray-400">
                    Belum ada riwayat kehadiran.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Pulang</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="att in recentAttendances" :key="att.id" class="hover:bg-gray-50/70">
                                <td class="px-5 py-3 text-sm text-gray-700">{{ formatDate(att.attendance_date) }}</td>
                                <td class="px-4 py-3 font-mono text-sm text-gray-700">{{ att.check_in ?? '—' }}</td>
                                <td class="px-4 py-3 font-mono text-sm text-gray-700">{{ att.check_out ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                            att.status === 'hadir'
                                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                                : 'bg-amber-50 text-amber-700 border-amber-200',
                                        ]"
                                    >
                                        {{ att.status === 'hadir' ? 'Hadir' : 'Terlambat' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Pengajuan Cuti -->
            <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h2 class="text-sm font-semibold text-gray-800">Pengajuan Cuti Terbaru</h2>
                    </div>
                    <Link
                        href="/employee/leave"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#2196F3] hover:underline"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <div v-if="!recentLeaveRequests || recentLeaveRequests.length === 0" class="px-5 py-8 text-center text-sm text-gray-400">
                    Belum ada pengajuan cuti.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="lr in recentLeaveRequests" :key="lr.id" class="hover:bg-gray-50/70">
                                <td class="px-5 py-3 text-sm font-medium text-gray-800">{{ leaveTypeLabel(lr.leave_type) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ formatDate(lr.start_date) }}</td>
                                <td class="px-4 py-3">
                                    <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusLeaveBadge(lr.status)]">
                                        {{ statusLeaveLabel(lr.status) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </EmployeeLayout>
</template>
