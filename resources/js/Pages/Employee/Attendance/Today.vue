<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import EmployeeLayout from '@/Layouts/EmployeeLayout.vue';

const props = defineProps({ attendance: Object, today: String });
const page = usePage();

const hasCheckedIn = computed(() => !!props.attendance);
const hasCheckedOut = computed(() => !!props.attendance?.check_out);

const statusLabel = computed(() => {
    if (!hasCheckedIn.value) return 'Belum Check-in';
    return props.attendance.status === 'hadir' ? 'Hadir' : 'Terlambat';
});
const statusBg = computed(() => {
    if (!hasCheckedIn.value) return '#64748B';
    return props.attendance.status === 'hadir' ? '#00C48C' : '#FFB822';
});

const todayFmt = computed(() => {
    if (!props.today) return '';
    return new Date(props.today).toLocaleDateString('id-ID', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
    });
});

const checkingIn = ref(false);
const checkingOut = ref(false);

const checkIn = () => {
    if (checkingIn.value || hasCheckedIn.value) return;
    checkingIn.value = true;
    router.post('/employee/attendance/check-in', {}, {
        preserveScroll: true,
        onFinish: () => {
            checkingIn.value = false;
        },
    });
};

const checkOut = () => {
    if (checkingOut.value || !hasCheckedIn.value || hasCheckedOut.value) return;
    checkingOut.value = true;
    router.post('/employee/attendance/check-out', {}, {
        preserveScroll: true,
        onFinish: () => {
            checkingOut.value = false;
        },
    });
};
</script>

<template>
    <EmployeeLayout>
        <template #title>Kehadiran</template>
        <template #breadcrumb>Dashboard / Kehadiran</template>

        <!-- Flash -->
        <div
            v-if="page.props.flash?.success"
            class="mb-4 flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        >
            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ page.props.flash.success }}
        </div>
        <div
            v-if="page.props.flash?.error"
            class="mb-4 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        >
            <svg class="h-4 w-4 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M12 5a7 7 0 100 14A7 7 0 0012 5z" />
            </svg>
            {{ page.props.flash.error }}
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <!-- Status Hari Ini -->
            <div class="rounded-lg p-6 text-white shadow-xs" :style="{ backgroundColor: statusBg }">
                <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-white/80">Status Hari Ini</p>
                <p class="mb-1 text-3xl font-bold">{{ statusLabel }}</p>
                <p class="text-sm text-white/80">{{ todayFmt }}</p>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-lg bg-white/20 p-3.5">
                        <p class="mb-1 text-xs text-white/80">Check-in</p>
                        <p class="font-mono text-lg font-bold">{{ attendance?.check_in ?? '—' }}</p>
                    </div>
                    <div class="rounded-lg bg-white/20 p-3.5">
                        <p class="mb-1 text-xs text-white/80">Check-out</p>
                        <p class="font-mono text-lg font-bold">{{ attendance?.check_out ?? '—' }}</p>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="space-y-4">
                <!-- Check-in -->
                <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <div class="mb-4 flex items-center gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
                                />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Check-in</p>
                            <p class="text-xs text-gray-500">Tepat/sebelum 08.00 → Hadir &nbsp;|&nbsp; Setelah 08.00 → Terlambat</p>
                        </div>
                    </div>
                    <button
                        @click="checkIn"
                        :disabled="hasCheckedIn || checkingIn"
                        class="w-full cursor-pointer rounded-lg py-2.5 text-xs font-semibold text-white shadow-xs transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                        :style="{ backgroundColor: hasCheckedIn ? '#94A3B8' : '#00C48C' }"
                    >
                        {{ checkingIn ? 'Memproses Check-in...' : hasCheckedIn ? 'Sudah Check-in' : 'Lakukan Check-in' }}
                    </button>
                </div>

                <!-- Check-out -->
                <div class="rounded-lg border border-gray-200/80 bg-white p-5 shadow-xs">
                    <div class="mb-4 flex items-center gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-[#2196F3]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Check-out</p>
                            <p class="text-xs text-gray-500">Jam pulang 17.00. Hanya dapat dilakukan setelah check-in.</p>
                        </div>
                    </div>
                    <button
                        @click="checkOut"
                        :disabled="!hasCheckedIn || hasCheckedOut || checkingOut"
                        class="w-full cursor-pointer rounded-lg py-2.5 text-xs font-semibold text-white shadow-xs transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                        :style="{ backgroundColor: !hasCheckedIn || hasCheckedOut ? '#94A3B8' : '#2196F3' }"
                    >
                        <span v-if="checkingOut">Memproses Check-out...</span>
                        <span v-else-if="hasCheckedOut">Sudah Check-out</span>
                        <span v-else-if="!hasCheckedIn">Check-in Dulu</span>
                        <span v-else>Lakukan Check-out</span>
                    </button>
                </div>

                <!-- Aturan -->
                <div class="space-y-1 rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs text-blue-700">
                    <p class="mb-1.5 font-semibold">Aturan Kehadiran</p>
                    <p>• Absensi tersedia setiap hari (Senin–Minggu).</p>
                    <p>• Satu kali check-in dan check-out per hari.</p>
                    <p>• Waktu dicatat otomatis oleh sistem.</p>
                </div>
            </div>
        </div>
    </EmployeeLayout>
</template>
