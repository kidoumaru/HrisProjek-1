<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    email: '',
    password: '',
});

const submit = () => {
    form.post('/login');
};
</script>

<template>
    <Head title="Login" />

    <div class="flex min-h-screen w-full bg-white">
        <!-- Panel Kiri: Branding & Ilustrasi (42%) -->
        <div class="hidden lg:flex lg:w-[42%] flex-col justify-between bg-white px-12 py-12 xl:px-16 xl:py-14">
            <div>
                <h1 class="text-[26px] font-bold leading-snug tracking-tight text-[#1E3A5F]">
                    Human Resource Information<br />System
                </h1>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-gray-500">
                    Akses terpusat untuk mengelola data karyawan, absensi, dan pengajuan cuti perusahaan.
                </p>
            </div>

            <!-- Ilustrasi Kolaborasi Tim -->
            <div class="my-auto flex items-center justify-center py-8">
                <svg viewBox="0 0 420 310" class="w-full max-w-[340px]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Latar belakang blob abu-abu lembut -->
                    <path d="M72 178C56 126 98 62 162 52C226 42 292 64 328 112C364 160 356 230 302 252C248 274 110 264 72 178Z" fill="#F1F5F9" />

                    <!-- Tripod papan -->
                    <line x1="210" y1="186" x2="182" y2="246" stroke="#334155" stroke-width="4" stroke-linecap="round" />
                    <line x1="210" y1="186" x2="210" y2="242" stroke="#334155" stroke-width="4" stroke-linecap="round" />
                    <line x1="210" y1="186" x2="238" y2="246" stroke="#334155" stroke-width="4" stroke-linecap="round" />

                    <!-- Papan presentasi utama (navy gelap) -->
                    <rect x="122" y="72" width="176" height="116" rx="6" fill="#0F2A4A" />
                    <rect x="132" y="84" width="156" height="92" rx="3" fill="#163B66" />

                    <!-- Grafik & elemen di papan -->
                    <path d="M146 152L162 134L176 142L194 118" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="194" cy="118" r="3" fill="#93C5FD" />
                    <rect x="146" y="158" width="10" height="10" rx="1.5" fill="#3B82F6" opacity="0.8" />
                    <rect x="160" y="152" width="10" height="16" rx="1.5" fill="#3B82F6" opacity="0.8" />
                    <rect x="174" y="146" width="10" height="22" rx="1.5" fill="#60A5FA" opacity="0.9" />
                    <rect x="188" y="140" width="10" height="28" rx="1.5" fill="#93C5FD" />

                    <!-- Lingkaran & garis abstrak di papan -->
                    <circle cx="242" cy="134" r="18" stroke="#60A5FA" stroke-width="2" stroke-dasharray="4 3" />
                    <line x1="216" y1="112" x2="268" y2="112" stroke="#60A5FA" stroke-width="2" opacity="0.5" />
                    <line x1="216" y1="164" x2="268" y2="164" stroke="#60A5FA" stroke-width="2" opacity="0.5" />

                    <!-- Kartu/bubble mengambang di papan -->
                    <rect x="142" y="54" width="66" height="22" rx="4" fill="#3B82F6" />
                    <line x1="152" y1="65" x2="196" y2="65" stroke="#DBEAFE" stroke-width="3" stroke-linecap="round" />
                    <rect x="234" y="64" width="60" height="20" rx="4" fill="#F59E0B" />
                    <line x1="244" y1="74" x2="282" y2="74" stroke="#FEF3C7" stroke-width="3" stroke-linecap="round" />
                    <rect x="242" y="176" width="48" height="16" rx="3" fill="#EF4444" opacity="0.9" />

                    <!-- Orang 1 (Kiri - Wanita presentasi) -->
                    <circle cx="96" cy="126" r="10" fill="#FDBA74" />
                    <path d="M88 122C88 115 104 115 104 122C104 118 98 114 92 117Z" fill="#EA580C" />
                    <path d="M84 140C84 136 108 136 108 140L114 188H78L84 140Z" fill="#BE185D" />
                    <line x1="106" y1="146" x2="136" y2="136" stroke="#FDBA74" stroke-width="4" stroke-linecap="round" />
                    <line x1="90" y1="188" x2="86" y2="236" stroke="#334155" stroke-width="4" stroke-linecap="round" />
                    <line x1="102" y1="188" x2="106" y2="236" stroke="#334155" stroke-width="4" stroke-linecap="round" />

                    <!-- Orang 2 (Kanan - Pria menunjuk) -->
                    <circle cx="322" cy="122" r="10" fill="#FDBA74" />
                    <path d="M313 118C315 112 329 112 331 118Z" fill="#1E293B" />
                    <rect x="309" y="135" width="26" height="44" rx="6" fill="#F59E0B" />
                    <line x1="310" y1="144" x2="282" y2="152" stroke="#FDBA74" stroke-width="4" stroke-linecap="round" />
                    <line x1="315" y1="179" x2="312" y2="236" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round" />
                    <line x1="329" y1="179" x2="334" y2="236" stroke="#0F766E" stroke-width="4.5" stroke-linecap="round" />

                    <!-- Orang 3 (Tengah bawah - Duduk santai) -->
                    <circle cx="232" cy="186" r="9.5" fill="#FDBA74" />
                    <rect x="220" y="198" width="24" height="32" rx="6" fill="#84CC16" />
                    <path d="M222 228L186 254L194 264" stroke="#2563EB" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M236 228L216 266" stroke="#1D4ED8" stroke-width="5" stroke-linecap="round" />

                    <!-- Garis lantai -->
                    <line x1="60" y1="238" x2="364" y2="238" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>

            <div class="text-xs text-gray-400">
                &copy; {{ new Date().getFullYear() }} HRISKU
            </div>
        </div>

        <!-- Panel Kanan: Form Login (58%) -->
        <div class="flex flex-1 flex-col items-center justify-center bg-[#629A77] px-6 py-12 sm:px-12">
            <!-- Branding Mobile -->
            <div class="mb-8 text-center lg:hidden">
                <h1 class="text-2xl font-bold text-white">HRISKU</h1>
                <p class="mt-1 text-xs text-white/80">Human Resource Information System</p>
            </div>

            <div class="w-full max-w-[360px]">
                <h2 class="text-xl font-semibold text-white">Login</h2>
                <div class="mt-1.5 mb-7 h-0.5 w-7 rounded-full bg-white"></div>

                <form @submit.prevent="submit" class="space-y-3.5">
                    <div>
                        <input
                            v-model="form.email"
                            type="email"
                            placeholder="Email"
                            autocomplete="email"
                            class="w-full rounded border-0 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 shadow-xs focus:outline-none focus:ring-2 focus:ring-white/60"
                            :class="{ 'ring-2 ring-red-300': form.errors.email }"
                        />
                        <p v-if="form.errors.email" class="mt-1.5 text-xs font-medium text-red-100">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <input
                            v-model="form.password"
                            type="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            class="w-full rounded border-0 bg-white px-4 py-3 text-sm text-gray-800 placeholder-gray-400 shadow-xs focus:outline-none focus:ring-2 focus:ring-white/60"
                            :class="{ 'ring-2 ring-red-300': form.errors.password }"
                        />
                        <p v-if="form.errors.password" class="mt-1.5 text-xs font-medium text-red-100">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="pt-1.5">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center justify-center rounded bg-white px-7 py-2.5 text-sm font-semibold text-gray-700 shadow-xs transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white/60 disabled:opacity-60 cursor-pointer"
                        >
                            {{ form.processing ? 'Memproses...' : 'Login' }}
                        </button>
                    </div>
                </form>

                <div class="mt-10 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-white/75">
                    <span class="font-medium text-white/60">HRISKU</span>
                    <span>Human Resource Information System</span>
                </div>
            </div>
        </div>
    </div>
</template>
