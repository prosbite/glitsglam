<script setup>
const props = defineProps({
    products: {
        type: Array,
        required: true,
    },
    sortBy: {
        type: String,
        default: 'created_at',
    },
    sortOrder: {
        type: String,
        default: 'desc',
    },
});

const emit = defineEmits(['view', 'sort', 'status-change']);

const getStatusBadge = (status) => {
    const badges = {
        available: { bg: 'bg-green-100', text: 'text-green-800' },
        rented: { bg: 'bg-red-100', text: 'text-red-800' },
        maintenance: { bg: 'bg-yellow-100', text: 'text-yellow-800' },
        retired: { bg: 'bg-gray-100', text: 'text-gray-800' },
    };
    return badges[status] || badges.available;
};

const getStatusLabel = (status) => {
    return status.charAt(0).toUpperCase() + status.slice(1);
};

const handleSort = (column) => {
    const newOrder = props.sortBy === column && props.sortOrder === 'desc' ? 'asc' : 'desc';
    emit('sort', column, newOrder);
};

const isSorted = (column) => props.sortBy === column;

const getPrimaryImage = (product) => {
    const filePath = product.primary_image?.file_path;
    if (!filePath) {
        return '/images/placeholder.jpg';
    }
    // Add /storage/ prefix if not already present
    return filePath.startsWith('/storage/') ? filePath : `/storage/${filePath}`;
};

const getRentalFee = (product) => {
    const fee = product.custom_rental_fee || product.category?.default_rental_fee || 0;
    return parseFloat(fee).toFixed(2);
};

const getSize = (product) => product.specifics?.size || 'N/A';
const getColor = (product) => product.specifics?.color || 'N/A';
</script>

<template>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Image</th>
                        <th
                            @click="handleSort('name')"
                            class="px-6 py-3 text-left text-xs font-semibold text-gray-900 cursor-pointer hover:bg-gray-100"
                        >
                            <div class="flex items-center gap-2">
                                <span>Name / Code</span>
                                <span v-if="isSorted('name')" class="text-indigo-600">
                                    {{ props.sortOrder === 'asc' ? '↑' : '↓' }}
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Size</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Color</th>
                        <th
                            @click="handleSort('custom_rental_fee')"
                            class="px-6 py-3 text-left text-xs font-semibold text-gray-900 cursor-pointer hover:bg-gray-100"
                        >
                            <div class="flex items-center gap-2">
                                <span>Price</span>
                                <span v-if="isSorted('custom_rental_fee')" class="text-indigo-600">
                                    {{ props.sortOrder === 'asc' ? '↑' : '↓' }}
                                </span>
                            </div>
                        </th>
                        <th
                            @click="handleSort('status')"
                            class="px-6 py-3 text-left text-xs font-semibold text-gray-900 cursor-pointer hover:bg-gray-100"
                        >
                            <div class="flex items-center gap-2">
                                <span>Status</span>
                                <span v-if="isSorted('status')" class="text-indigo-600">
                                    {{ props.sortOrder === 'asc' ? '↑' : '↓' }}
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="product in props.products" :key="product.id" class="hover:bg-gray-50 transition">
                        <!-- Image -->
                        <td class="px-6 py-4">
                            <img
                                :src="getPrimaryImage(product)"
                                :alt="product.name"
                                class="h-12 w-12 rounded object-cover"
                            />
                        </td>

                        <!-- Name / Code -->
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ product.name }}</p>
                                <p class="text-xs text-gray-500">{{ product.item_code }}</p>
                            </div>
                        </td>

                        <!-- Size -->
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ getSize(product) }}
                        </td>

                        <!-- Color -->
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ getColor(product) }}
                        </td>

                        <!-- Price -->
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-indigo-600">₱{{ getRentalFee(product) }}</p>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">
                            <span :class="['px-3 py-1 rounded-full text-xs font-semibold', getStatusBadge(product.status).bg, getStatusBadge(product.status).text]">
                                {{ getStatusLabel(product.status) }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button
                                    @click="emit('view', product)"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                                >
                                    View
                                </button>
                                <button
                                    v-if="product.status !== 'rented'"
                                    @click="emit('status-change', product.id, 'rented')"
                                    class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                                >
                                    Rent
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
