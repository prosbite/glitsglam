<script setup>
import { ref } from 'vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['view', 'status-change', 'delete']);
const deleting = ref(false);

const handleDelete = async () => {
    if (!confirm(`Are you sure you want to delete "${props.product.name}"? This action cannot be undone.`)) {
        return;
    }

    deleting.value = true;
    try {
        const response = await fetch(`/api/products/${props.product.id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
        });

        if (!response.ok) {
            throw new Error('Failed to delete product');
        }

        emit('delete', props.product.id);
    } catch (error) {
        console.error('Delete failed:', error);
        alert('Failed to delete product. Please try again.');
    } finally {
        deleting.value = false;
    }
};

const getStatusColor = (status) => {
    const colors = {
        available: 'bg-green-100 text-green-800',
        rented: 'bg-red-100 text-red-800',
        maintenance: 'bg-yellow-100 text-yellow-800',
        retired: 'bg-gray-100 text-gray-800',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status) => {
    return status.charAt(0).toUpperCase() + status.slice(1);
};

const getSize = () => props.product.specifics?.size || 'N/A';
const getColor = () => props.product.specifics?.color || 'N/A';
const getRentalFee = () => {
    const fee = props.product.custom_rental_fee || props.product.category?.default_rental_fee || 0;
    return parseFloat(fee).toFixed(2);
};

const getPrimaryImage = () => {
    const filePath = props.product.primary_image?.file_path;
    if (!filePath) {
        return '/images/placeholder.jpg';
    }
    // Add /storage/ prefix if not already present
    return filePath.startsWith('/storage/') ? filePath : `/storage/${filePath}`;
};
</script>

<template>
    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition group cursor-pointer">
        <!-- Image -->
        <div class="relative h-48 bg-gray-200 overflow-hidden">
            <img
                :src="getPrimaryImage()"
                :alt="props.product.name"
                class="w-full h-full object-cover group-hover:scale-105 transition"
            />
            <!-- Delete Button (floating X) -->
            <button
                @click.stop="handleDelete"
                :disabled="deleting"
                class="absolute top-2 left-2 bg-red-600 hover:bg-red-700 text-white rounded-full w-8 h-8 flex items-center justify-center transition shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                :title="deleting ? 'Deleting...' : 'Delete product'"
            >
                <span v-if="!deleting" class="text-lg font-bold leading-none">×</span>
                <span v-else class="text-xs">...</span>
            </button>
            <!-- Status Badge -->
            <div class="absolute top-2 right-2">
                <span :class="['px-3 py-1 rounded-full text-xs font-semibold', getStatusColor(props.product.status)]">
                    {{ getStatusLabel(props.product.status) }}
                </span>
            </div>
        </div>

        <!-- Content -->
        <div class="p-4 space-y-3">
            <!-- Name and Code -->
            <div>
                <p class="font-semibold text-gray-900 text-sm">{{ props.product.name }}</p>
                <p class="text-xs text-gray-500">{{ props.product.item_code }}</p>
            </div>

            <!-- Details -->
            <div class="grid grid-cols-2 gap-2 text-xs text-gray-600">
                <div>
                    <span class="text-gray-500">Size:</span> {{ getSize() }}
                </div>
                <div>
                    <span class="text-gray-500">Color:</span> {{ getColor() }}
                </div>
            </div>

            <!-- Price -->
            <div class="border-t pt-3">
                <p class="text-lg font-bold text-indigo-600">₱{{ getRentalFee() }}</p>
                <p class="text-xs text-gray-500">Rental fee</p>
            </div>

            <!-- Actions -->
            <div class="space-y-2 pt-3 border-t">
                <button
                    @click="emit('view', props.product)"
                    class="w-full px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700 transition"
                >
                    View Details
                </button>
                <button
                    v-if="props.product.status !== 'rented'"
                    @click="emit('status-change', props.product.id, 'rented')"
                    class="w-full px-3 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded hover:bg-blue-200 transition"
                >
                    Rent
                </button>
                <button
                    v-if="props.product.status !== 'maintenance'"
                    @click="emit('status-change', props.product.id, 'maintenance')"
                    class="w-full px-3 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded hover:bg-gray-50 transition"
                >
                    Maintenance
                </button>
            </div>
        </div>
    </div>
</template>
