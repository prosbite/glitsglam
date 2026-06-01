<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DraftRentalsTable from '@/Components/Dashboard/DraftRentalsTable.vue';
import DraftRentalsCards from '@/Components/Dashboard/DraftRentalsCards.vue';
import NewRentalModal from '@/Components/Dashboard/NewRentalModal.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const activeTab = ref('drafts');
const draftRentalsView = ref('table'); // 'table' or 'cards'
const showNewRentalModal = ref(false);

const tabs = [
    { id: 'drafts', name: 'Draft Rentals' },
    { id: 'pickups', name: 'For Pick-ups' },
    { id: 'returns', name: 'For Returns' }
];

const openNewRentalModal = () => {
    showNewRentalModal.value = true;
};

const closeNewRentalModal = () => {
    showNewRentalModal.value = false;
};

const handleRentalSubmit = (rentalData) => {
    // Handle the rental submission here
    console.log('New rental created:', rentalData);
    // You can add API call here to save the rental
};
</script>

<template>
    <AdminLayout>
        <!-- Header with New Rental Button -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Manage your rental business</p>
            </div>
            <Link
                href="/rentals/new"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>New Rental</span>
            </Link>
        </div>

        <!-- Stats Cards -->
        <!-- <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-600 text-sm font-medium">Total Rentals</div>
                <div class="mt-2 text-3xl font-bold text-gray-900">0</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-600 text-sm font-medium">Active Rentals</div>
                <div class="mt-2 text-3xl font-bold text-gray-900">0</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-600 text-sm font-medium">Inventory Items</div>
                <div class="mt-2 text-3xl font-bold text-gray-900">0</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-gray-600 text-sm font-medium">Total Revenue</div>
                <div class="mt-2 text-3xl font-bold text-gray-900">$0</div>
            </div>
        </div> -->

        <!-- Tabbed Content -->
        <div class="bg-white rounded-lg shadow">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="flex space-x-4 px-4 md:px-6 overflow-x-auto no-scrollbar" aria-label="Tabs">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="activeTab = tab.id"
                        :class="[
                            'py-4 px-1 border-b-2 font-medium text-sm',
                            activeTab === tab.id
                                ? 'border-blue-500 text-blue-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                        ]"
                    >
                        {{ tab.name }}
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
            <!-- Draft Rentals Tab -->
                <div v-if="activeTab === 'drafts'" class="animate-fadeIn">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Draft Rentals</h3>

                        <!-- View Toggle -->
                        <div class="flex items-center space-x-2 bg-gray-100 rounded-lg p-1">
                            <button
                                @click="draftRentalsView = 'table'"
                                :class="[
                                    'flex items-center space-x-2 px-3 py-2 rounded font-medium text-sm transition-all',
                                    draftRentalsView === 'table'
                                        ? 'bg-white text-gray-900 shadow'
                                        : 'text-gray-600 hover:text-gray-900'
                                ]"
                                title="Table View"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v4m-7 0a2 2 0 11-4 0 2 2 0 014 0zM3 21h18a2 2 0 002-2V5a2 2 0 00-2-2H3a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span>Table</span>
                            </button>
                            <button
                                @click="draftRentalsView = 'cards'"
                                :class="[
                                    'flex items-center space-x-2 px-3 py-2 rounded font-medium text-sm transition-all',
                                    draftRentalsView === 'cards'
                                        ? 'bg-white text-gray-900 shadow'
                                        : 'text-gray-600 hover:text-gray-900'
                                ]"
                                title="Cards View"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
                                </svg>
                                <span>Cards</span>
                            </button>
                        </div>
                    </div>

                    <!-- View Content -->
                    <div v-if="draftRentalsView === 'table'" class="animate-fadeIn">
                        <DraftRentalsTable />
                    </div>
                    <div v-else class="animate-fadeIn">
                        <DraftRentalsCards />
                    </div>
                </div>

                <!-- For Pick-ups Tab -->
                <div v-else-if="activeTab === 'pickups'" class="animate-fadeIn">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">For Pick-ups</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Rental ID</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Customer</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Pickup Date</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-900">No data</td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- For Returns Tab -->
                <div v-else-if="activeTab === 'returns'" class="animate-fadeIn">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">For Returns</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Rental ID</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Customer</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Return Date</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-900">No data</td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                    <td class="py-3 px-4 text-gray-500"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Rental Modal -->
        <NewRentalModal
            :show-modal="showNewRentalModal"
            @close="closeNewRentalModal"
            @submit="handleRentalSubmit"
        />
    </AdminLayout>
</template>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.animate-fadeIn {
    animation: fadeIn 0.2s ease-in;
}
</style>
