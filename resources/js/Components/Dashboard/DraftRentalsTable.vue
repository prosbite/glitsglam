<template>
    <div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-medium text-gray-700">#</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Customer</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Items</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Total</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="r, idx in rentals" :key="r.id" class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-900">{{ idx + 1 }}</td>
                        <td class="py-3 px-4 text-gray-700">
                            <div>{{ formatCustomerName(r.customer) }}</div>
                            <div class="text-sm text-gray-400">{{ r.receipt_number }}</div>
                        </td>
                        <td class="py-3 px-4 text-gray-700">{{ (r.rental_items || []).length }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ formatCurrency(r.total_amount) }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ r.status }}</td>
                        <td class="py-3 px-4 text-gray-700">
                            <a :href="`/rentals/drafts/${r.id}`" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                    <tr v-if="rentals.length === 0" class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-900">No data</td>
                        <td class="py-3 px-4 text-gray-500"></td>
                        <td class="py-3 px-4 text-gray-500"></td>
                        <td class="py-3 px-4 text-gray-500"></td>
                        <td class="py-3 px-4 text-gray-500"></td>
                        <td class="py-3 px-4 text-gray-500"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex items-center justify-between">
            <div class="text-sm text-gray-600">Page {{ meta.current_page }} of {{ meta.last_page }}</div>
            <div class="space-x-2">
                <button @click="goToPage(meta.current_page - 1)" :disabled="!meta.prev_page_url" class="px-3 py-1 bg-gray-100 rounded">Prev</button>
                <button @click="goToPage(meta.current_page + 1)" :disabled="!meta.next_page_url" class="px-3 py-1 bg-gray-100 rounded">Next</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { formatCurrency, formatCustomerName } from '@/Composables/utilities';

const rentals = ref([]);
const meta = ref({ current_page: 1, last_page: 1, prev_page_url: null, next_page_url: null });

const fetchPage = async (page = 1) => {
    try {
        const res = await axios.get(`/api/draft-rentals?page=${page}`);
        rentals.value = res.data.data || [];
        meta.value = res.data.meta || { current_page: 1, last_page: 1 };
    } catch (e) {
        rentals.value = [];
        meta.value = { current_page: 1, last_page: 1 };
    }
};

const goToPage = (page) => {
    if (!page || page < 1 || page > meta.value.last_page) return;
    fetchPage(page);
};

onMounted(() => fetchPage(1));
</script>

<style scoped></style>
