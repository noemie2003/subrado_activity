<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import { Link, router } from '@inertiajs/vue3'

defineProps({ inventories: Object })

function destroy(id) {
    if (confirm('Delete this inventory record?')) {
        router.delete(`/inventories/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <template #title>Inventories</template>

        <div class="card overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Product</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Supplier</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Location</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Qty</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Reorder</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Last Restocked</th>
                        <th class="px-5 py-3 text-right font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="inv in inventories.data"
                        :key="inv.id"
                        class="hover:bg-gray-50 transition-colors"
                        :class="inv.low_stock ? 'bg-red-50/30' : ''"
                    >
                        <td class="px-5 py-3 font-medium text-gray-900">
                            <Link :href="`/products/${inv.product?.id}`" class="hover:text-brand-600">
                                {{ inv.product?.name }}
                            </Link>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ inv.product?.supplier?.name }}</td>
                        <td class="px-5 py-3 text-gray-600 text-xs">{{ inv.location }}</td>
                        <td class="px-5 py-3 font-semibold text-gray-800">{{ inv.quantity }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ inv.reorder_level }}</td>
                        <td class="px-5 py-3">
                            <span :class="inv.low_stock ? 'badge-low' : 'badge-ok'">
                                {{ inv.low_stock ? '⚠ Low Stock' : 'OK' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500 text-xs">
                            {{ inv.last_restocked_at
                                ? new Date(inv.last_restocked_at).toLocaleDateString()
                                : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <Link :href="`/inventories/${inv.id}`"      class="btn-secondary text-xs px-3 py-1.5">View</Link>
                                <Link :href="`/inventories/${inv.id}/edit`" class="btn-secondary text-xs px-3 py-1.5">Adjust</Link>
                                <button @click="destroy(inv.id)"           class="btn-danger   text-xs px-3 py-1.5">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!inventories.data.length">
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">No inventory records found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="inventories.links" class="mt-5" />
    </AppLayout>
</template>
