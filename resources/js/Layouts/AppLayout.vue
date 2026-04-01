<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const page  = usePage()
const flash = computed(() => page.props.flash ?? {})
const open  = ref(false)

const nav = [
    { label: 'Dashboard',   href: '/',             icon: 'grid' },
    { label: 'Suppliers',   href: '/suppliers',    icon: 'truck' },
    { label: 'Products',    href: '/products',     icon: 'box' },
    { label: 'Inventories', href: '/inventories',  icon: 'archive' },
]

const icons = {
    grid:    'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
    truck:   'M1 3a1 1 0 011-1h12a1 1 0 011 1v7a1 1 0 01-1 1H2a1 1 0 01-1-1V3zm14 0v5h2l1 3v2h-1a2 2 0 11-4 0H7a2 2 0 11-4 0H2v-2l1-3h12V3z',
    box:     'M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z',
    archive: 'M5 4a2 2 0 012-2h6a2 2 0 012 2v1H5V4zM3 7a2 2 0 012-2h10a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm5 4a1 1 0 102 0V9a1 1 0 10-2 0v2z',
}
</script>

<template>
    <div class="min-h-screen flex bg-slate-100">

        <!-- Sidebar -->
        <aside class="hidden md:flex flex-col w-72 bg-gradient-to-b from-brand-950 to-brand-900 text-white shrink-0 shadow-2xl ring-1 ring-white/10">
            <!-- Logo -->
            <div class="flex items-center gap-3 px-6 py-6 border-b border-white/10">
                <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center font-bold text-base shadow-lg ring-1 ring-white/20">IO</div>
                <span class="text-lg font-semibold tracking-tight">InventoryOS</span>
            </div>

            <!-- Nav -->
            <nav class="flex-1 px-3 py-4 space-y-1">
                <Link
                    v-for="item in nav"
                    :key="item.href"
                    :href="item.href"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
                    :class="$page.url.startsWith(item.href) && item.href !== '/'
                        ? 'bg-brand-600 text-white'
                        : $page.url === '/' && item.href === '/'
                            ? 'bg-brand-600 text-white'
                            : 'text-white/70 hover:bg-white/10 hover:text-white'"
                >
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path :d="icons[item.icon]" />
                    </svg>
                    {{ item.label }}
                </Link>
            </nav>

            <!-- Public API note -->
            <div class="px-4 py-4 border-t border-white/10">
                <p class="text-xs text-white/40 font-mono">GET /api/products</p>
                <p class="text-xs text-white/30">Public API available</p>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top bar -->
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shrink-0 shadow-sm">
                <div>
                    <h1 class="text-xl font-semibold text-slate-900">
                        <slot name="title">Dashboard</slot>
                    </h1>
                    <p class="text-xs text-gray-500">Inventory management at a glance</p>
                </div>
                <div class="flex items-center gap-3">
                    <slot name="actions" />
                </div>
            </header>

            <!-- Flash messages -->
            <div v-if="flash.success || flash.error" class="px-6 pt-4">
                <div
                    v-if="flash.success"
                    class="flex items-center gap-2 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm"
                >
                    <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ flash.success }}
                </div>
                <div
                    v-if="flash.error"
                    class="flex items-center gap-2 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm"
                >
                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ flash.error }}
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 px-6 py-6 overflow-y-auto">
                <slot />
            </main>
        </div>
    </div>
</template>
