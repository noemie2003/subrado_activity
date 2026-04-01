<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Pagination.vue'
import SearchInput from '@/Components/SearchInput.vue'
import FilterDropdown from '@/Components/FilterDropdown.vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

const props = defineProps({ 
    products: Object,
    filters: Object
})

const search = ref(props.filters.search || '')
const category = ref(props.filters.category || '')

const categories = [
    { value: '', label: 'All Categories' },
    { value: 'Electronics', label: 'Electronics' },
    { value: 'Office Supplies', label: 'Office Supplies' },
    { value: 'Furniture', label: 'Furniture' },
    { value: 'Machinery', label: 'Machinery' },
    { value: 'Raw Materials', label: 'Raw Materials' },
    { value: 'Packaging', label: 'Packaging' },
    { value: 'Safety Equipment', label: 'Safety Equipment' },
    { value: 'Tools', label: 'Tools' },
    { value: 'Chemicals', label: 'Chemicals' },
    { value: 'Apparel', label: 'Apparel' },
]

function performSearch() {
    router.get(
        '/products',
        { 
            search: search.value,
            category: category.value,
            page: 1 
        },
        { preserveState: true }
    )
}

watch([search, category], () => {
    performSearch()
})

function destroy(id) {
    if (confirm('Delete this product? Its inventory record will also be removed.')) {
        router.delete(`/products/${id}`)
    }
}
</script>

<template>
    <AppLayout>
        <template #title>Products</template>
        <template #actions>
            <Link href="/products/create" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Product
            </Link>
        </template>

        <!-- Filters -->
        <div class="card p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <SearchInput 
                        v-model="search" 
                        placeholder="Search products by name or SKU..."
                    />
                </div>
                <div>
                    <FilterDropdown 
                        v-model="category"
                        :options="categories"
                        label="Category"
                    />
                </div>
            </div>
        </div>

        <!-- Results Summary -->
        <div v-if="search || category" class="mb-4 text-sm text-gray-600">
            Showing {{ products.data.length }} of {{ products.total }} results
            <span v-if="search"> for "<strong>{{ search }}</strong>"</span>
            <span v-if="category"> in <strong>{{ category }}</strong></span>
        </div>

        <div class="card overflow-hidden">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-slate-100 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600 uppercase tracking-wider">Product</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">SKU</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Supplier</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Category</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Price</th>
                        <th class="px-5 py-3 text-left font-medium text-gray-500">Stock</th>
                        <th class="px-5 py-3 text-right font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="p in products.data" :key="p.id" class="hover:bg-gray-50 transition-colors animate-fade-in">
                        <td class="px-5 py-3 font-medium text-slate-900">{{ p.name }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ p.sku }}</td>
                        <td class="px-5 py-3 text-slate-700">
                            <Link :href="`/suppliers/${p.supplier?.id}`" class="hover:text-brand-300">
                                {{ p.supplier?.name }}
                            </Link>
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ p.category }}</td>
                        <td class="px-5 py-3 text-slate-800 font-semibold">₱{{ Number(p.price).toFixed(2) }}</td>
                        <td class="px-5 py-3">
                            <span :class="p.inventory?.low_stock ? 'badge-low' : 'badge-ok'">
                                {{ p.inventory?.quantity ?? 0 }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <Link :href="`/products/${p.id}`"      class="btn-secondary text-xs px-3 py-1.5">View</Link>
                                <Link :href="`/products/${p.id}/edit`" class="btn-secondary text-xs px-3 py-1.5">Edit</Link>
                                <button @click="destroy(p.id)"        class="btn-danger   text-xs px-3 py-1.5">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!products.data.length">
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-lg font-medium text-gray-600">No products found</p>
                                <p class="text-sm text-gray-500 mt-1">Try adjusting your search or filters</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="products.links" class="mt-5" />

        <p class="text-xs text-gray-500 mt-2">Showing page {{ products.current_page }} of {{ products.last_page }}, {{ products.total }} total products</p>
    </AppLayout>
</template>
