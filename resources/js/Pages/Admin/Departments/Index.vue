<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ departments: Array });

const showAddModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const selected = ref(null);
const deleting = ref(false);

const addForm = useForm({ name: '', description: '' });
const editForm = useForm({ name: '', description: '' });

const openEdit = (d) => {
    selected.value = d;
    editForm.name = d.name;
    editForm.description = d.description ?? '';
    showEditModal.value = true;
};

const openDelete = (d) => {
    selected.value = d;
    showDeleteModal.value = true;
};

const submitAdd = () =>
    addForm.post('/admin/departments', {
        onSuccess: () => {
            showAddModal.value = false;
            addForm.reset();
        },
    });

const submitEdit = () =>
    editForm.put(`/admin/departments/${selected.value.id}`, {
        onSuccess: () => {
            showEditModal.value = false;
        },
    });

const submitDelete = () => {
    if (deleting.value) return;
    deleting.value = true;
    router.delete(`/admin/departments/${selected.value.id}`, {
        onSuccess: () => {
            showDeleteModal.value = false;
        },
        onFinish: () => {
            deleting.value = false;
        },
    });
};
</script>

<template>
    <AdminLayout>
        <template #title>Departemen</template>
        <template #breadcrumb>Dashboard / Departemen</template>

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
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="h-5 w-1 rounded-full bg-[#080B38]"></span>
                    <h2 class="text-sm font-semibold text-gray-800">
                        Daftar Departemen
                        <span class="font-normal text-gray-400">| {{ departments.length }} terdaftar</span>
                    </h2>
                </div>
                <button
                    @click="showAddModal = true"
                    class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1976D2]"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Departemen
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50/70">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Nama Departemen</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Deskripsi</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600">Jumlah Karyawan</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr v-if="departments.length === 0">
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-gray-400">Belum ada departemen.</td>
                        </tr>
                        <tr v-for="d in departments" :key="d.id" class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#00C48C] text-xs font-bold text-white">
                                        {{ d.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ d.name }}</span>
                                </div>
                            </td>
                            <td class="max-w-xs truncate px-5 py-3.5 text-sm text-gray-600">{{ d.description || '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-[#2196F3]">
                                    {{ d.employees_count }} karyawan
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button
                                        @click="openEdit(d)"
                                        class="cursor-pointer rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-[#2196F3] hover:bg-blue-100"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="openDelete(d)"
                                        class="cursor-pointer rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-100"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <Teleport to="body">
            <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-md overflow-hidden rounded-lg bg-white shadow-xl">
                    <div class="bg-[#080B38] px-6 py-4 text-white">
                        <h3 class="text-sm font-semibold">Tambah Departemen</h3>
                    </div>
                    <form @submit.prevent="submitAdd" class="space-y-4 p-6">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Nama <span class="text-red-500">*</span></label>
                            <input
                                v-model="addForm.name"
                                type="text"
                                placeholder="Nama departemen"
                                class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                :class="addForm.errors.name ? 'border-red-400 bg-red-50' : 'border-gray-200'"
                            />
                            <p v-if="addForm.errors.name" class="mt-1 text-xs text-red-600">{{ addForm.errors.name }}</p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Deskripsi</label>
                            <textarea
                                v-model="addForm.description"
                                rows="3"
                                placeholder="Deskripsi singkat (opsional)"
                                class="w-full resize-none rounded-lg border border-gray-200 px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                            />
                        </div>
                        <div class="flex justify-end gap-2.5 pt-2">
                            <button
                                type="button"
                                @click="showAddModal = false"
                                class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="addForm.processing"
                                class="cursor-pointer rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1976D2] disabled:opacity-50"
                            >
                                {{ addForm.processing ? 'Menyimpan...' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- Modal Edit -->
        <Teleport to="body">
            <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-md overflow-hidden rounded-lg bg-white shadow-xl">
                    <div class="bg-[#080B38] px-6 py-4 text-white">
                        <h3 class="text-sm font-semibold">Edit Departemen</h3>
                    </div>
                    <form @submit.prevent="submitEdit" class="space-y-4 p-6">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Nama <span class="text-red-500">*</span></label>
                            <input
                                v-model="editForm.name"
                                type="text"
                                class="w-full rounded-lg border px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                                :class="editForm.errors.name ? 'border-red-400 bg-red-50' : 'border-gray-200'"
                            />
                            <p v-if="editForm.errors.name" class="mt-1 text-xs text-red-600">{{ editForm.errors.name }}</p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700">Deskripsi</label>
                            <textarea
                                v-model="editForm.description"
                                rows="3"
                                class="w-full resize-none rounded-lg border border-gray-200 px-3.5 py-2 text-sm focus:border-[#2196F3] focus:outline-none focus:ring-1 focus:ring-[#2196F3]"
                            />
                        </div>
                        <div class="flex justify-end gap-2.5 pt-2">
                            <button
                                type="button"
                                @click="showEditModal = false"
                                class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="editForm.processing"
                                class="cursor-pointer rounded-lg bg-[#2196F3] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1976D2] disabled:opacity-50"
                            >
                                {{ editForm.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

        <!-- Modal Hapus -->
        <Teleport to="body">
            <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow-xl">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-red-100">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-1.5 text-base font-bold text-gray-900">Hapus Departemen</h3>
                    <p class="mb-5 text-sm text-gray-600">
                        Hapus <strong>{{ selected?.name }}</strong>? Karyawan yang tergabung tidak akan dihapus, tetapi departemennya akan dikosongkan.
                    </p>
                    <div class="flex justify-end gap-2.5">
                        <button
                            @click="showDeleteModal = false"
                            class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Batal
                        </button>
                        <button
                            @click="submitDelete"
                            :disabled="deleting"
                            class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ deleting ? 'Menghapus...' : 'Ya, Hapus' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>
