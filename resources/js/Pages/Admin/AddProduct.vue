<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const toast = useToast();

// Form state
const formData = ref({
    item_code: '',
    name: '',
    category_id: '',
    custom_rental_fee: '',
    custom_security_deposit: '',
    status: 'available',
    description: '',
    specifics: {},
    tag_ids: [],
    is_active: true,
});

// Image state
const images = ref([]);
const primaryImageIndex = ref(0);
const cameraActive = ref(false);
const videoStream = ref(null);
const videoElement = ref(null);
const canvasElement = ref(null);

// UI state
const loading = ref(false);
const categories = ref([]);
const tagTypes = ref([]);
const errors = ref({});

const statuses = [
    { value: 'available', label: 'Available' },
    { value: 'rented', label: 'Rented' },
    { value: 'maintenance', label: 'Maintenance' },
    { value: 'retired', label: 'Retired' },
];

// Load categories on mount
onMounted(async () => {
    try {
        const response = await fetch('/api/categories?per_page=1000', {
            headers: {
                'Accept': 'application/json',
            },
        });

        const data = await response.json();
        categories.value = data.categories || [];
    } catch (error) {
        console.error('Error loading categories:', error);
        toast.error('Failed to load categories');
    }
});

// Handle category selection
const handleCategoryChange = async () => {
    if (!formData.value.category_id) {
        tagTypes.value = [];
        formData.value.specifics = {};
        formData.value.tag_ids = [];
        return;
    }

    try {
        const response = await fetch(`/api/categories/${formData.value.category_id}`, {
            headers: {
                'Accept': 'application/json',
            },
        });

        const data = await response.json();
        const category = data.category;

        // Load tag types with tags for this category
        tagTypes.value = category.tag_types || [];

        // Initialize specifics and tag_ids object with tag type fields
        formData.value.specifics = {};
        formData.value.tag_ids = [];
        tagTypes.value.forEach((tagType) => {
            formData.value.specifics[tagType.name] = '';
        });
    } catch (error) {
        console.error('Error loading category details:', error);
        toast.error('Failed to load category specifications');
    }
};

// Image handling functions
const handleFileUpload = (event) => {
    const files = event.target.files;
    if (!files) return;

    Array.from(files).forEach((file) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            images.value.push({
                id: Date.now() + Math.random(),
                src: e.target.result,
                label: '',
                file: file,
            });
            if (images.value.length === 1) {
                primaryImageIndex.value = 0;
            }
        };
        reader.readAsDataURL(file);
    });
};

const startCamera = async () => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' },
            audio: false,
        });
        videoStream.value = stream;
        cameraActive.value = true;

        setTimeout(() => {
            if (videoElement.value) {
                videoElement.value.srcObject = stream;
            }
        }, 0);
    } catch (error) {
        console.error('Error accessing camera:', error);
        toast.error('Unable to access camera. Please check permissions.');
    }
};

const stopCamera = () => {
    if (videoStream.value) {
        videoStream.value.getTracks().forEach(track => track.stop());
    }
    cameraActive.value = false;
};

const capturePhoto = () => {
    if (!canvasElement.value || !videoElement.value) return;

    const context = canvasElement.value.getContext('2d');
    canvasElement.value.width = videoElement.value.videoWidth;
    canvasElement.value.height = videoElement.value.videoHeight;
    context.drawImage(videoElement.value, 0, 0);

    canvasElement.value.toBlob((blob) => {
        const file = new File([blob], `camera-${Date.now()}.jpg`, { type: 'image/jpeg' });
        const reader = new FileReader();
        reader.onload = (e) => {
            images.value.push({
                id: Date.now() + Math.random(),
                src: e.target.result,
                label: 'Camera Capture',
                file: file,
            });
            if (images.value.length === 1) {
                primaryImageIndex.value = 0;
            }
            toast.success('Photo captured');
        };
        reader.readAsDataURL(blob);
    });
};

const removeImage = (index) => {
    images.value.splice(index, 1);
    if (primaryImageIndex.value >= images.value.length && images.value.length > 0) {
        primaryImageIndex.value = images.value.length - 1;
    }
};

const updateImageLabel = (index, label) => {
    images.value[index].label = label;
};

const setPrimaryImage = (index) => {
    primaryImageIndex.value = index;
};

const handleSubmit = async () => {
    try {
        errors.value = {};
        loading.value = true;

        const formPayload = new FormData();

        // Add product data
        formPayload.append('item_code', formData.value.item_code);
        formPayload.append('name', formData.value.name);
        formPayload.append('category_id', formData.value.category_id);
        formPayload.append('custom_rental_fee', formData.value.custom_rental_fee || '');
        formPayload.append('custom_security_deposit', formData.value.custom_security_deposit || '');
        formPayload.append('status', formData.value.status);
        formPayload.append('description', formData.value.description);

        // Add dynamic specifics based on selected tag types
        Object.entries(formData.value.specifics).forEach(([key, value]) => {
            formPayload.append(`specifics[${key}]`, value || '');
        });

        // Add tag IDs
        formData.value.tag_ids.forEach((tagId) => {
            formPayload.append('tag_ids[]', tagId);
        });

        formPayload.append('is_active', formData.value.is_active ? 1 : 0);

        // Add images
        images.value.forEach((image, index) => {
            formPayload.append(`images[${index}][file]`, image.file);
            formPayload.append(`images[${index}][label]`, image.label);
            formPayload.append(`images[${index}][is_primary]`, index === primaryImageIndex.value ? 1 : 0);
        });

        const response = await fetch('/api/products', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: formPayload,
        });

        const data = await response.json();

        if (!response.ok) {
            if (data.errors) {
                errors.value = data.errors;
                toast.error('Please fix the validation errors');
            } else {
                throw new Error(data.message || 'Failed to create product');
            }
            return;
        }

        toast.success('Product created successfully');
        router.visit('/inventory');
    } catch (error) {
        console.error('Error creating product:', error);
        toast.error(error.message || 'Failed to create product');
    } finally {
        loading.value = false;
    }
};

const handleCancel = () => {
    stopCamera();
    router.visit('/inventory');
};
</script>

<template>
    <AdminLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow">
                    <!-- Header -->
                    <div class="border-b border-gray-200 p-6">
                        <h1 class="text-2xl font-bold text-gray-900">Add New Product</h1>
                        <p class="text-gray-500 mt-1">Fill in the details and upload images for your new gown</p>
                    </div>

                    <!-- Form with Two Columns -->
                    <form @submit.prevent="handleSubmit" class="p-6">
                        <div class="grid grid-cols-3 gap-8">
                            <!-- LEFT: Images Section (1/3) -->
                            <div class="col-span-1 space-y-6">
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Product Images</h2>

                                    <!-- Upload Area -->
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center bg-gray-50 hover:border-indigo-500 transition">
                                        <label class="cursor-pointer">
                                            <div class="space-y-2">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20m-14-8l4 4m0 0l-4-4m4 4H8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <p class="text-sm font-medium text-gray-700">Upload or drag images</p>
                                                <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                            </div>
                                            <input
                                                type="file"
                                                multiple
                                                accept="image/*"
                                                @change="handleFileUpload"
                                                class="hidden"
                                            />
                                        </label>
                                    </div>

                                    <!-- Camera Capture -->
                                    <div class="space-y-2">
                                        <button
                                            v-if="!cameraActive"
                                            type="button"
                                            @click="startCamera"
                                            class="w-full px-4 py-2 border border-indigo-600 text-indigo-600 rounded-lg font-medium hover:bg-indigo-50 transition"
                                        >
                                            📷 Capture with Camera
                                        </button>
                                        <div v-else class="space-y-2">
                                            <video
                                                ref="videoElement"
                                                autoplay
                                                playsinline
                                                class="w-full rounded-lg bg-black"
                                            ></video>
                                            <div class="flex gap-2">
                                                <button
                                                    type="button"
                                                    @click="capturePhoto"
                                                    class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition"
                                                >
                                                    ✓ Capture
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="stopCamera"
                                                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition"
                                                >
                                                    ✕ Cancel
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Image Count -->
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold">{{ images.length }}</span> image{{ images.length !== 1 ? 's' : '' }} uploaded
                                    </p>
                                </div>

                                <!-- Image Gallery -->
                                <div v-if="images.length > 0" class="space-y-3">
                                    <h3 class="text-sm font-semibold text-gray-900">Uploaded Images</h3>
                                    <div class="space-y-2 max-h-96 overflow-y-auto">
                                        <div
                                            v-for="(image, index) in images"
                                            :key="image.id"
                                            class="border rounded-lg p-2 bg-gray-50 space-y-2"
                                        >
                                            <!-- Image Preview -->
                                            <div
                                                @click="setPrimaryImage(index)"
                                                :class="[
                                                    'rounded-lg cursor-pointer overflow-hidden border-2 transition',
                                                    primaryImageIndex === index
                                                        ? 'border-indigo-600'
                                                        : 'border-gray-300 hover:border-indigo-400'
                                                ]"
                                            >
                                                <img
                                                    :src="image.src"
                                                    :alt="`Image ${index + 1}`"
                                                    class="w-full h-24 object-cover"
                                                />
                                                <div v-if="primaryImageIndex === index" class="bg-indigo-600 text-white text-xs py-1 text-center font-semibold">
                                                    Primary Image
                                                </div>
                                            </div>

                                            <!-- Label Input -->
                                            <input
                                                :value="image.label"
                                                @input="updateImageLabel(index, $event.target.value)"
                                                type="text"
                                                placeholder="e.g., Front View"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            />

                                            <!-- Remove Button -->
                                            <button
                                                type="button"
                                                @click="removeImage(index)"
                                                class="w-full px-2 py-1 text-sm bg-red-50 text-red-600 rounded hover:bg-red-100 transition"
                                            >
                                                Remove Image
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT: Form Section (2/3) -->
                            <div class="col-span-2 space-y-6">
                                <!-- Basic Information Section -->
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Basic Information</h2>

                                    <!-- Item Code -->
                                    <div>
                                        <label for="item_code" class="block text-sm font-medium text-gray-700 mb-2">
                                            Item Code <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            v-model="formData.item_code"
                                            type="text"
                                            id="item_code"
                                            placeholder="e.g., GW-001"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            :class="{ 'border-red-500': errors.item_code }"
                                            required
                                        />
                                        <p v-if="errors.item_code" class="mt-1 text-sm text-red-500">
                                            {{ errors.item_code[0] }}
                                        </p>
                                    </div>

                                    <!-- Name -->
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                            Product Name <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            v-model="formData.name"
                                            type="text"
                                            id="name"
                                            placeholder="e.g., Elegant White Bridal Gown"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            :class="{ 'border-red-500': errors.name }"
                                            required
                                        />
                                        <p v-if="errors.name" class="mt-1 text-sm text-red-500">
                                            {{ errors.name[0] }}
                                        </p>
                                    </div>

                                    <!-- Category -->
                                    <div>
                                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            Category <span class="text-red-500">*</span>
                                        </label>
                                        <select
                                            v-model="formData.category_id"
                                            @change="handleCategoryChange"
                                            id="category_id"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            :class="{ 'border-red-500': errors.category_id }"
                                            required
                                        >
                                            <option value="">Select a category</option>
                                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                                {{ cat.name }}
                                            </option>
                                        </select>
                                        <p v-if="errors.category_id" class="mt-1 text-sm text-red-500">
                                            {{ errors.category_id[0] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Specifications Section -->
                                <div v-if="tagTypes.length > 0" class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Specifications</h2>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div v-for="tagType in tagTypes" :key="tagType.id">
                                            <label :for="tagType.name" class="block text-sm font-medium text-gray-700 mb-2">
                                                {{ tagType.name }}
                                            </label>
                                            <select
                                                :value="formData.specifics[tagType.name]"
                                                @change="(e) => {
                                                    const selectedTag = tagType.tags.find(t => t.id === +e.target.value);
                                                    if (selectedTag) {
                                                        formData.specifics[tagType.name] = selectedTag.name;
                                                        if (!formData.tag_ids.includes(selectedTag.id)) {
                                                            formData.tag_ids.push(selectedTag.id);
                                                        }
                                                    } else {
                                                        formData.specifics[tagType.name] = '';
                                                    }
                                                }"
                                                :id="tagType.name"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            >
                                                <option value="">Select {{ tagType.name }}</option>
                                                <option v-for="tag in tagType.tags" :key="tag.id" :value="tag.id">
                                                    {{ tag.name }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing Section -->
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Pricing</h2>
                                    <p class="text-sm text-gray-600">Leave blank to use category defaults</p>

                                    <div class="grid grid-cols-2 gap-4">
                                        <!-- Custom Rental Fee -->
                                        <div>
                                            <label for="custom_rental_fee" class="block text-sm font-medium text-gray-700 mb-2">
                                                Custom Rental Fee
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                                <input
                                                    v-model="formData.custom_rental_fee"
                                                    type="number"
                                                    id="custom_rental_fee"
                                                    placeholder="0.00"
                                                    step="0.01"
                                                    min="0"
                                                    class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                                />
                                            </div>
                                            <p v-if="errors.custom_rental_fee" class="mt-1 text-sm text-red-500">
                                                {{ errors.custom_rental_fee[0] }}
                                            </p>
                                        </div>

                                        <!-- Custom Security Deposit -->
                                        <div>
                                            <label for="custom_security_deposit" class="block text-sm font-medium text-gray-700 mb-2">
                                                Custom Security Deposit
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                                <input
                                                    v-model="formData.custom_security_deposit"
                                                    type="number"
                                                    id="custom_security_deposit"
                                                    placeholder="0.00"
                                                    step="0.01"
                                                    min="0"
                                                    class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                                />
                                            </div>
                                            <p v-if="errors.custom_security_deposit" class="mt-1 text-sm text-red-500">
                                                {{ errors.custom_security_deposit[0] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Section -->
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Status</h2>

                                    <!-- Status -->
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                            Current Status <span class="text-red-500">*</span>
                                        </label>
                                        <select
                                            v-model="formData.status"
                                            id="status"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            required
                                        >
                                            <option v-for="s in statuses" :key="s.value" :value="s.value">
                                                {{ s.label }}
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Active Toggle -->
                                    <div class="flex items-center">
                                        <input
                                            v-model="formData.is_active"
                                            type="checkbox"
                                            id="is_active"
                                            class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-2 focus:ring-indigo-500"
                                        />
                                        <label for="is_active" class="ml-3 text-sm font-medium text-gray-700">
                                            Active Product
                                        </label>
                                    </div>
                                </div>

                                <!-- Description Section -->
                                <div class="space-y-4">
                                    <h2 class="text-lg font-semibold text-gray-900">Additional Information</h2>

                                    <!-- Description -->
                                    <div>
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                            Description
                                        </label>
                                        <textarea
                                            v-model="formData.description"
                                            id="description"
                                            rows="4"
                                            placeholder="Add detailed notes about the gown... (condition, special features, care instructions, etc.)"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                        ></textarea>
                                        <p v-if="errors.description" class="mt-1 text-sm text-red-500">
                                            {{ errors.description[0] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                                    <button
                                        type="button"
                                        @click="handleCancel"
                                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        :disabled="loading"
                                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <span v-if="loading">Creating...</span>
                                        <span v-else>Create Product</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>

    <!-- Hidden canvas for camera capture -->
    <canvas ref="canvasElement" class="hidden"></canvas>
</template>

