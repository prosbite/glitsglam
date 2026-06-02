<template>
    <div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-medium text-gray-700">#</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Customer</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">{{ dateColumnHeader }}</th>
                        <th v-if="!props.status" class="text-left py-3 px-4 font-medium text-gray-700">Return Date</th>
                        <th v-if="!props.status" class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Items</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Total</th>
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
                        <td class="py-3 px-4 text-gray-700">
                            <span v-if="isToday(getDisplayDate(r))" class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                Today
                            </span>
                            <span v-else-if="isTomorrow(getDisplayDate(r))" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                Tomorrow
                            </span>
                            <span v-else>{{ formatDate(getDisplayDate(r)) }}</span>
                        </td>
                        <td v-if="!props.status" class="py-3 px-4 text-gray-700">{{ formatDate(r.return_date) }}</td>
                        <td v-if="!props.status" class="py-3 px-4 text-gray-700 capitalize">{{ formatStatus(r.rental_status) }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ (r.rental_items || []).length }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ formatCurrency(r.total_amount) }}</td>
                        <td class="py-3 px-4 text-gray-700">
                            <a :href="`/rentals/drafts/${r.id}`" class="text-blue-600 hover:underline">View</a>
                            <button
                                v-if="props.status === 'for_pickup'"
                                @click="confirmPickup(r)"
                                class="ml-2 inline-flex items-center rounded bg-green-600 px-3 py-1 text-sm font-medium text-white hover:bg-green-700"
                                type="button"
                            >
                                Confirm Pickup
                            </button>
                            <button
                                v-if="props.status === 'for_return'"
                                @click="confirmReturn(r)"
                                class="ml-2 inline-flex items-center rounded bg-indigo-600 px-3 py-1 text-sm font-medium text-white hover:bg-indigo-700"
                                type="button"
                            >
                                Confirm Return
                            </button>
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
import { ref, onMounted, watch, computed } from 'vue';
import axios from 'axios';
import { useToast } from 'vue-toastification';
import { formatCurrency, formatCustomerName, formatDate } from '@/Composables/utilities';

const props = defineProps({
    status: {
        type: String,
        default: null,
    },
});

const rentals = ref([]);
const meta = ref({ current_page: 1, last_page: 1, prev_page_url: null, next_page_url: null });
const toast = useToast();

const dateColumnHeader = computed(() => {
    return props.status === 'for_return' || props.status === 'completed' ? 'Return Date' : 'Pickup Date';
});

const getDisplayDate = (rental) => {
    return props.status === 'for_return' || props.status === 'completed' ? rental.return_date : rental.pickup_date;
};

const formatStatus = (status) => {
    if (!status) return '';
    return status
        .toString()
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};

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

const confirmPickup = async (draft) => {
    try {
        await axios.patch(`/api/draft-rentals/${draft.id}/confirm-pickup`);
        toast.success('Pickup confirmed');
        fetchPage(meta.value.current_page);
    } catch (error) {
        console.error('Failed to confirm pickup', error);
        toast.error('Failed to confirm pickup');
    }
};

const confirmReturn = async (draft) => {
    try {
        await axios.patch(`/api/draft-rentals/${draft.id}/confirm-return`);
        toast.success('Return confirmed');
        fetchPage(meta.value.current_page);
    } catch (error) {
        console.error('Failed to confirm return', error);
        toast.error('Failed to confirm return');
    }
};

const isToday = (dateValue) => {
    if (!dateValue) return false;
    const date = new Date(dateValue);
    const today = new Date();
    return date.toDateString() === today.toDateString();
};

const isTomorrow = (dateValue) => {
    if (!dateValue) return false;
    const date = new Date(dateValue);
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    return date.toDateString() === tomorrow.toDateString();
};

onMounted(() => fetchPage(1));

// Re-fetch when status prop changes
watch(() => props.status, () => fetchPage(1));
</script>

<style scoped></style>
