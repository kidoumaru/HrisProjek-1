<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ employee: Object });

const showToggleModal = ref(false);
const toggling = ref(false);

const confirmToggle = () => {
    if (toggling.value) return;
    toggling.value = true;
    router.patch(
        `/admin/employees/${props.employee.id}/toggle-status`,
        {},
        {
            onSuccess: () => {
                showToggleModal.value = false;
            },
            onFinish: () => {
                toggling.value = false;
            },
        }
    );
};

const isActive = computed(() => props.employee.employment_status === 'active');

const formatDate = (d) => (d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '—');
const genderLabel = (g) => ({ male: 'Laki-laki', female: 'Perempuan' }[g] ?? '—');

const initials = computed(() => {
    const name = props.employee.user?.name ?? '';
    return name
        .split(' ')
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase() || '?';
});
</script>

<template>
    <AdminLayout>
        <template #title>Detail Karyawan</template>
        <template #breadcrumb>
            <Link href="/admin/employees" class="hover:underline">Master Karyawan</Link>
            <span class="mx-1.5 text-gray-400">/</span>
            <span class="text-gray-500">{{ employee.user?.name ?? 'Detail' }}</span>
        </template>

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

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <!-- Kolom Kiri: Detail -->
            <div class="space-y-5 lg:col-span-2">
                <!-- Profil -->
                <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#2196F3] text-lg font-bold text-white">
                            {{ initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="mb-1 flex flex-wrap items-center gap-2.5">
                                <h2 class="text-lg font-bold text-gray-900">{{ employee.user?.name ?? '—' }}</h2>
                                <span
                                    :class="[
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                        isActive
                                            ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                            : 'border-gray-200 bg-gray-100 text-gray-500',
                                    ]"
                                >
                                    {{ isActive ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ employee.position }}</p>
                            <p class="mt-0.5 font-mono text-xs text-gray-400">{{ employee.employee_number }}</p>
                        </div>
                    </div>
                </div>

                <!-- Informasi Akun -->
                <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                    <div class="flex items-center gap-2.5 border-b border-gray-100 px-5 py-4">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h3 class="text-sm font-semibold text-gray-800">Informasi Akun</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Nama Lengkap</p>
                            <p class="text-sm font-medium text-gray-800">{{ employee.user?.name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Email</p>
                            <p class="text-sm text-gray-800">{{ employee.user?.email ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Role</p>
                            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-[#2196F3]">
                                Employee
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Karyawan -->
                <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                    <div class="flex items-center gap-2.5 border-b border-gray-100 px-5 py-4">
                        <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                        <h3 class="text-sm font-semibold text-gray-800">Informasi Karyawan</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Nomor Induk</p>
                            <p class="font-mono text-sm text-gray-800">{{ employee.employee_number }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Jabatan</p>
                            <p class="text-sm text-gray-800">{{ employee.position }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Departemen</p>
                            <p class="text-sm text-gray-800">{{ employee.department?.name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Tanggal Masuk</p>
                            <p class="text-sm text-gray-800">{{ formatDate(employee.hire_date) }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Jenis Kelamin</p>
                            <p class="text-sm text-gray-800">{{ genderLabel(employee.gender) }}</p>
                        </div>
                        <div>
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Nomor Telepon</p>
                            <p class="text-sm text-gray-800">{{ employee.phone ?? '—' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Alamat</p>
                            <p class="text-sm text-gray-800">{{ employee.address ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Aksi -->
            <div class="space-y-4">
                <div class="space-y-2.5 rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <h3 class="mb-2 text-sm font-semibold text-gray-800">Aksi</h3>
                    <Link
                        :href="`/admin/employees/${employee.id}/edit`"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#2196F3] py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                            />
                        </svg>
                        Edit Data Karyawan
                    </Link>
                    <button
                        @click="showToggleModal = true"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border py-2.5 text-xs font-semibold transition"
                        :class="
                            isActive
                                ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100'
                                : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
                        "
                    >
                        {{ isActive ? 'Nonaktifkan Karyawan' : 'Aktifkan Karyawan' }}
                    </button>
                    <Link
                        href="/admin/employees"
                        class="flex w-full items-center justify-center rounded-lg border border-gray-200 py-2.5 text-xs font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Kembali ke Daftar
                    </Link>
                </div>

                <!-- Ringkasan -->
                <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <h3 class="mb-3 text-sm font-semibold text-gray-800">Ringkasan</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status</span>
                            <span :class="isActive ? 'font-semibold text-emerald-600' : 'text-gray-500'">
                                {{ isActive ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Departemen</span>
                            <span class="text-right text-gray-800">{{ employee.department?.name ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Masuk Kerja</span>
                            <span class="text-gray-800">{{ formatDate(employee.hire_date) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Toggle Status -->
        <Teleport to="body">
            <div v-if="showToggleModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow-xl">
                    <div :class="['mb-4 flex h-11 w-11 items-center justify-center rounded-full', isActive ? 'bg-amber-100' : 'bg-emerald-100']">
                        <svg
                            :class="['h-5 w-5', isActive ? 'text-amber-600' : 'text-emerald-600']"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-1.5 text-base font-bold text-gray-900">
                        {{ isActive ? 'Nonaktifkan Karyawan' : 'Aktifkan Karyawan' }}
                    </h3>
                    <p class="mb-5 text-sm text-gray-600">
                        <template v-if="isActive">
                            Nonaktifkan <strong>{{ employee.user?.name }}</strong>? Karyawan tidak dapat melakukan absensi.
                        </template>
                        <template v-else>
                            Aktifkan kembali <strong>{{ employee.user?.name }}</strong>?
                        </template>
                    </p>
                    <div class="flex justify-end gap-2.5">
                        <button
                            @click="showToggleModal = false"
                            class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </button>
                        <button
                            @click="confirmToggle"
                            :disabled="toggling"
                            :class="[
                                'cursor-pointer rounded-lg px-4 py-2 text-xs font-semibold text-white disabled:opacity-50 disabled:cursor-not-allowed',
                                isActive ? 'bg-amber-500 hover:bg-amber-600' : 'bg-[#00C48C] hover:opacity-90',
                            ]"
                        >
                            {{ toggling ? 'Memproses...' : isActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>
