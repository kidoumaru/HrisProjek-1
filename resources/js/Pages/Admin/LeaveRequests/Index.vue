<script setup>
import { ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ leaveRequests: Object, filters: Object });

const search = ref(props.filters.search ?? '');
const leaveType = ref(props.filters.leave_type ?? '');
const status = ref(props.filters.status ?? '');
const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');

let timer = null;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(apply, 400);
});
watch([leaveType, status, dateFrom, dateTo], apply);

function apply() {
    router.get(
        '/admin/leave-requests',
        {
            search: search.value || undefined,
            leave_type: leaveType.value || undefined,
            status: status.value || undefined,
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
}

function reset() {
    search.value = '';
    leaveType.value = '';
    status.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    router.get('/admin/leave-requests', {}, { replace: true });
}

const hasFilter = () => search.value || leaveType.value || status.value || dateFrom.value || dateTo.value;

const showApproveModal = ref(false);
const selectedLr = ref(null);
const approving = ref(false);

const openApprove = (lr) => {
    selectedLr.value = lr;
    showApproveModal.value = true;
};
const confirmApprove = () => {
    if (approving.value) return;
    approving.value = true;
    router.patch(
        `/admin/leave-requests/${selectedLr.value.id}/approve`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                showApproveModal.value = false;
            },
            onFinish: () => {
                approving.value = false;
            },
        }
    );
};

const showRejectModal = ref(false);
const rejectForm = useForm({ rejection_reason: '' });

const openReject = (lr) => {
    selectedLr.value = lr;
    rejectForm.reset();
    showRejectModal.value = true;
};
const confirmReject = () => {
    rejectForm.patch(`/admin/leave-requests/${selectedLr.value.id}/reject`, {
        preserveScroll: true,
        onSuccess: () => {
            showRejectModal.value = false;
        },
    });
};

const statusBadge = (s) =>
    ({
        pending: 'border-amber-200 bg-amber-50 text-amber-700',
        approved: 'border-emerald-200 bg-emerald-50 text-emerald-700',
        rejected: 'border-red-200 bg-red-50 text-red-700',
    }[s] ?? 'border-gray-200 bg-gray-50 text-gray-500');

const statusLabel = (s) => ({ pending: 'Pending', approved: 'Disetujui', rejected: 'Ditolak' }[s] ?? s);
const typeLabel = (t) => ({ tahunan: 'Tahunan', sakit: 'Sakit', pribadi: 'Pribadi' }[t] ?? t);
const typeBadge = (t) =>
    ({
        tahunan: 'border-blue-200 bg-blue-50 text-[#2196F3]',
        sakit: 'border-purple-200 bg-purple-50 text-purple-700',
        pribadi: 'border-gray-200 bg-gray-100 text-gray-700',
    }[t] ?? '');

const formatDate = (d) => (d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '—');
</script>

<template>
    <AdminLayout>
        <template #title>Pengajuan Cuti</template>
        <template #breadcrumb>Dashboard / Pengajuan Cuti</template>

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
        <div
            v-if="$page.props.flash?.error"
            class="mb-4 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        >
            <svg class="h-4 w-4 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M12 5a7 7 0 100 14A7 7 0 0012 5z" />
            </svg>
            {{ $page.props.flash.error }}
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
            <!-- Header Card -->
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Daftar Pengajuan Cuti
                        <span class="font-normal text-gray-400">| Total {{ leaveRequests.total }}</span>
                    </h2>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Cari Karyawan</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Nama / nomor induk..."
                                class="w-full rounded-lg border border-gray-200 bg-white py-2 pl-8 pr-3 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                            />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Jenis Cuti</label>
                        <select
                            v-model="leaveType"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        >
                            <option value="">Semua Jenis Cuti</option>
                            <option value="tahunan">Cuti Tahunan</option>
                            <option value="sakit">Cuti Sakit</option>
                            <option value="pribadi">Cuti Pribadi</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Status</label>
                        <select
                            v-model="status"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        >
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Disetujui</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Tanggal Mulai Dari</label>
                        <input
                            v-model="dateFrom"
                            type="date"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Sampai Tanggal</label>
                        <input
                            v-model="dateTo"
                            type="date"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        />
                    </div>
                </div>
                <div v-if="hasFilter()" class="mt-2.5">
                    <button @click="reset" class="cursor-pointer text-xs font-medium text-[#2196F3] hover:underline">
                        × Reset filter
                    </button>
                </div>
            </div>

            <!-- Tabel -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/70">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Karyawan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jenis Cuti</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Alasan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="leaveRequests.data.length === 0">
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-gray-400">Tidak ada pengajuan cuti.</td>
                        </tr>
                        <tr v-for="lr in leaveRequests.data" :key="lr.id" class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2196F3] text-xs font-bold text-white">
                                        {{ lr.employee?.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ lr.employee?.user?.name ?? '—' }}</p>
                                        <p class="font-mono text-xs text-gray-400">{{ lr.employee?.employee_number ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', typeBadge(lr.leave_type)]">
                                    {{ typeLabel(lr.leave_type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-600">
                                <p>{{ formatDate(lr.start_date) }}</p>
                                <p class="text-xs text-gray-400">s/d {{ formatDate(lr.end_date) }}</p>
                            </td>
                            <td class="max-w-xs px-5 py-3.5">
                                <p class="line-clamp-2 text-sm text-gray-600">{{ lr.reason }}</p>
                                <p v-if="lr.rejection_reason" class="mt-0.5 text-xs text-red-500">↳ {{ lr.rejection_reason }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span :class="['inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium', statusBadge(lr.status)]">
                                    {{ statusLabel(lr.status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div v-if="lr.status === 'pending'" class="inline-flex gap-1.5">
                                    <button
                                        @click="openApprove(lr)"
                                        class="cursor-pointer rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"
                                    >
                                        Setujui
                                    </button>
                                    <button
                                        @click="openReject(lr)"
                                        class="cursor-pointer rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-600 hover:bg-red-100"
                                    >
                                        Tolak
                                    </button>
                                </div>
                                <span v-else class="text-xs italic text-gray-400">Sudah diproses</span>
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
                        <component
                            :is="link.url ? 'a' : 'span'"
                            :href="link.url ?? undefined"
                            v-html="link.label"
                            class="rounded border px-2.5 py-1 text-xs transition-colors"
                            :class="
                                link.active
                                    ? 'border-[#2196F3] bg-[#2196F3] font-semibold text-white'
                                    : link.url
                                      ? 'cursor-pointer border-gray-200 bg-white text-gray-600 hover:bg-gray-50'
                                      : 'border-gray-200 bg-white text-gray-300'
                            "
                            @click.prevent="link.url && router.get(link.url, {}, { preserveScroll: true })"
                        />
                    </template>
                </div>
            </div>
        </div>

        <!-- Modal Setujui -->
        <Teleport to="body">
            <div v-if="showApproveModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow-xl">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="mb-1.5 text-base font-bold text-gray-900">Setujui Pengajuan Cuti</h3>
                    <p class="mb-5 text-sm text-gray-600">
                        Setujui cuti <strong>{{ typeLabel(selectedLr?.leave_type) }}</strong> dari
                        <strong>{{ selectedLr?.employee?.user?.name }}</strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <div class="flex justify-end gap-2.5">
                        <button
                            @click="showApproveModal = false"
                            class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </button>
                        <button
                            @click="confirmApprove"
                            :disabled="approving"
                            class="cursor-pointer rounded-lg bg-[#00C48C] px-4 py-2 text-xs font-semibold text-white hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ approving ? 'Memproses...' : 'Ya, Setujui' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- Modal Tolak -->
        <Teleport to="body">
            <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-md overflow-hidden rounded-lg bg-white shadow-xl">
                    <div class="bg-[#080B38] px-6 py-4">
                        <h3 class="text-sm font-semibold text-white">Tolak Pengajuan Cuti</h3>
                    </div>
                    <div class="p-6">
                        <p class="mb-4 text-sm text-gray-600">
                            Tolak cuti <strong>{{ typeLabel(selectedLr?.leave_type) }}</strong> dari
                            <strong>{{ selectedLr?.employee?.user?.name }}</strong>?
                        </p>
                        <div class="mb-5">
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                Alasan Penolakan <span class="font-normal text-gray-400">(opsional)</span>
                            </label>
                            <textarea
                                v-model="rejectForm.rejection_reason"
                                rows="3"
                                placeholder="Masukkan alasan penolakan..."
                                :class="[
                                    'w-full resize-none rounded-lg border px-3.5 py-2 text-sm focus:border-red-400 focus:outline-none focus:ring-1 focus:ring-red-400',
                                    rejectForm.errors.rejection_reason ? 'border-red-400 bg-red-50' : 'border-gray-200',
                                ]"
                            />
                            <p v-if="rejectForm.errors.rejection_reason" class="mt-1 text-xs text-red-600">
                                {{ rejectForm.errors.rejection_reason }}
                            </p>
                        </div>
                        <div class="flex justify-end gap-2.5">
                            <button
                                @click="showRejectModal = false"
                                class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                            >
                                Batal
                            </button>
                            <button
                                @click="confirmReject"
                                :disabled="rejectForm.processing"
                                class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                {{ rejectForm.processing ? 'Memproses...' : 'Ya, Tolak' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>
