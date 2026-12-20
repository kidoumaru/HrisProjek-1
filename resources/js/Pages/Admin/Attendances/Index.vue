<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ attendances: Object, departments: Array, filters: Object });

const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');
const search = ref(props.filters.search ?? '');
const departmentId = ref(props.filters.department_id ?? '');
const status = ref(props.filters.status ?? '');

let timer = null;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(apply, 400);
});
watch([dateFrom, dateTo, departmentId, status], apply);

function apply() {
    router.get(
        '/admin/attendances',
        {
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
            search: search.value || undefined,
            department_id: departmentId.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true, only: ['attendances', 'filters'] }
    );
}

function reset() {
    dateFrom.value = '';
    dateTo.value = '';
    search.value = '';
    departmentId.value = '';
    status.value = '';
    router.get('/admin/attendances', {}, { replace: true, only: ['attendances', 'filters'] });
}

const hasFilter = () => dateFrom.value || dateTo.value || search.value || departmentId.value || status.value;

const formatDate = (d) =>
    d ? new Date(d).toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' }) : '—';
</script>

<template>
    <AdminLayout>
        <template #title>Data Kehadiran</template>
        <template #breadcrumb>Dashboard / Kehadiran</template>

        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
            <!-- Header Card -->
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Riwayat Kehadiran Karyawan
                        <span class="font-normal text-gray-400">| Total {{ attendances.total }}</span>
                    </h2>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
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
                        <label class="mb-1 block text-[11px] font-medium text-gray-500">Departemen</label>
                        <select
                            v-model="departmentId"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        >
                            <option value="">Semua Departemen</option>
                            <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                        </select>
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
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">No. Induk</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Karyawan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Departemen</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Check-in</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Check-out</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="attendances.data.length === 0">
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-400">Tidak ada data kehadiran.</td>
                        </tr>
                        <tr v-for="a in attendances.data" :key="a.id" class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500">{{ a.employee?.employee_number ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#2196F3] text-xs font-bold text-white">
                                        {{ a.employee?.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ a.employee?.user?.name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-600">{{ a.employee?.department?.name ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-sm text-gray-700">{{ formatDate(a.attendance_date) }}</td>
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
    </AdminLayout>
</template>
