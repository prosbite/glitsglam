<script setup>
const props = defineProps({
    sizes: {
        type: Array,
        default: () => [],
    },
    colors: {
        type: Array,
        default: () => [],
    },
    statuses: {
        type: Array,
        default: () => [],
    },
    availableSizes: {
        type: Array,
        default: () => [],
    },
    availableColors: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['update:sizes', 'update:colors', 'update:statuses', 'change']);

const statusOptions = [
    { value: 'available', label: 'Available', color: 'green' },
    { value: 'rented', label: 'Rented', color: 'red' },
    { value: 'maintenance', label: 'Maintenance', color: 'yellow' },
];

const toggleSize = (size) => {
    const newSizes = props.sizes.includes(size)
        ? props.sizes.filter(s => s !== size)
        : [...props.sizes, size];
    emit('update:sizes', newSizes);
    emit('change');
};

const toggleColor = (color) => {
    const newColors = props.colors.includes(color)
        ? props.colors.filter(c => c !== color)
        : [...props.colors, color];
    emit('update:colors', newColors);
    emit('change');
};

const toggleStatus = (status) => {
    const newStatuses = props.statuses.includes(status)
        ? props.statuses.filter(s => s !== status)
        : [...props.statuses, status];
    emit('update:statuses', newStatuses);
    emit('change');
};

const clearFilters = () => {
    emit('update:sizes', []);
    emit('update:colors', []);
    emit('update:statuses', []);
    emit('change');
};

const hasActiveFilters = () => props.sizes.length > 0 || props.colors.length > 0 || props.statuses.length > 0;
</script>

<template>
    <div class="bg-white rounded-lg shadow p-6 space-y-4">
        <!-- Filter Header -->
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Filters</h3>
            <button
                v-if="hasActiveFilters()"
                @click="clearFilters"
                class="text-sm text-indigo-600 hover:text-indigo-700 font-medium"
            >
                Clear all
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Size Filter -->
            <div v-if="availableSizes.length > 0">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Size</h4>
                <div class="space-y-2">
                    <button
                        v-for="size in availableSizes"
                        :key="size"
                        @click="toggleSize(size)"
                        :class="[
                            'block w-full text-left px-3 py-2 rounded text-sm font-medium transition',
                            props.sizes.includes(size)
                                ? 'bg-indigo-100 text-indigo-700'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                        ]"
                    >
                        {{ size }}
                    </button>
                </div>
            </div>

            <!-- Color Filter -->
            <div v-if="availableColors.length > 0">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Color</h4>
                <div class="space-y-2">
                    <button
                        v-for="color in availableColors"
                        :key="color"
                        @click="toggleColor(color)"
                        :class="[
                            'block w-full text-left px-3 py-2 rounded text-sm font-medium transition',
                            props.colors.includes(color)
                                ? 'bg-indigo-100 text-indigo-700'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                        ]"
                    >
                        {{ color }}
                    </button>
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Status</h4>
                <div class="space-y-2">
                    <button
                        v-for="status in statusOptions"
                        :key="status.value"
                        @click="toggleStatus(status.value)"
                        :class="[
                            'block w-full text-left px-3 py-2 rounded text-sm font-medium transition',
                            props.statuses.includes(status.value)
                                ? 'bg-indigo-100 text-indigo-700'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                        ]"
                    >
                        {{ status.label }}
                    </button>
                </div>
            </div>

            <!-- Active Filters Summary -->
            <div v-if="hasActiveFilters()" class="flex items-end">
                <div class="flex flex-wrap gap-2">
                    <span
                        v-for="size in props.sizes"
                        :key="`size-${size}`"
                        class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded"
                    >
                        {{ size }}
                    </span>
                    <span
                        v-for="color in props.colors"
                        :key="`color-${color}`"
                        class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded"
                    >
                        {{ color }}
                    </span>
                    <span
                        v-for="status in props.statuses"
                        :key="`status-${status}`"
                        class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded capitalize"
                    >
                        {{ status }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
