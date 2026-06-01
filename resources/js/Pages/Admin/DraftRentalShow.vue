<template>
  <AdminLayout>
    <div class="mx-auto max-w-4xl py-8 px-4">
      <!-- Header -->
      <div class="flex items-center justify-between mb-8">
        <div>
          <h1 class="text-3xl font-semibold text-gray-800">Draft Rental Details</h1>
          <p class="text-gray-500 mt-1">Review rental draft before finalizing</p>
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <!-- Receipt -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Receipt Number</p>
                <p class="text-2xl font-semibold text-gray-800 mt-1">{{ draft.receipt_number }}</p>
              </div>

              <!-- Total -->
              <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Total Amount</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">{{ formatCurrency(draft.total_amount) }}</p>
              </div>

              <!-- Dates -->
              <div class="flex gap-8">
                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Pickup</p>
                  <p class="font-medium mt-1">{{ formatDate(draft.pickup_date) }}</p>
                </div>
                <div>
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-widest">Return</p>
                  <p class="font-medium mt-1">{{ formatDate(draft.return_date) }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Customer Info -->
          <div class="p-6 border-b border-gray-100 bg-gray-50">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-3">Customer</p>
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-xl">
                {{ draft.customer?.first_name?.[0] }}{{ draft.customer?.last_name?.[0] }}
              </div>
              <div>
                <p class="font-semibold text-lg">
                  {{ draft.customer?.first_name }} {{ draft.customer?.last_name }}
                </p>
                <p class="text-gray-600">{{ draft.customer?.contact_number }}</p>
              </div>
            </div>
          </div>

          <!-- Items -->
          <div class="p-6 border-b border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-4">Rental Items</p>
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

          <!-- Payments -->
          <div class="p-6 border-b border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-4">Payments</p>
            <div class="space-y-3">
              <div v-for="(payment, idx) in draft.payments || []" :key="idx"
                   class="flex justify-between items-center bg-white border border-gray-100 rounded-xl px-5 py-4">
                <div>
                  <span class="font-medium">{{ payment.type }}</span>
                </div>
                <div class="text-lg font-semibold">
                  {{ formatCurrency(payment.amount) }}
                </div>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="p-6">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-widest mb-3">Notes</p>
            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 text-gray-700 leading-relaxed min-h-[80px]">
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

onMounted(fetchDraft);
</script>

<style scoped></style>
