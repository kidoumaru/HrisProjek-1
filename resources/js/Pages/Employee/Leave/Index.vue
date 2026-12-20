<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import EmployeeLayout from '@/Layouts/EmployeeLayout.vue';

const props = defineProps({ leaveRequests: Object, filters: Object });

const status = ref(props.filters.status ?? '');

watch(status, () =>
    router.get(
        '/employee/leave',
        {
            status: status.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    )
);

const statusBadge = (s) =>
    ({
        pending: 'border-amber-200 bg-amber-50 text-amber-700',
        approved: 'border-emerald-200 bg-emerald-50 text-emerald-700',
        rejected: 'border-red-200 bg-red-50 text-red-700',
    }[s] ?? 'border-gray-200 bg-gray-50 text-gray-500');

const statusLabel = (s) => ({ pending: 'Pending', approved: 'Disetujui', rejected: 'Ditolak' }[s] ?? s);
const typeLabel = (t) => ({ tahunan: 'Cuti Tahunan', sakit: 'Cuti Sakit', pribadi: 'Cuti Pribadi' }[t] ?? t);
const typeBadge = (t) =>
    ({
        tahunan: 'border-blue-200 bg-blue-50 text-[#2196F3]',
        sakit: 'border-purple-200 bg-purple-50 text-purple-700',
        pribadi: 'border-gray-200 bg-gray-100 text-gray-700',
    }[t] ?? '');

const formatDate = (d) => (d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '—');
</script>

<template>
    <EmployeeLayout>
        <template #title>Riwayat Cuti</template>
        <template #breadcrumb>Dashboard / Riwayat Cuti</template>

        <!-- Flash -->
        <div
            v-if="$page.props.flash?.success"
            class="mb-4 flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        >
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $page.props.flash.success }}
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
            <!-- Header Card -->
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Riwayat Pengajuan Cuti
                        <span class="font-normal text-gray-400">| Total {{ leaveRequests.total }}</span>
                    </h2>
                </div>
                <Link
                    href="/employee/leave/create"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajukan Cuti Baru
                </Link>
            </div>

            <!-- Filter Bar -->
            <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5">
                <select
                    v-model="status"
                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3] sm:w-52"
                >
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Disetujui</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>

            <!-- Mobile Cards -->
            <div class="divide-y divide-gray-100 sm:hidden">
                <div v-if="leaveRequests.data.length === 0" class="px-5 py-10 text-center text-sm text-gray-400">
                    Belum ada pengajuan cuti.
                </div>
                <div v-for="lr in leaveRequests.data" :key="lr.id" class="p-4">
                    <div class="mb-2 flex items-start justify-between gap-2">
                        <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', typeBadge(lr.leave_type)]">
                            {{ typeLabel(lr.leave_type) }}
                        </span>
                        <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusBadge(lr.status)]">
                            {{ statusLabel(lr.status) }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">{{ formatDate(lr.start_date) }} – {{ formatDate(lr.end_date) }}</p>
                    <p class="mt-1 line-clamp-2 text-sm text-gray-700">{{ lr.reason }}</p>
                    <p v-if="lr.rejection_reason" class="mt-1 text-xs text-red-500">↳ {{ lr.rejection_reason }}</p>
                </div>
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden overflow-x-auto sm:block">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/70">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis Cuti</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Alasan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="leaveRequests.data.length === 0">
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-gray-400">Belum ada pengajuan cuti.</td>
                        </tr>
                        <tr v-for="lr in leaveRequests.data" :key="lr.id" class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5">
                                <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', typeBadge(lr.leave_type)]">
                                    {{ typeLabel(lr.leave_type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-700">
                                <p>{{ formatDate(lr.start_date) }}</p>
                                <p class="text-xs text-gray-400">s/d {{ formatDate(lr.end_date) }}</p>
                            </td>
                            <td class="max-w-xs px-5 py-3.5">
                                <p class="line-clamp-2 text-sm text-gray-700">{{ lr.reason }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusBadge(lr.status)]">
                                    {{ statusLabel(lr.status) }}
                                </span>
                            </td>
                            <td class="max-w-xs px-5 py-3.5">
                                <p v-if="lr.rejection_reason" class="text-xs text-red-500">{{ lr.rejection_reason }}</p>
                                <span v-else class="text-xs text-gray-400">—</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="leaveRequests.last_page > 1" class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-5 py-3.5 sm:flex-row">
                <p class="text-xs text-gray-500">Menampilkan {{ leaveRequests.from }}–{{ leaveRequests.to }} dari {{ leaveRequests.total }} data</p>
                <div class="flex flex-wrap gap-1">
                    <template v-for="link in leaveRequests.links" :key="link.label">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            v-html="link.label"
                            preserve-scroll
                            class="rounded border px-2.5 py-1 text-xs transition-colors"
                            :class="link.active ? 'border-[#2196F3] bg-[#2196F3] font-semibold text-white' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                        />
                        <span v-else v-html="link.label" class="rounded border border-gray-200 bg-white px-2.5 py-1 text-xs text-gray-300" />
                    </template>
                </div>
            </div>
        </div>
    </EmployeeLayout>
</template>
