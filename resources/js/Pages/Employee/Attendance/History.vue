<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import EmployeeLayout from '@/Layouts/EmployeeLayout.vue';

const props = defineProps({ attendances: Object, filters: Object });

const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');
const status = ref(props.filters.status ?? '');

watch([dateFrom, dateTo, status], () => {
    router.get(
        '/employee/attendance/history',
        {
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
});

const reset = () => {
    dateFrom.value = '';
    dateTo.value = '';
    status.value = '';
    router.get('/employee/attendance/history', {}, { replace: true });
};

const formatDate = (d) =>
    d
        ? new Date(d).toLocaleDateString('id-ID', {
              weekday: 'short',
              day: '2-digit',
              month: 'short',
              year: 'numeric',
          })
        : '—';

const hasFilter = () => dateFrom.value || dateTo.value || status.value;
</script>

<template>
    <EmployeeLayout>
        <template #title>Riwayat Kehadiran</template>
        <template #breadcrumb>Dashboard / Riwayat Kehadiran</template>

        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
            <!-- Header Card -->
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Riwayat Kehadiran Saya
                        <span class="font-normal text-gray-400">| Total {{ attendances.total }}</span>
                    </h2>
                </div>
                <Link
                    href="/employee/attendance"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Kehadiran Hari Ini
                </Link>
            </div>

            <!-- Filter Bar -->
            <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Dari Tanggal</label>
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
                    <div>
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Status</label>
                        <select
                            v-model="status"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        >
                            <option value="">Semua Status</option>
                            <option value="hadir">Hadir</option>
                            <option value="terlambat">Terlambat</option>
                        </select>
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
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Check-in</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Check-out</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="attendances.data.length === 0">
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-gray-400">Belum ada riwayat kehadiran.</td>
                        </tr>
                        <tr v-for="a in attendances.data" :key="a.id" class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 text-sm font-medium text-gray-800">{{ formatDate(a.attendance_date) }}</td>
                            <td class="px-5 py-3.5 font-mono text-sm text-gray-700">{{ a.check_in ?? '—' }}</td>
                            <td class="px-5 py-3.5 font-mono text-sm text-gray-700">{{ a.check_out ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span
                                    :class="[
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        a.status === 'hadir'
                                            ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                            : 'border-amber-200 bg-amber-50 text-amber-700',
                                    ]"
                                >
                                    {{ a.status === 'hadir' ? 'Hadir' : 'Terlambat' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="attendances.last_page > 1" class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-5 py-3.5 sm:flex-row">
                <p class="text-xs text-gray-500">Menampilkan {{ attendances.from }}–{{ attendances.to }} dari {{ attendances.total }} data</p>
                <div class="flex flex-wrap gap-1">
                    <template v-for="link in attendances.links" :key="link.label">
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
