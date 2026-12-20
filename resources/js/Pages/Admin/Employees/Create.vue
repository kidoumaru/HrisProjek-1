<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ departments: Array });

const form = useForm({
    name: '',
    email: '',
    password: '',
    employee_number: '',
    phone: '',
    gender: '',
    address: '',
    department_id: '',
    position: '',
    hire_date: '',
    employment_status: 'active',
});

const submit = () => form.post('/admin/employees');
</script>

<template>
    <AdminLayout>
        <template #title>Tambah Karyawan</template>
        <template #breadcrumb>
            <Link href="/admin/employees" class="hover:underline">Master Karyawan</Link>
            <span class="mx-1.5 text-gray-400">/</span>
            <span class="text-gray-500">Tambah Karyawan</span>
        </template>

        <form @submit.prevent="submit">
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                <!-- Kolom Kiri -->
                <div class="space-y-5 lg:col-span-2">
                    <!-- Kartu Akun Login -->
                    <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                        <div class="flex items-center gap-2.5 border-b border-gray-100 px-5 py-4">
                            <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                            <h2 class="text-sm font-semibold text-gray-800">Akun Login</h2>
                        </div>
                        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Nama lengkap karyawan"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.name ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="email@perusahaan.com"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.email ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.password ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Data Karyawan -->
                    <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                        <div class="flex items-center gap-2.5 border-b border-gray-100 px-5 py-4">
                            <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                            <h2 class="text-sm font-semibold text-gray-800">Data Karyawan</h2>
                        </div>
                        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Nomor Induk <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.employee_number"
                                    type="text"
                                    placeholder="EMP001"
                                    class="w-full rounded-lg border px-3.5 py-2 font-mono text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.employee_number ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.employee_number" class="mt-1 text-xs text-red-600">{{ form.errors.employee_number }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Jabatan <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.position"
                                    type="text"
                                    placeholder="Contoh: Staff IT"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.position ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.position" class="mt-1 text-xs text-red-600">{{ form.errors.position }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">Departemen</label>
                                <select
                                    v-model="form.department_id"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                >
                                    <option value="">— Pilih Departemen —</option>
                                    <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Tanggal Masuk <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.hire_date"
                                    type="date"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.hire_date ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.hire_date" class="mt-1 text-xs text-red-600">{{ form.errors.hire_date }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">Jenis Kelamin</label>
                                <select
                                    v-model="form.gender"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                >
                                    <option value="">— Pilih —</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select
                                    v-model="form.employment_status"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                >
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">Nomor Telepon</label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    placeholder="081234567890"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">Alamat</label>
                                <textarea
                                    v-model="form.address"
                                    rows="3"
                                    placeholder="Alamat lengkap"
                                    class="w-full resize-none rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Aksi -->
                <div class="space-y-4">
                    <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                        <h3 class="mb-3 text-sm font-semibold text-gray-800">Aksi</h3>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="mb-2.5 w-full cursor-pointer rounded-lg bg-[#2196F3] py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2] disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Karyawan' }}
                        </button>
                        <Link
                            href="/admin/employees"
                            class="block w-full rounded-lg border border-gray-200 py-2.5 text-center text-xs font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </Link>
                    </div>
                    <div class="space-y-1 rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs text-blue-700">
                        <p class="mb-1.5 font-semibold">Catatan</p>
                        <p>• Email dan nomor induk harus unik.</p>
                        <p>• Akun login dibuat otomatis.</p>
                        <p>• Role karyawan: <em>employee</em>.</p>
                    </div>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
