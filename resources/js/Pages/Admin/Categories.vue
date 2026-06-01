<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const toast = useToast();

// State
const categories = ref([]);
const tagTypes = ref([]);
const loading = ref(true);
const submitting = ref(false);
const editingCategory = ref(null);
const errors = ref({});

// Search and Pagination
const searchQuery = ref('');
const currentPage = ref(1);
const searchTimeout = ref(null);
const pagination = ref({
    total: 0,
    per_page: 25,
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
});

// Form state
const form = ref({
    name: '',
    prefix: '',
    default_rental_fee: 0,
    default_security_deposit: 0,
    tag_types: [],
});

// Load initial data
onMounted(async () => {
    await fetchData();
});

const fetchData = async (page = 1) => {
    try {
        loading.value = true;
        currentPage.value = page;

        const params = new URLSearchParams();
        if (searchQuery.value) {
            params.append('search', searchQuery.value);
        }
        params.append('page', page);

        const response = await fetch(`/api/categories?${params.toString()}`, {
            headers: {
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }

        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('Invalid response format');
        }

        const data = await response.json();
        categories.value = data.categories;
        pagination.value = data.pagination;
        tagTypes.value = data.tagTypes;
        errors.value = {};
    } catch (error) {
        console.error('Error loading categories:', error);
        toast.error('Failed to load categories. Please refresh the page.');
    } finally {
        loading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        name: '',
        prefix: '',
        default_rental_fee: 0,
        default_security_deposit: 0,
        tag_types: [],
    };
    editingCategory.value = null;
    errors.value = {};
};

const handleSearchInput = () => {
    if (searchTimeout.value) {
        clearTimeout(searchTimeout.value);
    }

    searchTimeout.value = setTimeout(() => {
        currentPage.value = 1;
        fetchData(1);
    }, 300);
};

const submitForm = async () => {
    try {
        submitting.value = true;
        errors.value = {};

        const url = editingCategory.value ? `/api/categories/${editingCategory.value.id}` : '/api/categories';
        const method = editingCategory.value ? 'PUT' : 'POST';

        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify(form.value),
        });

        const contentType = response.headers.get('content-type');
        let data;

        if (contentType && contentType.includes('application/json')) {
            data = await response.json();
        } else {
            const text = await response.text();
            console.error('Server returned non-JSON response:', text);
            throw new Error('Server returned invalid response format');
        }

        if (!response.ok) {
            if (data.errors) {
                errors.value = data.errors;
                toast.error('Please check the form errors');
            } else if (data.message) {
                toast.error(data.message);
            }
            return;
        }

        toast.success(editingCategory.value ? 'Category updated successfully' : 'Category created successfully');
        await fetchData(1);
        resetForm();
    } catch (error) {
        console.error('Error submitting form:', error);
        toast.error('An error occurred while saving. Please try again.');
    } finally {
        submitting.value = false;
    }
};

const editCategory = (category) => {
    editingCategory.value = category;
    form.value = {
        name: category.name,
        prefix: category.prefix,
        default_rental_fee: category.default_rental_fee,
        default_security_deposit: category.default_security_deposit,
        tag_types: category.tag_types.map(t => t.id),
    };
    document.querySelector('.category-form')?.scrollIntoView({ behavior: 'smooth' });
};

const deleteCategory = async (category) => {
    if (!confirm(`Are you sure you want to delete "${category.name}"?`)) return;

    try {
        const response = await fetch(`/api/categories/${category.id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
        });

        if (response.ok) {
            toast.success('Category deleted successfully');
            await fetchData(1);
        } else {
            toast.error('Error deleting category');
        }
    } catch (error) {
        console.error('Error deleting category:', error);
        toast.error('An error occurred while deleting the category');
    }
};

const toggleTagType = (tagTypeId) => {
    const index = form.value.tag_types.indexOf(tagTypeId);
    if (index > -1) {
        form.value.tag_types.splice(index, 1);
    } else {
        form.value.tag_types.push(tagTypeId);
    }
};

const getPageNumbers = () => {
    const pages = [];
    const currentPage = pagination.value.current_page;
    const lastPage = pagination.value.last_page;
    const maxPages = 5;

    let startPage = Math.max(1, currentPage - Math.floor(maxPages / 2));
    let endPage = Math.min(lastPage, startPage + maxPages - 1);

    if (endPage - startPage + 1 < maxPages) {
        startPage = Math.max(1, endPage - maxPages + 1);
    }

    for (let i = startPage; i <= endPage; i++) {
        pages.push(i);
    }

    return pages;
};
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Categories Management</h1>
            </div>

            <!-- Main content layout: Form on left (1/3), List on right (2/3) -->
            <div class="grid grid-cols-3 gap-6 relative">
                <!-- Loading Overlay -->
                <div
                    v-if="loading"
                    class="absolute inset-0 bg-white/50 backdrop-blur-sm rounded-lg flex items-center justify-center z-40 col-span-3"
                >
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 animate-spin mb-4">
                            <svg class="h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-600 font-medium">Loading categories...</p>
                    </div>
                </div>

                <!-- Left side: Category Form (1/3) -->
                <div class="category-form">
                    <div class="bg-white rounded-lg shadow p-6 space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ editingCategory ? 'Edit Category' : 'Create New Category' }}
                            </h2>
                        </div>

                        <form @submit.prevent="submitForm" class="space-y-4">
                            <!-- General Form Errors -->
                            <div v-if="errors.form" class="rounded-md bg-red-50 p-4">
                                <div class="text-sm text-red-800">
                                    {{ errors.form[0] }}
                                </div>
                            </div>

                            <!-- Name Field -->
                            <div>
                                <InputLabel for="name" value="Category Name" />
                                <TextInput
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="e.g., Standard Gown"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="errors.name?.[0]" class="mt-2" />
                            </div>

                            <!-- Prefix Field -->
                            <div>
                                <InputLabel for="prefix" value="Prefix" />
                                <TextInput
                                    id="prefix"
                                    v-model="form.prefix"
                                    type="text"
                                    placeholder="e.g., GW"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="errors.prefix?.[0]" class="mt-2" />
                            </div>

                            <!-- Rental Fee Field -->
                            <div>
                                <InputLabel for="rental_fee" value="Default Rental Fee" />
                                <TextInput
                                    id="rental_fee"
                                    v-model.number="form.default_rental_fee"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="0.00"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="errors.default_rental_fee?.[0]" class="mt-2" />
                            </div>

                            <!-- Security Deposit Field -->
                            <div>
                                <InputLabel for="deposit" value="Default Security Deposit" />
                                <TextInput
                                    id="deposit"
                                    v-model.number="form.default_security_deposit"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="0.00"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="errors.default_security_deposit?.[0]" class="mt-2" />
                            </div>

                            <!-- Tag Types Selection -->
                            <div class="border-t pt-4">
                                <InputLabel value="Preferred Tag Types" />
                                <p class="text-sm text-gray-500 mb-3">Select which tag types apply to this category</p>
                                <div class="space-y-2">
                                    <label
                                        v-for="tagType in tagTypes"
                                        :key="tagType.id"
                                        class="flex items-center"
                                    >
                                        <input
                                            type="checkbox"
                                            :checked="form.tag_types.includes(tagType.id)"
                                            @change="toggleTagType(tagType.id)"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                        <span class="ml-3 text-sm text-gray-700">{{ tagType.name }}</span>
                                    </label>
                                </div>
                                <InputError :message="errors.tag_types?.[0]" class="mt-2" />
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-2 pt-4 border-t">
                                <PrimaryButton
                                    type="submit"
                                    class="w-full"
                                    :disabled="submitting"
                                >
                                    {{ submitting ? 'Saving...' : (editingCategory ? 'Update Category' : 'Create Category') }}
                                </PrimaryButton>
                                <SecondaryButton
                                    v-if="editingCategory"
                                    type="button"
                                    @click="resetForm"
                                    class="w-full"
                                >
                                    Cancel
                                </SecondaryButton>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right side: Categories List (2/3) -->
                <div class="col-span-2">
                    <div class="bg-white rounded-lg shadow">
                        <!-- Header with Search -->
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-lg font-semibold text-gray-900">
                                    Categories ({{ pagination.total }})
                                </h2>
                            </div>
                            <!-- Search Bar -->
                            <div class="relative">
                                <TextInput
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="Search categories by name or prefix..."
                                    class="w-full pr-10"
                                    @input="handleSearchInput"
                                />
                                <button
                                    v-if="searchQuery"
                                    @click="searchQuery = ''; handleSearchInput()"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition"
                                    type="button"
                                    title="Clear search"
                                >
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="divide-y divide-gray-200" v-if="categories.length > 0">
                            <div
                                v-for="category in categories"
                                :key="category.id"
                                class="px-6 py-4 hover:bg-gray-50 transition"
                            >
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ category.name }}</p>
                                        <p class="text-xs text-gray-500">
                                            Prefix: <span class="font-medium">{{ category.prefix }}</span>
                                        </p>
                                    </div>
                                    <div class="space-x-2 flex">
                                        <button
                                            @click="editCategory(category)"
                                            class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            @click="deleteCategory(category)"
                                            class="text-red-600 hover:text-red-900 text-sm font-medium"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-3 text-xs text-gray-600">
                                    <div>
                                        <span class="font-medium">Rental Fee:</span> ₱{{ parseFloat(category.default_rental_fee).toFixed(2) }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Security Deposit:</span> ₱{{ parseFloat(category.default_security_deposit).toFixed(2) }}
                                    </div>
                                </div>

                                <div v-if="category.tag_types.length > 0" class="mt-3 flex flex-wrap gap-2">
                                    <span
                                        v-for="tagType in category.tag_types"
                                        :key="tagType.id"
                                        class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded"
                                    >
                                        {{ tagType.name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-else class="px-6 py-12 text-center">
                            <p class="text-gray-500">No categories yet. Create your first category!</p>
                        </div>

                        <!-- Pagination -->
                        <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                            <div class="text-sm text-gray-500">
                                Showing <span class="font-medium">{{ pagination.from }}</span> to
                                <span class="font-medium">{{ pagination.to }}</span> of
                                <span class="font-medium">{{ pagination.total }}</span> results
                            </div>
                            <div class="flex gap-2">
                                <button
                                    @click="fetchData(pagination.current_page - 1)"
                                    :disabled="pagination.current_page === 1"
                                    class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Previous
                                </button>

                                <div class="flex gap-1">
                                    <button
                                        v-for="page in getPageNumbers()"
                                        :key="page"
                                        @click="fetchData(page)"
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
                                    @click="fetchData(pagination.current_page + 1)"
                                    :disabled="pagination.current_page === pagination.last_page"
                                    class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Next
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

