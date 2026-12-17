<script setup>
import { router } from '@inertiajs/vue3';

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen bg-gray-100 p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Dashboard Admin HR
                </h1>
                <p class="mt-2 text-gray-600">
                    Selamat datang di panel administrasi HRISKU.
                </p>
            </div>

            <button
                @click="logout"
                class="rounded-lg bg-red-600 px-5 py-2 font-semibold text-white hover:bg-red-700"
            >
                Logout
            </button>
        </div>
    </div>
</template>
