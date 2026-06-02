<template>
    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="r in rentals" :key="r.id" class="bg-white rounded-lg border p-6 hover:shadow-md">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Receipt</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">{{ r.receipt_number }}</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        {{ r.status }}
                    </span>
                </div>

                <div class="space-y-3 border-t pt-4">
                    <div>
                        <p class="text-xs text-gray-600">Customer</p>
                        <p class="text-sm font-medium text-gray-900">{{ r.customer?.name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">Items</p>
                        <p class="text-sm font-medium text-gray-900">{{ (r.rental_items || []).length }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">Total</p>
                        <p class="text-sm font-medium text-gray-900">{{ r.total_amount }}</p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t">
                    <a :href="`/rentals/drafts/${r.id}`" class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded font-medium text-sm">View Details</a>
                </div>
            </div>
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
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
    status: {
        type: String,
        default: null,
    },
});

const rentals = ref([]);
const meta = ref({ current_page: 1, last_page: 1, prev_page_url: null, next_page_url: null });

const fetchPage = async (page = 1) => {
    try {
        const statusQuery = props.status ? `&status=${encodeURIComponent(props.status)}` : '';
        const res = await axios.get(`/api/draft-rentals?page=${page}${statusQuery}`);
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

watch(() => props.status, () => fetchPage(1));
</script>

<style scoped></style>
