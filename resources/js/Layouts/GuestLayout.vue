<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
        <div
        class="min-h-screen flex flex-col justify-center bg-gradient-to-br from-slate-50 to-gray-50 px-4 py-12 sm:px-6 lg:px-8"
    >
        <div>
            <Link href="/">
                <ApplicationLogo class="h-12 w-auto fill-slate-800 drop-shadow-md" />
            </Link>
        </div>

        <div
            class="mt-8 w-full max-w-md mx-auto overflow-hidden bg-white/80 backdrop-blur-sm border border-slate-200/50 shadow-xl rounded-2xl"
        >
            <slot />
        </div>
    </div>
</template>
