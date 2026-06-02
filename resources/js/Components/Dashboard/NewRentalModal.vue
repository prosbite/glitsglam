<template>
    <div v-if="inline">
        <!-- Inline rendering for full page usage -->
        <div class="bg-white rounded-lg text-left overflow-hidden shadow sm:w-full mx-auto p-6">
            <div class="w-full">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6" id="modal-title">
                    New Rental
                </h3>

                <form @submit.prevent="submitRental" class="space-y-6">
                    <div class="flex gap-2 justify-end items-center">
                        <label class="text-sm font-medium text-gray-700">Receipt No.</label>
                         <input
                            v-model="form.receipt_number"
                            @input="handleFirstNameInput"
                            type="text"
                            class="mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            placeholder=""
                            required
                        >

                    </div>
                    <!-- Customer Information Section -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Customer Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative">
                                <label class="block text-sm font-medium text-gray-700">First Name</label>
                                <input
                                    v-model="firstNameSearch"
                                    @input="handleFirstNameInput"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Search existing customers..."
                                    required
                                >
                                <!-- First Name Dropdown -->
                                <div
                                    v-if="showFirstNameDropdown"
                                    class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                                >
                                    <div v-if="isSearchingFirstName" class="px-4 py-2 text-gray-500">
                                        <div class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Searching...
                                        </div>
                                    </div>
                                    <div
                                        v-for="customer in firstNameResults"
                                        :key="customer.id"
                                        @click="selectCustomer(customer, 'firstName')"
                                        class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                                    >
                                        <div class="flex items-center">
                                            <span class="font-normal ml-3 block truncate">
                                                {{ customer.first_name }} {{ customer.last_name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="relative">
                                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input
                                    v-model="lastNameSearch"
                                    @input="handleLastNameInput"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Search existing customers..."
                                    required
                                >
                                <!-- Last Name Dropdown -->
                                <div
                                    v-if="showLastNameDropdown"
                                    class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                                >
                                    <div v-if="isSearchingLastName" class="px-4 py-2 text-gray-500">
                                        <div class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Searching...
                                        </div>
                                    </div>
                                    <div
                                        v-for="customer in lastNameResults"
                                        :key="customer.id"
                                        @click="selectCustomer(customer, 'lastName')"
                                        class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                                    >
                                        <div class="flex items-center">
                                            <span class="font-normal ml-3 block truncate">
                                                {{ customer.first_name }} {{ customer.last_name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Address</label>
                                <input
                                    v-model="form.customer.address"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone</label>
                                <input
                                    v-model="form.customer.phone"
                                    type="tel"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Social Media Link</label>
                                <input
                                    v-model="form.customer.social_media_link"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Affiliation</label>
                                <input
                                    v-model="form.customer.affiliation"
                                    type="text"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                >
                            </div>
                        </div>

                        <!-- ID Upload Section -->
                        <div class="mt-6 pt-6 border-t border-gray-300">
                            <h5 class="text-sm font-semibold text-gray-800 mb-4">Customer Identification</h5>
                            <div class="flex items-start space-x-4">
                                <div class="w-32">
                                    <label class="block text-xs font-medium text-gray-600 mb-2">ID Photo</label>
                                    <div class="flex flex-col space-y-2">
                                        <input type="file" accept="image/*" capture="environment" @change="onIDPhotoChange" class="text-sm" />
                                        <button type="button" @click="startIDCamera" class="text-sm bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded flex items-center justify-center">
                                            📷 Camera
                                        </button>
                                    </div>
                                    <div v-if="idCameraActive" class="mt-3">
                                        <video autoplay playsinline ref="idVideoRef" class="w-full h-32 bg-black rounded"></video>
                                        <div class="mt-2 space-x-2 flex">
                                            <button type="button" @click="captureIDPhoto" class="flex-1 bg-green-600 text-white px-2 py-1 rounded text-sm">Capture</button>
                                            <button type="button" @click="stopIDCamera" class="flex-1 bg-red-600 text-white px-2 py-1 rounded text-sm">Close</button>
                                        </div>
                                    </div>
                                    <div v-if="form.customerID.photoPreview" class="mt-3">
                                        <img :src="form.customerID.photoPreview" class="w-32 h-40 object-cover rounded border border-gray-300" />
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 mb-2">Upload or capture a photo of the customer's ID (Front side)</p>
                                    <div v-if="form.customerID.photo" class="bg-green-50 border border-green-200 rounded p-3">
                                        <p class="text-sm text-green-800">✓ ID photo uploaded</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rental Dates Section -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Rental Dates</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pickup Date</label>
                                <input
                                    v-model="form.pickupDate"
                                    type="date"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Return Date (auto)</label>
                                <input
                                    :value="form.returnDate"
                                    type="date"
                                    readonly
                                    class="mt-1 block w-full border-gray-200 bg-gray-100 rounded-md shadow-sm"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Items Section (photo + description rows) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Items</h4>
                        <div class="space-y-4">
                            <div v-for="(item, index) in form.items" :key="index" class="flex items-start space-x-4">
                                <div class="w-24">
                                    <label class="block text-xs font-medium text-gray-600">Photo</label>
                                    <div class="flex items-center space-x-2">
                                        <input type="file" accept="image/*" capture="environment" @change="onPhotoChange($event, index)" class="mt-1" />
                                        <button type="button" @click="startCamera(index)" class="ml-2 text-sm bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">📷</button>
                                    </div>
                                    <div v-if="cameraActive && currentCameraIndex === index" class="mt-2">
                                        <video autoplay playsinline ref="videoRef" class="w-48 h-32 bg-black rounded"></video>
                                        <div class="mt-2 space-x-2">
                                            <button type="button" @click="capturePhoto()" class="bg-green-600 text-white px-3 py-1 rounded">Capture</button>
                                            <button type="button" @click="stopCamera()" class="bg-red-600 text-white px-3 py-1 rounded">Close</button>
                                        </div>
                                    </div>
                                    <div v-if="item.photoPreview" class="mt-2">
                                        <img :src="item.photoPreview" class="w-20 h-20 object-cover rounded" />
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <input v-model="item.description" required type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Item description" />
                                    <div class="mt-2 text-right">
                                        <button type="button" @click="removeItem(index)" class="text-red-600 hover:underline">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <button type="button" @click="addItemRow" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">Add Item</button>
                            </div>
                        </div>
                    </div>

                    <!-- Summary and Payments -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Summary & Payments</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h5 class="font-medium text-gray-800 mb-3">Rental Summary</h5>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span>Items:</span>
                                        <span>{{ form.items.length }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Days:</span>
                                        <span>{{ rentalDays }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h5 class="font-medium text-gray-800 mb-3">Payments</h5>
                                <div class="space-y-3">
                                    <div v-for="(p, idx) in form.payments" :key="idx" class="flex items-center space-x-3">
                                        <input v-model.number="p.amount" type="number" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm" placeholder="Amount" />
                                        <select v-model="p.type" class="w-40 border-gray-300 rounded-md shadow-sm">
                                            <option value="deposit">Deposit</option>
                                            <option value="full">Full Payment</option>
                                        </select>
                                        <button type="button" @click="removePayment(idx)" class="text-red-600 hover:underline">Remove</button>
                                    </div>

                                    <div>
                                        <button type="button" @click="addPayment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">Add Payment</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea v-model="form.notes" rows="3" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Additional notes..."></textarea>
                    </div>

                    <!-- Modal Footer (Inline) -->
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button
                            type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm"
                        >
                            Create Rental
                        </button>
                        <button
                            type="button"
                            @click="closeModal"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div v-else-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeDropdowns"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6" id="modal-title">
                                New Rental
                            </h3>

                            <form @submit.prevent="submitRental" class="space-y-6">
                                <!-- Customer Information Section -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-4">Customer Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="relative">
                                            <label class="block text-sm font-medium text-gray-700">First Name</label>
                                            <input
                                                v-model="firstNameSearch"
                                                @input="handleFirstNameInput"
                                                type="text"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Search existing customers..."
                                                required
                                            >
                                            <!-- First Name Dropdown -->
                                            <div
                                                v-if="showFirstNameDropdown"
                                                class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                                            >
                                                <div v-if="isSearchingFirstName" class="px-4 py-2 text-gray-500">
                                                    <div class="flex items-center">
                                                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                        Searching...
                                                    </div>
                                                </div>
                                                <div
                                                    v-for="customer in firstNameResults"
                                                    :key="customer.id"
                                                    @click="selectCustomer(customer, 'firstName')"
                                                    class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                                                >
                                                    <div class="flex items-center">
                                                        <span class="font-normal ml-3 block truncate">
                                                            {{ customer.first_name }} {{ customer.last_name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="relative">
                                            <label class="block text-sm font-medium text-gray-700">Last Name</label>
                                            <input
                                                v-model="lastNameSearch"
                                                @input="handleLastNameInput"
                                                type="text"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Search existing customers..."
                                                required
                                            >
                                            <!-- Last Name Dropdown -->
                                            <div
                                                v-if="showLastNameDropdown"
                                                class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                                            >
                                                <div v-if="isSearchingLastName" class="px-4 py-2 text-gray-500">
                                                    <div class="flex items-center">
                                                        <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                        Searching...
                                                    </div>
                                                </div>
                                                <div
                                                    v-for="customer in lastNameResults"
                                                    :key="customer.id"
                                                    @click="selectCustomer(customer, 'lastName')"
                                                    class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-gray-100"
                                                >
                                                    <div class="flex items-center">
                                                        <span class="font-normal ml-3 block truncate">
                                                            {{ customer.first_name }} {{ customer.last_name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Email</label>
                                            <input
                                                v-model="form.customer.email"
                                                type="email"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                required
                                            >
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                                            <input
                                                v-model="form.customer.phone"
                                                type="tel"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <!-- ID Upload Section -->
                                    <div class="mt-6 pt-6 border-t border-gray-300">
                                        <h5 class="text-sm font-semibold text-gray-800 mb-4">Customer Identification</h5>
                                        <div class="flex items-start space-x-4">
                                            <div class="w-32">
                                                <label class="block text-xs font-medium text-gray-600 mb-2">ID Photo</label>
                                                <div class="flex flex-col space-y-2">
                                                    <input type="file" accept="image/*" capture="environment" @change="onIDPhotoChange" class="text-sm" />
                                                    <button type="button" @click="startIDCamera" class="text-sm bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded flex items-center justify-center">
                                                        📷 Camera
                                                    </button>
                                                </div>
                                                <div v-if="idCameraActive" class="mt-3">
                                                    <video autoplay playsinline muted ref="idVideoRef" class="w-full h-32 bg-black rounded"></video>
                                                    <canvas ref="idCanvasRef" class="hidden"></canvas>
                                                    <div class="mt-2 space-x-2 flex">
                                                        <button type="button" @click="captureIDPhoto" class="flex-1 bg-green-600 text-white px-2 py-1 rounded text-sm">Capture</button>
                                                        <button type="button" @click="stopIDCamera" class="flex-1 bg-red-600 text-white px-2 py-1 rounded text-sm">Close</button>
                                                    </div>
                                                </div>
                                                <div v-if="form.customerID.photoPreview" class="mt-3">
                                                    <img :src="form.customerID.photoPreview" class="w-32 h-40 object-cover rounded border border-gray-300" />
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-600 mb-2">Upload or capture a photo of the customer's ID (Front side)</p>
                                                <div v-if="form.customerID.photo" class="bg-green-50 border border-green-200 rounded p-3">
                                                    <p class="text-sm text-green-800">✓ ID photo uploaded</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rental Dates Section -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-4">Rental Dates</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Pickup Date</label>
                                            <input
                                                v-model="form.pickupDate"
                                                type="date"
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                                required
                                            >
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Return Date (auto)</label>
                                            <input
                                                :value="form.returnDate"
                                                type="date"
                                                readonly
                                                class="mt-1 block w-full border-gray-200 bg-gray-100 rounded-md shadow-sm"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <!-- Items Section (photo + description rows) -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-4">Items</h4>
                                    <div class="space-y-4">
                                        <div v-for="(item, index) in form.items" :key="index" class="flex items-start space-x-4">
                                            <div class="w-24">
                                                <label class="block text-xs font-medium text-gray-600">Photo</label>
                                                <div class="flex items-center space-x-2">
                                                    <input type="file" accept="image/*" capture="environment" @change="onPhotoChange($event, index)" class="mt-1" />
                                                    <button type="button" @click="startCamera(index)" class="ml-2 text-sm bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">📷</button>
                                                </div>
                                                <div v-if="cameraActive && currentCameraIndex === index" class="mt-2">
                                                    <video autoplay playsinline ref="videoRef" class="w-48 h-32 bg-black rounded"></video>
                                                    <div class="mt-2 space-x-2">
                                                        <button type="button" @click="capturePhoto()" class="bg-green-600 text-white px-3 py-1 rounded">Capture</button>
                                                        <button type="button" @click="stopCamera()" class="bg-red-600 text-white px-3 py-1 rounded">Close</button>
                                                    </div>
                                                </div>
                                                <div v-if="item.photoPreview" class="mt-2">
                                                    <img :src="item.photoPreview" class="w-20 h-20 object-cover rounded" />
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                                <input v-model="item.description" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Item description" />
                                                <div class="mt-2 text-right">
                                                    <button type="button" @click="removeItem(index)" class="text-red-600 hover:underline">Remove</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <button type="button" @click="addItemRow" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">Add Item</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary and Payments -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-md font-semibold text-gray-800 mb-4">Summary & Payments</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <h5 class="font-medium text-gray-800 mb-3">Rental Summary</h5>
                                            <div class="space-y-2 text-sm">
                                                <div class="flex justify-between">
                                                    <span>Items:</span>
                                                    <span>{{ form.items.length }}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span>Days:</span>
                                                    <span>{{ rentalDays }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <h5 class="font-medium text-gray-800 mb-3">Payments</h5>
                                            <div class="space-y-3">
                                                <div v-for="(p, idx) in form.payments" :key="idx" class="flex items-center space-x-3">
                                                    <input v-model.number="p.amount" type="number" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm" placeholder="Amount" />
                                                    <select v-model="p.type" class="w-40 border-gray-300 rounded-md shadow-sm">
                                                        <option value="deposit">Deposit</option>
                                                        <option value="full">Full Payment</option>
                                                    </select>
                                                    <button type="button" @click="removePayment(idx)" class="text-red-600 hover:underline">Remove</button>
                                                </div>

                                                <div>
                                                    <button type="button" @click="addPayment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">Add Payment</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                                    <textarea v-model="form.notes" rows="3" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Additional notes..."></textarea>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button
                        type="submit"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm"
                        :disabled="!isFormValid"
                    >
                        Create Rental
                    </button>
                    <button
                        type="button"
                        @click="closeModal"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import axios from 'axios';

const props = defineProps({
    showModal: {
        type: Boolean,
        default: false
    },
    inline: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close', 'submit']);

const createEmptyItem = () => ({
    photo: null,
    photoPreview: null,
    description: ''
});

const createEmptyPayment = () => ({
    amount: 0,
    type: 'deposit'
});

const createInitialForm = () => ({
    receipt_number: '',
    customer: {
        id: null,
        firstName: '',
        lastName: '',
        phone: '',
        email: '',
        address: '',
        affiliation: '',
        social_media_link: ''
    },
    customerID: {
        photo: null,
        photoPreview: null
    },
    pickupDate: '',
    returnDate: '',
    items: [createEmptyItem()],
    payments: [createEmptyPayment()],
    notes: ''
});

const form = ref(createInitialForm());

// Customer search functionality
const firstNameSearch = ref('');
const lastNameSearch = ref('');
const firstNameResults = ref([]);
const lastNameResults = ref([]);
const isSearchingFirstName = ref(false);
const isSearchingLastName = ref(false);
const showFirstNameDropdown = ref(false);
const showLastNameDropdown = ref(false);

// No product selection - items are added manually with photo + description

// Customer search methods
const searchCustomers = async (query, type) => {
    if (!query || query.length < 2) {
        if (type === 'firstName') {
            firstNameResults.value = [];
            showFirstNameDropdown.value = false;
        } else {
            lastNameResults.value = [];
            showLastNameDropdown.value = false;
        }
        return;
    }

    try {
        if (type === 'firstName') {
            isSearchingFirstName.value = true;
        } else {
            isSearchingLastName.value = true;
        }

        const response = await axios.get('/api/customers', {
            params: { q: query, limit: 5 }
        });

        if (type === 'firstName') {
            firstNameResults.value = response.data;
            showFirstNameDropdown.value = response.data.length > 0;
            isSearchingFirstName.value = false;
        } else {
            lastNameResults.value = response.data;
            showLastNameDropdown.value = response.data.length > 0;
            isSearchingLastName.value = false;
        }
    } catch (error) {
        console.error('Error searching customers:', error);
        if (type === 'firstName') {
            isSearchingFirstName.value = false;
            showFirstNameDropdown.value = false;
        } else {
            isSearchingLastName.value = false;
            showLastNameDropdown.value = false;
        }
    }
};

const selectCustomer = (customer, type) => {
    // Fill in all customer details when selecting from dropdown
    form.value.customer.id = customer.id;
    form.value.customer.firstName = customer.first_name;
    form.value.customer.lastName = customer.last_name;
    form.value.customer.phone = customer.contact_number || '';
    form.value.customer.address = customer.address || '';
    form.value.customer.affiliation = customer.affiliation || '';
    form.value.customer.social_media_link = customer.social_media_link || '';

    // Close dropdowns
    showFirstNameDropdown.value = false;
    showLastNameDropdown.value = false;
    firstNameResults.value = [];
    lastNameResults.value = [];

    // Update search fields to match
    firstNameSearch.value = customer.first_name;
    lastNameSearch.value = customer.last_name;
};

const handleFirstNameInput = () => {
    form.value.customer.firstName = firstNameSearch.value;
    searchCustomers(firstNameSearch.value, 'firstName');
};

const handleLastNameInput = () => {
    form.value.customer.lastName = lastNameSearch.value;
    searchCustomers(lastNameSearch.value, 'lastName');
};

const closeDropdowns = () => {
    showFirstNameDropdown.value = false;
    showLastNameDropdown.value = false;
    firstNameResults.value = [];
    lastNameResults.value = [];
};

const rentalDays = computed(() => {
    if (!form.value.pickupDate || !form.value.returnDate) return 0;
    const pickup = new Date(form.value.pickupDate);
    const returnDate = new Date(form.value.returnDate);
    const diffTime = Math.abs(returnDate - pickup);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
});

const isFormValid = computed(() => {
    const hasCustomer = form.value.customer.firstName && form.value.customer.lastName && form.value.customer.address && form.value.customer.phone;
    const hasDates = form.value.pickupDate && form.value.returnDate;
    const hasItems = form.value.items.length > 0;
    const hasPayments = form.value.payments.length > 0 && form.value.payments.every(p => p.amount > 0 && (p.type === 'deposit' || p.type === 'full'));
    const hasIDPhoto = form.value.customerID.photo !== null;
    return hasCustomer && hasDates && hasItems && hasPayments && hasIDPhoto;
});

const addItemRow = () => {
    form.value.items.push({ photo: null, photoPreview: null, description: '' });
};

const onPhotoChange = (event, index) => {
    const file = event.target.files && event.target.files[0];
    if (!file) return;
    form.value.items[index].photo = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        form.value.items[index].photoPreview = e.target.result;
    };
    reader.readAsDataURL(file);
};

const removeItem = (index) => {
    form.value.items.splice(index, 1);
};

const addPayment = () => {
    form.value.payments.push({ amount: 0, type: 'deposit' });
};

const removePayment = (index) => {
    form.value.payments.splice(index, 1);
};

// Camera capture state (single camera used for any item at a time)
const cameraActive = ref(false);
const videoStream = ref(null);
const videoRef = ref(null);
const canvasRef = ref(null);
const currentCameraIndex = ref(null);

// ID Camera capture state
const idCameraActive = ref(false);
const idVideoStream = ref(null);
const idVideoRef = ref(null);
const idCanvasRef = ref(null);

const startCamera = async (index) => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
        videoStream.value = stream;
        cameraActive.value = true;
        currentCameraIndex.value = index;

        // assign video element after DOM updates
        setTimeout(() => {
            if (videoRef.value) {
                videoRef.value.srcObject = stream;
            }
        }, 0);
    } catch (error) {
        console.error('Error accessing camera:', error);
        cameraActive.value = false;
        currentCameraIndex.value = null;
        alert('Unable to access camera. Please check permissions.');
    }
};

const stopCamera = () => {
    if (videoStream.value) {
        videoStream.value.getTracks().forEach(track => track.stop());
    }
    videoStream.value = null;
    cameraActive.value = false;
    currentCameraIndex.value = null;
};

const capturePhoto = () => {
    if (!canvasRef.value || !videoRef.value || currentCameraIndex.value === null) return;

    const videoEl = videoRef.value;
    const canvasEl = canvasRef.value;
    const ctx = canvasEl.getContext('2d');
    canvasEl.width = videoEl.videoWidth;
    canvasEl.height = videoEl.videoHeight;
    ctx.drawImage(videoEl, 0, 0);

    canvasEl.toBlob((blob) => {
        const idx = currentCameraIndex.value;
        const file = new File([blob], `camera-${Date.now()}.jpg`, { type: 'image/jpeg' });
        form.value.items[idx].photo = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            form.value.items[idx].photoPreview = e.target.result;
        };
        reader.readAsDataURL(blob);
    });
    stopCamera();
};

// ID Photo capture methods
const onIDPhotoChange = (event) => {
    const file = event.target.files && event.target.files[0];
    if (!file) return;
    form.value.customerID.photo = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        form.value.customerID.photoPreview = e.target.result;
    };
    reader.readAsDataURL(file);
};

const waitForVideoReady = (videoEl) => {
    if (videoEl.readyState >= 2) {
        return Promise.resolve();
    }
    return new Promise((resolve) => {
        const onLoaded = () => {
            videoEl.removeEventListener('loadedmetadata', onLoaded);
            resolve();
        };
        videoEl.addEventListener('loadedmetadata', onLoaded);
    });
};

const startIDCamera = async () => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
        idVideoStream.value = stream;
        idCameraActive.value = true;

        await nextTick();
        if (idVideoRef.value) {
            idVideoRef.value.srcObject = stream;
            await idVideoRef.value.play().catch(() => {});
        }
    } catch (error) {
        console.error('Error accessing camera:', error);
        idCameraActive.value = false;
        alert('Unable to access camera. Please check permissions.');
    }
};

const stopIDCamera = () => {
    if (idVideoStream.value) {
        idVideoStream.value.getTracks().forEach(track => track.stop());
    }
    idVideoStream.value = null;
    idCameraActive.value = false;
};

const captureIDPhoto = async () => {
    if (!idCanvasRef.value || !idVideoRef.value) return;

    const videoEl = idVideoRef.value;
    const canvasEl = idCanvasRef.value;

    if (videoEl.videoWidth === 0 || videoEl.videoHeight === 0) {
        await waitForVideoReady(videoEl);
    }

    canvasEl.width = videoEl.videoWidth || videoEl.clientWidth || 640;
    canvasEl.height = videoEl.videoHeight || videoEl.clientHeight || 480;
    const ctx = canvasEl.getContext('2d');
    ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);

    canvasEl.toBlob((blob) => {
        if (!blob) return;
        const file = new File([blob], `id-${Date.now()}.jpg`, { type: 'image/jpeg' });
        form.value.customerID.photo = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            form.value.customerID.photoPreview = e.target.result;
        };
        reader.readAsDataURL(blob);
    });
    stopIDCamera();
};

const closeModal = () => {
    closeDropdowns();
    stopIDCamera();
    emit('close');
};

const submitRental = () => {
    if (isFormValid.value) {
        const payload = {
            receipt_number: form.value.receipt_number,
            customer: {
                id: form.value.customer.id,
                firstName: form.value.customer.firstName,
                lastName: form.value.customer.lastName,
                email: form.value.customer.email,
                phone: form.value.customer.phone,
                address: form.value.customer.address,
                affiliation: form.value.customer.affiliation,
                social_media_link: form.value.customer.social_media_link
            },
            customerID: {
                photo: form.value.customerID.photoPreview || null
            },
            pickupDate: form.value.pickupDate,
            returnDate: form.value.returnDate,
            items: form.value.items.map((item) => ({
                description: item.description,
                photoPreview: item.photoPreview || null,
            })),
            payments: form.value.payments.map((payment) => ({
                amount: payment.amount,
                type: payment.type,
            })),
            notes: form.value.notes,
        };
        console.log('Submitting rental:', payload);
        emit('submit', payload);
        closeModal();
    }
};

// Auto calculate return date 2 days after pickup
watch(() => form.value.pickupDate, (newVal) => {
    if (!newVal) {
        form.value.returnDate = '';
        return;
    }
    const d = new Date(newVal);
    d.setDate(d.getDate() + 2);
    // Format as YYYY-MM-DD
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    form.value.returnDate = `${yyyy}-${mm}-${dd}`;
});

const resetForm = () => {
    form.value = createInitialForm();
    firstNameSearch.value = '';
    lastNameSearch.value = '';
    firstNameResults.value = [];
    lastNameResults.value = [];
    showFirstNameDropdown.value = false;
    showLastNameDropdown.value = false;
    stopCamera();
    stopIDCamera();
};

// Reset form when modal is closed
watch(() => props.showModal, (newVal) => {
    if (!newVal) {
        resetForm();
    }
});
</script>
