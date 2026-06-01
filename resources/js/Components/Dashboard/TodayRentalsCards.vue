<template>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg border border-blue-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rental ID</p>
                    <p class="text-xl font-bold text-gray-900 mt-1">--</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-200 text-blue-800">
                    Pending
                </span>
            </div>
            <div class="space-y-3 border-t border-blue-200 pt-4">
                <div>
                    <p class="text-xs text-gray-600">Customer</p>
                    <p class="text-sm font-medium text-gray-900">--</p>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Items Count</p>
                    <p class="text-sm font-medium text-gray-900">--</p>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Rental Date</p>
                    <p class="text-sm font-medium text-gray-900">--</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-blue-200">
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded font-medium text-sm transition-colors">
                    View Details
                </button>
            </div>
        </div>

        <!-- Placeholder for empty state -->
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">No rentals to display</p>
        </div>
    </div>
</template>

<script setup>
// Props and data can be added here as needed
</script>
