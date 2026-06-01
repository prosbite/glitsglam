<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import GownCard from '@/Components/Inventory/GownCard.vue';
import InventoryTable from '@/Components/Inventory/InventoryTable.vue';
import FilterBar from '@/Components/Inventory/FilterBar.vue';
import GownDrawer from '@/Components/Inventory/GownDrawer.vue';

const toast = useToast();

// State
const products = ref([]);
const loading = ref(true);
const viewMode = ref('grid'); // 'grid' or 'table'
const selectedProduct = ref(null);
const showDrawer = ref(false);

// Search and filters
const searchQuery = ref('');
const selectedSizes = ref([]);
const selectedColors = ref([]);
const selectedStatuses = ref([]);
const selectedCategories = ref([]);
const sortBy = ref('created_at');
const sortOrder = ref('desc');
const searchTimeout = ref(null);

// Pagination
const currentPage = ref(1);
const pagination = ref({
    total: 0,
    per_page: 20,
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
});

// Filter options
const filterOptions = ref({
    sizes: [],
    colors: [],
});

// Stats
const stats = ref({
    total: 0,
    available: 0,
    rented: 0,
    maintenance: 0,
});

// Load initial data
onMounted(async () => {
    await fetchProducts();
});

const fetchProducts = async (page = 1) => {
    try {
        loading.value = true;
        currentPage.value = page;

        const params = new URLSearchParams();
        params.append('page', page);

        if (searchQuery.value) {
            params.append('search', searchQuery.value);
        }

        if (selectedSizes.value.length > 0) {
            selectedSizes.value.forEach(s => params.append('sizes[]', s));
        }

        if (selectedColors.value.length > 0) {
            selectedColors.value.forEach(c => params.append('colors[]', c));
        }

        if (selectedStatuses.value.length > 0) {
            selectedStatuses.value.forEach(s => params.append('statuses[]', s));
        }

        if (selectedCategories.value.length > 0) {
            selectedCategories.value.forEach(c => params.append('categories[]', c));
        }

        params.append('sort', sortBy.value);
        params.append('order', sortOrder.value);

        const response = await fetch(`/api/products?${params.toString()}`, {
            headers: {
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }

        const data = await response.json();
        products.value = data.products;
        pagination.value = data.pagination;
        stats.value = data.stats;
        filterOptions.value = data.filters;
    } catch (error) {
        console.error('Error loading products:', error);
        toast.error('Failed to load inventory. Please refresh the page.');
    } finally {
        loading.value = false;
    }
};

const handleSearchInput = () => {
    if (searchTimeout.value) {
        clearTimeout(searchTimeout.value);
    }

    searchTimeout.value = setTimeout(() => {
        currentPage.value = 1;
        fetchProducts(1);
    }, 300);
};

const handleFilterChange = () => {
    currentPage.value = 1;
    fetchProducts(1);
};

const handleSortChange = (newSort, newOrder) => {
    sortBy.value = newSort;
    sortOrder.value = newOrder;
    currentPage.value = 1;
    fetchProducts(1);
};

const viewProductDetails = async (product) => {
    try {
        const response = await fetch(`/api/products/${product.id}`, {
            headers: {
                'Accept': 'application/json',
            },
        });

        const data = await response.json();
        selectedProduct.value = data.product;
        showDrawer.value = true;
    } catch (error) {
        console.error('Error loading product details:', error);
        toast.error('Failed to load product details.');
    }
};

const updateProductStatus = async (productId, newStatus) => {
    try {
        const response = await fetch(`/api/products/${productId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ status: newStatus }),
        });

        if (!response.ok) {
            throw new Error('Failed to update status');
        }

        toast.success('Product status updated');
        await fetchProducts(currentPage.value);
    } catch (error) {
        console.error('Error updating product status:', error);
        toast.error('Failed to update product status');
    }
};

const handleProductDelete = async (productId) => {
    try {
        toast.success('Product deleted successfully');
        // Close drawer if open
        if (selectedProduct.value?.id === productId) {
            showDrawer.value = false;
        }
        // Refresh products list
        await fetchProducts(currentPage.value);
    } catch (error) {
        console.error('Error deleting product:', error);
        toast.error('Failed to delete product');
    }
};

const getPageNumbers = () => {
    const pages = [];
    const current = pagination.value.current_page;
    const last = pagination.value.last_page;
    const maxPages = 5;

    let start = Math.max(1, current - Math.floor(maxPages / 2));
    let end = Math.min(last, start + maxPages - 1);

    if (end - start + 1 < maxPages) {
        start = Math.max(1, end - maxPages + 1);
    }

    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    return pages;
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Top Bar with Stats -->
            <div class="grid grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-sm text-gray-600">Total Gowns</div>
                    <div class="text-3xl font-bold text-gray-900">{{ stats.total }}</div>
                </div>
                <div class="bg-green-50 rounded-lg shadow p-6 border-l-4 border-green-500">
                    <div class="text-sm text-gray-600">Available</div>
                    <div class="text-3xl font-bold text-green-600">{{ stats.available }}</div>
                </div>
                <div class="bg-red-50 rounded-lg shadow p-6 border-l-4 border-red-500">
                    <div class="text-sm text-gray-600">Rented</div>
                    <div class="text-3xl font-bold text-red-600">{{ stats.rented }}</div>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow p-6 border-l-4 border-yellow-500">
                    <div class="text-sm text-gray-600">Maintenance</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ stats.maintenance }}</div>
                </div>
            </div>

            <!-- Header and Controls -->
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Inventory</h1>
                    <div class="flex gap-2">
                        <button
                            @click="router.visit('/inventory/add')"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition"
                        >
                            + Add Product
                        </button>
                        <button
                            @click="viewMode = 'grid'"
                            :class="[
                                'px-4 py-2 rounded-lg font-medium transition',
                                viewMode === 'grid'
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                            ]"
                        >
                            Grid
                        </button>
                        <button
                            @click="viewMode = 'table'"
                            :class="[
                                'px-4 py-2 rounded-lg font-medium transition',
                                viewMode === 'table'
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                            ]"
                        >
                            Table
                        </button>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="relative">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Search by name, code, size, or color..."
                        @input="handleSearchInput"
                        class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    />
                    <button
                        v-if="searchQuery"
                        @click="searchQuery = ''; handleSearchInput()"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        type="button"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Filter Bar -->
            <FilterBar
                v-model:sizes="selectedSizes"
                v-model:colors="selectedColors"
                v-model:statuses="selectedStatuses"
                :available-sizes="filterOptions.sizes"
                :available-colors="filterOptions.colors"
                @change="handleFilterChange"
            />

            <!-- Loading Overlay -->
            <div v-if="loading" class="fixed inset-0 bg-white/50 backdrop-blur-sm flex items-center justify-center z-50">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 animate-spin mb-4">
                        <svg class="h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600 font-medium">Loading inventory...</p>
                </div>
            </div>

            <!-- Grid View -->
            <div v-show="viewMode === 'grid' && !loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <GownCard
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                    @view="viewProductDetails"
                    @status-change="updateProductStatus"
                    @delete="handleProductDelete"
                />
            </div>

            <!-- Table View -->
            <div v-show="viewMode === 'table' && !loading">
                <InventoryTable
                    :products="products"
                    :sort-by="sortBy"
                    :sort-order="sortOrder"
                    @view="viewProductDetails"
                    @sort="handleSortChange"
                    @status-change="updateProductStatus"
                />
            </div>

            <!-- Empty State -->
            <div v-if="!loading && products.length === 0" class="text-center py-12">
                <p class="text-gray-500 text-lg">No gowns found. Try adjusting your filters.</p>
            </div>

            <!-- Pagination -->
            <div v-if="!loading && pagination.last_page > 1" class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                <div class="text-sm text-gray-500">
                    Showing <span class="font-medium">{{ pagination.from }}</span> to
                    <span class="font-medium">{{ pagination.to }}</span> of
                    <span class="font-medium">{{ pagination.total }}</span> items
                </div>
                <div class="flex gap-2">
                    <button
                        @click="fetchProducts(pagination.current_page - 1)"
                        :disabled="pagination.current_page === 1"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Previous
                    </button>

                    <div class="flex gap-1">
                        <button
                            v-for="page in getPageNumbers()"
                            :key="page"
                            @click="fetchProducts(page)"
                            :class="[
                                'px-3 py-2 rounded-md text-sm font-medium',
                                page === pagination.current_page
                                    ? 'bg-indigo-600 text-white'
                                    : 'border border-gray-300 text-gray-700 hover:bg-gray-50'
                            ]"
                        >
                            {{ page }}
                        </button>
                    </div>

                    <button
                        @click="fetchProducts(pagination.current_page + 1)"
                        :disabled="pagination.current_page === pagination.last_page"
                        class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Details Drawer -->
        <GownDrawer
            v-if="selectedProduct"
            :show="showDrawer"
            :product="selectedProduct"
            @close="showDrawer = false"
            @status-change="updateProductStatus"
        />
    </AdminLayout>
</template>
