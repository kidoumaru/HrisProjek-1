<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    employees: Object,
    departments: Array,
    filters: Object,
});

const search = ref(props.filters.search ?? '');
const departmentId = ref(props.filters.department_id ?? '');
const employmentStatus = ref(props.filters.employment_status ?? '');

let timer = null;
watch(search, () => {
    clearTimeout(timer);
    timer = setTimeout(apply, 400);
});
watch([departmentId, employmentStatus], apply);

function apply() {
    router.get(
        '/admin/employees',
        {
            search: search.value || undefined,
            department_id: departmentId.value || undefined,
            employment_status: employmentStatus.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true, only: ['employees', 'filters'] }
    );
}

function reset() {
    search.value = '';
    departmentId.value = '';
    employmentStatus.value = '';
    router.get('/admin/employees', {}, { replace: true, only: ['employees', 'filters'] });
}

const togglingId = ref(null);
const toggleStatus = (emp) => {
    if (togglingId.value === emp.id) return;
    togglingId.value = emp.id;
    router.patch(
        `/admin/employees/${emp.id}/toggle-status`,
        {},
        {
            preserveScroll: true,
            only: ['employees', 'flash'],
            onFinish: () => {
                togglingId.value = null;
            },
        }
    );
};

const formatDate = (d) => (d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '—');

const hasFilter = () => search.value || departmentId.value || employmentStatus.value;
</script>

<template>
    <AdminLayout>
        <template #title>Master Karyawan</template>
        <template #breadcrumb>Dashboard / Master Karyawan</template>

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

        <!-- Card Utama -->
        <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
            <!-- Header Card -->
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Daftar Karyawan
                        <span class="font-normal text-gray-400">| Total {{ employees.total }}</span>
                    </h2>
                </div>
                <Link
                    href="/admin/employees/create"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Karyawan
                </Link>
            </div>

            <!-- Filter Bar -->
            <div class="border-b border-gray-100 bg-gray-50/50 px-5 py-3.5">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari nama / nomor induk..."
                            class="w-full rounded-lg border border-gray-200 bg-white py-2 pl-9 pr-3 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                        />
                    </div>
                    <select
                        v-model="departmentId"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                    >
                        <option value="">Semua Departemen</option>
                        <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                    <select
                        v-model="employmentStatus"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
                <div v-if="hasFilter()" class="mt-2.5">
                    <button @click="reset" class="text-xs font-medium text-[#2196F3] hover:underline cursor-pointer">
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
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jabatan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Tgl Masuk</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="employees.data.length === 0">
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-400">
                                Tidak ada karyawan ditemukan.
                            </td>
                        </tr>
                        <tr
                            v-for="emp in employees.data"
                            :key="emp.id"
                            class="transition-colors hover:bg-gray-50/70"
                            :class="emp.employment_status === 'inactive' ? 'opacity-65' : ''"
                        >
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-600">{{ emp.employee_number }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2196F3] text-xs font-bold text-white">
                                        {{ emp.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
                                    </div>
                                    <div>
                                        <Link :href="`/admin/employees/${emp.id}`" class="text-sm font-medium text-[#2196F3] hover:underline">
                                            {{ emp.user?.name ?? '—' }}
                                        </Link>
                                        <p class="text-xs text-gray-400">{{ emp.user?.email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-600">{{ emp.department?.name ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-sm text-gray-600">{{ emp.position }}</td>
                            <td class="px-5 py-3.5 text-sm text-gray-600">{{ formatDate(emp.hire_date) }}</td>
                            <td class="px-5 py-3.5">
                                <span
                                    :class="[
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        emp.employment_status === 'active'
                                            ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                            : 'border-gray-200 bg-gray-100 text-gray-500',
                                    ]"
                                >
                                    {{ emp.employment_status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <Link
                                        :href="`/admin/employees/${emp.id}`"
                                        class="rounded-md border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600 hover:bg-gray-50"
                                    >
                                        Detail
                                    </Link>
                                    <Link
                                        :href="`/admin/employees/${emp.id}/edit`"
                                        class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-[#2196F3] hover:bg-blue-100"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="toggleStatus(emp)"
                                        :disabled="togglingId === emp.id"
                                        class="cursor-pointer rounded-md border px-2.5 py-1 text-xs font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                                        :class="
                                            emp.employment_status === 'active'
                                                ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100'
                                                : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                                        "
                                    >
                                        {{ togglingId === emp.id ? 'Memproses...' : emp.employment_status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="employees.last_page > 1" class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-5 py-3.5 sm:flex-row">
                <p class="text-xs text-gray-500">Menampilkan {{ employees.from }}–{{ employees.to }} dari {{ employees.total }} data</p>
                <div class="flex flex-wrap gap-1">
                    <template v-for="link in employees.links" :key="link.label">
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
