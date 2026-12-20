<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import EmployeeLayout from '@/Layouts/EmployeeLayout.vue';

const today = new Date().toISOString().split('T')[0];

const form = useForm({
    leave_type: '',
    start_date: '',
    end_date: '',
    reason: '',
});

const submit = () => form.post('/employee/leave');
</script>

<template>
    <EmployeeLayout>
        <template #title>Pengajuan Cuti</template>
        <template #breadcrumb>
            <Link href="/employee/leave" class="hover:underline">Riwayat Cuti</Link>
            <span class="mx-1.5 text-gray-400">/</span>
            <span class="text-gray-500">Pengajuan Baru</span>
        </template>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <!-- Form -->
            <div class="lg:col-span-2">
                <form @submit.prevent="submit">
                    <div class="overflow-hidden rounded-lg border border-gray-200/80 bg-white shadow-xs">
                        <div class="flex items-center gap-2.5 border-b border-gray-100 px-5 py-4">
                            <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                            <h2 class="text-sm font-semibold text-gray-800">Detail Pengajuan</h2>
                        </div>
                        <div class="space-y-4 p-5">
                            <!-- Jenis Cuti -->
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Jenis Cuti <span class="text-red-500">*</span>
                                </label>
                                <select
                                    v-model="form.leave_type"
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.leave_type ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                >
                                    <option value="">— Pilih Jenis Cuti —</option>
                                    <option value="tahunan">Cuti Tahunan</option>
                                    <option value="sakit">Cuti Sakit</option>
                                    <option value="pribadi">Cuti Pribadi</option>
                                </select>
                                <p v-if="form.errors.leave_type" class="mt-1 text-xs text-red-600">{{ form.errors.leave_type }}</p>
                            </div>

                            <!-- Tanggal -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                        Tanggal Mulai <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="form.start_date"
                                        type="date"
                                        :min="today"
                                        class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                        :class="form.errors.start_date ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                    />
                                    <p v-if="form.errors.start_date" class="mt-1 text-xs text-red-600">{{ form.errors.start_date }}</p>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                        Tanggal Selesai <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="form.end_date"
                                        type="date"
                                        :min="form.start_date || today"
                                        class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                        :class="form.errors.end_date ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                    />
                                    <p v-if="form.errors.end_date" class="mt-1 text-xs text-red-600">{{ form.errors.end_date }}</p>
                                </div>
                            </div>

                            <!-- Alasan -->
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-gray-700">
                                    Alasan <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    v-model="form.reason"
                                    rows="4"
                                    placeholder="Jelaskan alasan pengajuan cuti..."
                                    class="w-full resize-none rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                    :class="form.errors.reason ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white'"
                                />
                                <p v-if="form.errors.reason" class="mt-1 text-xs text-red-600">{{ form.errors.reason }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Aksi Mobile -->
                    <div class="mt-4 flex gap-3 lg:hidden">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 cursor-pointer rounded-lg bg-[#2196F3] py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2] disabled:opacity-50"
                        >
                            {{ form.processing ? 'Mengirim...' : 'Kirim Pengajuan' }}
                        </button>
                        <Link
                            href="/employee/leave"
                            class="flex-1 rounded-lg border border-gray-200 py-2.5 text-center text-xs font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </Link>
                    </div>
                </form>
            </div>

            <!-- Panel Aksi Desktop -->
            <div class="hidden space-y-4 lg:block">
                <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <h3 class="mb-3 text-sm font-semibold text-gray-800">Aksi</h3>
                    <button
                        type="button"
                        @click="submit"
                        :disabled="form.processing"
                        class="mb-2.5 w-full cursor-pointer rounded-lg bg-[#2196F3] py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2] disabled:opacity-50"
                    >
                        {{ form.processing ? 'Mengirim...' : 'Kirim Pengajuan' }}
                    </button>
                    <Link
                        href="/employee/leave"
                        class="block w-full rounded-lg border border-gray-200 py-2.5 text-center text-xs font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Batal
                    </Link>
                </div>
                <div class="space-y-1 rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs text-blue-700">
                    <p class="mb-1.5 font-semibold">Catatan</p>
                    <p>• Status awal: <strong>Pending</strong>.</p>
                    <p>• Admin HR akan memproses pengajuan.</p>
                    <p>• Tanggal mulai minimal hari ini.</p>
                </div>
            </div>
        </div>
    </EmployeeLayout>
</template>
