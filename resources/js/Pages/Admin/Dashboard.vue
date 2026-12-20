<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    stats: Object,
    recentAttendances: Array,
    recentLeaveRequests: Array,
    today: String,
});

const activeTab = ref('all');

const statCards = computed(() => [
    {
        label: 'Karyawan Aktif',
        value: props.stats?.total_active ?? 0,
        sub: `${props.stats?.total_inactive ?? 0} nonaktif`,
        bg: '#2196F3',
        icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
    },
    {
        label: 'Departemen',
        value: props.stats?.total_departments ?? 0,
        sub: 'Departemen terdaftar',
        bg: '#00C48C',
        icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    },
    {
        label: 'Hadir Hari Ini',
        value: props.stats?.hadir_today ?? 0,
        sub: `${props.stats?.terlambat_today ?? 0} terlambat`,
        bg: '#FFB822',
        icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    },
    {
        label: 'Cuti Pending',
        value: props.stats?.cuti_pending ?? 0,
        sub: `${props.stats?.belum_checkin ?? 0} belum check-in`,
        bg: '#F45B5B',
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    },
]);

const formatDate = (d) => {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
};

const todayFormatted = computed(() => {
    if (!props.today) return '';
    return new Date(props.today).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
});

const leaveTypeLabel = (t) => ({ tahunan: 'Tahunan', sakit: 'Sakit', pribadi: 'Pribadi' }[t] ?? t);

const statusAttBadge = (s) =>
    s === 'hadir' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200';

const statusLeaveBadge = (s) =>
    ({
        pending: 'bg-amber-50 text-amber-700 border-amber-200',
        approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        rejected: 'bg-red-50 text-red-700 border-red-200',
    }[s] ?? 'bg-gray-50 text-gray-600 border-gray-200');

const statusLeaveLabel = (s) => ({ pending: 'Pending', approved: 'Disetujui', rejected: 'Ditolak' }[s] ?? s);
</script>

<template>
    <AdminLayout>
        <template #title>Dashboard</template>
        <template #breadcrumb>Dashboard</template>

        <!-- 4 Kartu Statistik Utama -->
        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="card in statCards"
                :key="card.label"
                class="flex items-center gap-4 rounded-lg px-5 py-4 text-white shadow-xs transition-transform hover:-translate-y-0.5"
                :style="{ backgroundColor: card.bg }"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white/15">
                    <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="card.icon" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-medium text-white/90">{{ card.label }}</p>
                    <p class="mt-0.5 text-2xl font-bold leading-none">{{ card.value }}</p>
                    <p class="mt-1 truncate text-[11px] text-white/80">{{ card.sub }}</p>
                </div>
            </div>
        </div>

        <!-- Tab Filter & Ringkasan Sekunder -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <button
                    @click="activeTab = 'all'"
                    class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                    :class="activeTab === 'all' ? 'bg-[#2196F3] text-white shadow-xs' : 'text-gray-600 hover:bg-white'"
                >
                    Ringkasan
                </button>
                <button
                    @click="activeTab = 'attendance'"
                    class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                    :class="activeTab === 'attendance' ? 'bg-[#2196F3] text-white shadow-xs' : 'text-gray-600 hover:bg-white'"
                >
                    Kehadiran
                </button>
                <button
                    @click="activeTab = 'leave'"
                    class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                    :class="activeTab === 'leave' ? 'bg-[#2196F3] text-white shadow-xs' : 'text-gray-600 hover:bg-white'"
                >
                    Pengajuan Cuti
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                <span>Belum Check-in: <strong class="text-gray-800">{{ stats?.belum_checkin ?? 0 }}</strong></span>
                <span class="text-gray-300">|</span>
                <span>Nonaktif: <strong class="text-gray-800">{{ stats?.total_inactive ?? 0 }}</strong></span>
            </div>
        </div>

        <!-- Konten Tabel -->
        <div class="space-y-5">
            <!-- Kartu Kehadiran Hari Ini -->
            <div
                v-if="activeTab === 'all' || activeTab === 'attendance'"
                class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs"
            >
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h2 class="text-sm font-semibold text-gray-800">
                            Kehadiran Hari Ini
                            <span v-if="todayFormatted" class="font-normal text-gray-400">| {{ todayFormatted }}</span>
                        </h2>
                    </div>
                    <Link
                        href="/admin/attendances"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#2196F3] hover:underline"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <div v-if="!recentAttendances || recentAttendances.length === 0" class="px-5 py-10 text-center text-sm text-gray-400">
                    Belum ada data kehadiran hari ini.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Nama Karyawan</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No. Induk</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jam Masuk</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="att in recentAttendances" :key="att.id" class="hover:bg-gray-50/70 transition-colors">
                                <td class="px-5 py-3.5 text-sm font-medium text-[#2196F3]">
                                    {{ att.employee?.user?.name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-gray-500">
                                    {{ att.employee?.employee_number ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-sm text-gray-700">
                                    {{ att.check_in ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusAttBadge(att.status)]">
                                        {{ att.status === 'hadir' ? 'Hadir' : 'Terlambat' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href="/admin/attendances"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-[#2196F3] hover:underline"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        Detail
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kartu Pengajuan Cuti Terbaru -->
            <div
                v-if="activeTab === 'all' || activeTab === 'leave'"
                class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs"
            >
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h2 class="text-sm font-semibold text-gray-800">
                            Pengajuan Cuti Terbaru
                            <span class="font-normal text-gray-400">| 5 Pengajuan Terakhir</span>
                        </h2>
                    </div>
                    <Link
                        href="/admin/leave-requests"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#2196F3] hover:underline"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <div v-if="!recentLeaveRequests || recentLeaveRequests.length === 0" class="px-5 py-10 text-center text-sm text-gray-400">
                    Belum ada pengajuan cuti.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Nama Karyawan</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis Cuti</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal Mulai</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="lr in recentLeaveRequests" :key="lr.id" class="hover:bg-gray-50/70 transition-colors">
                                <td class="px-5 py-3.5 text-sm font-medium text-[#2196F3]">
                                    {{ lr.employee?.user?.name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-sm text-gray-700">
                                    {{ leaveTypeLabel(lr.leave_type) }}
                                </td>
                                <td class="px-5 py-3.5 text-sm text-gray-600">
                                    {{ formatDate(lr.start_date) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusLeaveBadge(lr.status)]">
                                        {{ statusLeaveLabel(lr.status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <Link
                                        href="/admin/leave-requests"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-[#2196F3] hover:underline"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        Detail
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
