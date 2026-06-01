<script setup>
import { computed } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    product: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['close', 'status-change']);

const getRentalFee = computed(() => {
    const fee = props.product.custom_rental_fee || props.product.category?.default_rental_fee || 0;
    return parseFloat(fee).toFixed(2);
});

const getSecurityDeposit = computed(() => {
    const deposit = props.product.custom_security_deposit || props.product.category?.default_security_deposit || 0;
    return parseFloat(deposit).toFixed(2);
});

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

const getPrimaryImage = () => {
    const filePath = props.product.primary_image?.file_path;
    if (!filePath) {
        return '/images/placeholder.jpg';
    }
    // Add /storage/ prefix if not already present
    return filePath.startsWith('/storage/') ? filePath : `/storage/${filePath}`;
};

const getImageUrl = (imagePath) => {
    if (!imagePath) {
        return '/images/placeholder.jpg';
    }
    // Add /storage/ prefix if not already present
    return imagePath.startsWith('/storage/') ? imagePath : `/storage/${imagePath}`;
};
</script>

<template>
    <!-- Backdrop -->
    <transition name="fade">
        <div
            v-if="show"
            @click="emit('close')"
            class="fixed inset-0 bg-black/50 z-40"
        />
    </transition>

    <!-- Drawer -->
    <transition name="slide">
        <div
            v-if="show"
            class="fixed right-0 top-0 h-full w-96 bg-white shadow-xl z-50 overflow-y-auto"
        >
            <!-- Header -->
            <div class="sticky top-0 bg-white border-b border-gray-200 p-6 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Product Details</h2>
                <button
                    @click="emit('close')"
                    class="text-gray-400 hover:text-gray-600 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="p-6 space-y-6">
                <!-- Main Image -->
                <div class="rounded-lg overflow-hidden bg-gray-100 h-64">
                    <img
                        :src="getPrimaryImage()"
                        :alt="product.name"
                        class="w-full h-full object-cover"
                    />
                </div>

                <!-- Status Badge -->
                <div>
                    <span :class="['px-4 py-2 rounded-full text-sm font-semibold', getStatusColor(product.status)]">
                        {{ getStatusLabel(product.status) }}
                    </span>
                </div>

                <!-- Basic Info -->
                <div class="space-y-3">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ product.name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ product.item_code }}</p>
                    </div>

                    <!-- Category -->
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Category</p>
                        <p class="text-sm font-medium text-gray-900">{{ product.category?.name }}</p>
                    </div>
                </div>

                <!-- Specifications -->
                <div class="border-t pt-4 space-y-3">
                    <h4 class="font-semibold text-gray-900">Specifications</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Size</p>
                            <p class="text-sm font-medium text-gray-900">{{ product.specifics?.size || 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Color</p>
                            <p class="text-sm font-medium text-gray-900">{{ product.specifics?.color || 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="border-t pt-4 space-y-3">
                    <h4 class="font-semibold text-gray-900">Pricing</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Rental Fee</p>
                            <p class="text-lg font-bold text-indigo-600">₱{{ getRentalFee }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Security Deposit</p>
                            <p class="text-lg font-bold text-indigo-600">₱{{ getSecurityDeposit }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div v-if="product.description" class="border-t pt-4 space-y-3">
                    <h4 class="font-semibold text-gray-900">Description</h4>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ product.description }}</p>
                </div>

                <!-- Images Gallery -->
                <div v-if="product.images && product.images.length > 1" class="border-t pt-4 space-y-3">
                    <h4 class="font-semibold text-gray-900">Gallery</h4>
                    <div class="grid grid-cols-3 gap-2">
                        <img
                            v-for="image in product.images"
                            :key="image.id"
                            :src="getImageUrl(image.thumbnail_path || image.file_path)"
                            :alt="image.label"
                            class="h-24 w-full object-cover rounded cursor-pointer hover:opacity-75 transition"
                        />
                    </div>
                </div>

                <!-- Actions -->
                <div class="border-t pt-6 space-y-2 sticky bottom-0 bg-white pb-6">
                    <button
                        v-if="product.status !== 'available'"
                        @click="emit('status-change', product.id, 'available')"
                        class="w-full px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition"
                    >
                        Mark as Available
                    </button>
                    <button
                        v-if="product.status !== 'rented'"
                        @click="emit('status-change', product.id, 'rented')"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition"
                    >
                        Mark as Rented
                    </button>
                    <button
                        v-if="product.status !== 'maintenance'"
                        @click="emit('status-change', product.id, 'maintenance')"
                        class="w-full px-4 py-2 bg-yellow-600 text-white rounded-lg font-medium hover:bg-yellow-700 transition"
                    >
                        Mark as Maintenance
                    </button>
                    <button
                        @click="emit('close')"
                        class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </transition>
</template>

    <style scoped>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s ease;
    }

    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }

    .slide-enter-active,
    .slide-leave-active {
        transition: transform 0.3s ease;
    }

    .slide-enter-from,
    .slide-leave-to {
        transform: translateX(100%);
    }
    </style>
