<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);

const sidebarOpen = ref(false);
const sidebarCollapsed = ref(false);
const loggingOut = ref(false);

const toggleMobile = () => {
    sidebarOpen.value = !sidebarOpen.value;
};
const closeMobile = () => {
    sidebarOpen.value = false;
};
const toggleDesktop = () => {
    sidebarCollapsed.value = !sidebarCollapsed.value;
};

const logout = () => {
    if (loggingOut.value) return;
    loggingOut.value = true;
    router.post('/logout', {}, {
        onFinish: () => {
            loggingOut.value = false;
        },
    });
};

const navItems = [
    {
        label: 'Dashboard',
        href: '/admin/dashboard',
        icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    },
    {
        label: 'Master Karyawan',
        href: '/admin/employees',
        icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
    },
    {
        label: 'Departemen',
        href: '/admin/departments',
        icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    },
    {
        label: 'Kehadiran',
        href: '/admin/attendances',
        icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
    },
    {
        label: 'Pengajuan Cuti',
        href: '/admin/leave-requests',
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    },
];

const isActive = (href) => {
    const path = typeof window !== 'undefined' ? window.location.pathname : '';
    return path === href || (href !== '/admin/dashboard' && path.startsWith(href));
};
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-[#F4F6F9]">
        <!-- Overlay Mobile -->
        <transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            leave-active-class="transition-opacity duration-200"
            leave-to-class="opacity-0"
        >
            <div v-if="sidebarOpen" class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="closeMobile" />
        </transition>

        <!-- Sidebar Navy Gelap -->
        <aside
            class="fixed inset-y-0 left-0 z-40 flex flex-col bg-[#080B38] text-white transition-all duration-300 lg:static lg:translate-x-0 shrink-0"
            :class="[
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarCollapsed ? 'w-[68px]' : 'w-[250px]',
            ]"
        >
            <!-- Brand -->
            <div class="flex h-16 shrink-0 items-center justify-center border-b border-white/10 px-4">
                <span v-if="!sidebarCollapsed" class="text-xl font-semibold tracking-wide text-white">HRISKU</span>
                <span v-else class="text-lg font-bold text-white">H</span>
            </div>

            <!-- Profil User -->
            <div
                class="flex shrink-0 flex-col items-center border-b border-white/10 transition-all"
                :class="sidebarCollapsed ? 'py-4 px-2' : 'py-6 px-4'"
            >
                <div
                    class="flex items-center justify-center rounded-full bg-white text-[#080B38] shadow-sm transition-all"
                    :class="sidebarCollapsed ? 'h-10 w-10' : 'h-20 w-20'"
                >
                    <svg
                        :class="sidebarCollapsed ? 'h-5 w-5' : 'h-10 w-10'"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.6"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                    </svg>
                </div>
                <template v-if="!sidebarCollapsed">
                    <p class="mt-3 max-w-full truncate text-sm font-medium text-white">
                        {{ user?.name ?? 'Admin' }}
                    </p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Administrator</p>
                </template>
            </div>

            <!-- Menu Navigasi -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    :title="sidebarCollapsed ? item.label : undefined"
                    @click="closeMobile"
                    class="flex items-center rounded-lg px-3 py-2.5 text-[13px] font-medium transition-colors"
                    :class="[
                        sidebarCollapsed ? 'justify-center' : 'gap-3',
                        isActive(item.href)
                            ? 'bg-[#2196F3] text-white shadow-xs'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white',
                    ]"
                >
                    <svg
                        class="h-[18px] w-[18px] shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon" />
                    </svg>
                    <span v-if="!sidebarCollapsed" class="truncate">{{ item.label }}</span>
                </Link>
            </nav>

            <!-- Logout -->
            <div class="shrink-0 border-t border-white/10 p-3">
                <button
                    @click="logout"
                    :disabled="loggingOut"
                    :title="sidebarCollapsed ? 'Logout' : undefined"
                    class="flex w-full items-center rounded-lg px-3 py-2.5 text-[13px] font-medium text-slate-300 transition-colors hover:bg-red-500/15 hover:text-red-300 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                    :class="sidebarCollapsed ? 'justify-center' : 'gap-3'"
                >
                    <svg
                        class="h-[18px] w-[18px] shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                        />
                    </svg>
                    <span v-if="!sidebarCollapsed">{{ loggingOut ? 'Keluar...' : 'Logout' }}</span>
                </button>
            </div>
        </aside>

        <!-- Area Utama -->
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <!-- Header Putih -->
            <header class="flex h-16 shrink-0 items-center justify-between border-b border-gray-200/80 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button
                        @click="toggleMobile"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 lg:hidden cursor-pointer"
                        aria-label="Menu"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <button
                        @click="toggleDesktop"
                        class="hidden h-9 w-9 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 lg:flex cursor-pointer"
                        aria-label="Toggle sidebar"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <!-- User Info Kanan -->
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            />
                        </svg>
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-[13px] font-semibold text-gray-800">{{ user?.name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-gray-400">Admin HR</p>
                    </div>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6">
                <!-- Judul Halaman & Breadcrumb -->
                <div class="mb-5">
                    <h1 class="text-xl font-semibold text-gray-800">
                        <slot name="title">Dashboard</slot>
                    </h1>
                    <div class="mt-0.5 text-xs text-[#2196F3]">
                        <slot name="breadcrumb">
                            <span><slot name="title">Dashboard</slot></span>
                        </slot>
                    </div>
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>
