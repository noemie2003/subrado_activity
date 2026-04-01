<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

defineProps({
    inventory: Object,
})

const form = useForm({
    quantity: 1,
})

const restock = () => {
    form.post(route('inventories.restock', inventory.id), {
        onSuccess: () => {
            form.reset()
        }
    })
}
</script>

<template>
    <AppLayout>
        <template #title>Inventory Details</template>
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Inventory Details</h2>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Product</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.product?.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SKU</label>
                        <p class="mt-1 text-sm text-gray-900 font-mono">{{ inventory.product?.sku }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Supplier</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.product?.supplier?.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Current Quantity</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.quantity }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reorder Level</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.reorder_level }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Location</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.location }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Last Restocked</label>
                        <p class="mt-1 text-sm text-gray-900">{{ inventory.last_restocked_at ? new Date(inventory.last_restocked_at).toLocaleDateString() : 'Never' }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Restock Inventory</h3>
                <form @submit.prevent="restock" class="space-y-4">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Additional Quantity</label>
                        <input
                            id="quantity"
                            v-model="form.quantity"
                            type="number"
                            min="1"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            required
                        />
                    </div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25"
                    >
                        <span v-if="form.processing">Restocking...</span>
                        <span v-else>Restock</span>
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>