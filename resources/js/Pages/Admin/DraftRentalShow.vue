<template>
  <AdminLayout>
    <div class="mx-auto max-w-4xl py-8 px-1">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
          <h1 class="text-3xl font-semibold text-gray-800">Draft Rental Details</h1>
          <div class="mt-2 flex flex-wrap items-center gap-3">
            <p class="text-gray-500">Review rental draft before finalizing</p>
            <span
              v-if="draft?.rental_status"
              :class="statusBadgeClass(draft.rental_status)"
            >
              {{ formatStatus(draft.rental_status) }}
            </span>
          </div>
        </div>
        <a href="/dashboard" class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-medium">
          ← Back to Dashboard
        </a>
      </div>

      <div v-if="loading" class="text-center py-12 text-gray-500">
        Loading draft...
      </div>

      <div v-else class="space-y-8">
        <!-- Main Info Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
              <!-- Receipt -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Receipt Number</p>
                <p class="text-xl font-semibold text-gray-800 mt-2">{{ draft.receipt_number || 'Pending' }}</p>
              </div>

              <!-- Pickup Date -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Pickup Date</p>
                <p class="text-xl font-semibold text-gray-800 mt-2">{{ formatDate(draft.pickup_date) }}</p>
              </div>

              <!-- Return Date -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Return Date</p>
                <p class="text-xl font-semibold text-gray-800 mt-2">{{ formatDate(draft.return_date) }}</p>
              </div>

              <!-- Total -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Total Amount</p>
                <p class="text-2xl font-bold text-emerald-600 mt-2">{{ formatCurrency(draft.total_amount) }}</p>
              </div>
            </div>
          </div>

          <!-- Customer Info -->
          <div class="p-6 border-b border-gray-100 bg-gray-50">
            <h4 class="text-md font-semibold text-gray-800 mb-4">Customer Information</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Basic Customer Details -->
              <div class="space-y-4">
                <div class="flex items-center gap-4">
                  <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-xl">
                    {{ draft.customer?.first_name?.[0] }}{{ draft.customer?.last_name?.[0] }}
                  </div>
                  <div>
                    <p class="font-semibold text-lg">
                      {{ draft.customer?.first_name }} {{ draft.customer?.last_name }}
                    </p>
                    <p class="text-gray-600 text-sm">{{ draft.customer?.contact_number }}</p>
                  </div>
                </div>

                <!-- <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Email</p>
                  <p class="text-gray-800 mt-1">{{ draft.customer?.email || 'N/A' }}</p>
                </div> -->

                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Address</p>
                  <p class="text-gray-800 mt-1">{{ draft.customer?.address || 'N/A' }}</p>
                </div>

                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Affiliation</p>
                  <p class="text-gray-800 mt-1">{{ draft.customer?.affiliation || 'N/A' }}</p>
                </div>

                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Social Media</p>
                  <p class="text-gray-800 mt-1">
                    <a v-if="draft.customer?.social_media_link"
                       :href="draft.customer.social_media_link"
                       target="_blank"
                       class="text-blue-600 hover:text-blue-700 underline">
                      {{ draft.customer.social_media_link }}
                    </a>
                    <span v-else>N/A</span>
                  </p>
                </div>
              </div>

              <!-- ID Photo -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-3">Identification</p>
                <div v-if="draft.customer?.identification" class="border-2 border-dashed border-gray-300 rounded-xl overflow-hidden bg-white">
                  <img :src="draft.customer.identification"
                       alt="Customer ID"
                       class="w-full h-64 object-cover" />
                </div>
                <div v-else class="border-2 border-dashed border-gray-300 rounded-xl h-64 flex items-center justify-center bg-gray-100">
                  <p class="text-gray-400">No ID photo available</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Items -->
          <div class="p-6 border-b border-gray-100">
            <h4 class="text-md font-semibold text-gray-800 mb-4">Rental Items</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div v-for="(item, idx) in draft.rental_items || []" :key="idx"
                   class="flex gap-4 bg-gray-50 rounded-xl p-4 border border-gray-100">
                <!-- Photo -->
                <div v-if="item.photo_url || item.photoPreview"
                     class="w-20 h-20 rounded-xl overflow-hidden border border-gray-200 flex-shrink-0">
                  <img :src="item.photo_url || item.photoPreview"
                       class="w-full h-full object-cover" />
                </div>
                <!-- Fallback -->
                <div v-else
                     class="w-20 h-20 rounded-xl bg-gray-200 flex items-center justify-center text-gray-400 flex-shrink-0">
                  📦
                </div>

                <div class="flex-1 min-w-0">
                  <p class="font-medium leading-tight">{{ item.description }}</p>
                  <p v-if="item.quantity" class="text-sm text-gray-500 mt-1">
                    Qty: <span class="font-medium">{{ item.quantity }}</span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Summary & Payments -->
          <div class="p-6 border-b border-gray-100">
            <h4 class="text-md font-semibold text-gray-800 mb-4">Summary & Payments</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Rental Summary -->
              <div>
                <h5 class="font-medium text-gray-800 mb-3">Rental Summary</h5>
                <div class="space-y-2 text-sm bg-gray-50 rounded-xl p-4 border border-gray-100">
                  <div class="flex justify-between">
                    <span class="text-gray-600">Items:</span>
                    <span class="font-medium">{{ (draft.rental_items || []).length }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Rental Days:</span>
                    <span class="font-medium">{{ getRentalDays() }}</span>
                  </div>
                </div>
              </div>

              <!-- Payments -->
              <div>
                <h5 class="font-medium text-gray-800 mb-3">Payments</h5>
                <div class="space-y-2">
                  <div v-for="(payment, idx) in draft.payments || []" :key="idx"
                       class="flex justify-between items-center bg-white border border-gray-100 rounded-xl px-4 py-3">
                    <div class="capitalize text-sm">
                      <span class="font-medium">{{ payment.type }}</span>
                    </div>
                    <div class="text-lg font-semibold text-emerald-600">
                      {{ formatCurrency(payment.amount) }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="p-6">
            <h4 class="text-md font-semibold text-gray-800 mb-4">Notes</h4>
            <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 text-gray-700 leading-relaxed min-h-[100px] whitespace-pre-wrap">
              {{ draft.notes || 'No notes provided.' }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { formatCurrency, formatDate } from '@/Composables/utilities';

const props = defineProps({ draftId: [String, Number] });

const draft = ref(null);
const loading = ref(true);

const fetchDraft = async () => {
    try {
        const res = await axios.get(`/api/draft-rentals/${props.draftId}`);
        draft.value = res.data;
    } catch (e) {
        draft.value = null;
    } finally {
        loading.value = false;
    }
};

const getRentalDays = () => {
    if (!draft.value?.pickup_date || !draft.value?.return_date) return 0;
    const pickup = new Date(draft.value.pickup_date);
    const returnDate = new Date(draft.value.return_date);
    const diffTime = Math.abs(returnDate - pickup);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
};

const formatStatus = (status) => {
    if (!status) return '';
    return status
        .toString()
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};

const statusBadgeClass = (status) => {
    const base = 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide';

    switch (status) {
        case 'completed':
            return `${base} bg-emerald-100 text-emerald-800`;
        case 'for_return':
            return `${base} bg-yellow-100 text-yellow-800`;
        case 'for_pickup':
            return `${base} bg-blue-100 text-blue-800`;
        default:
            return `${base} bg-gray-100 text-gray-700`;
    }
};

onMounted(fetchDraft);
</script>

<style scoped></style>
