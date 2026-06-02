<script setup>
import axios from 'axios';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import NewRentalModal from '@/Components/Dashboard/NewRentalModal.vue';
import { useToast } from 'vue-toastification';

const toast = useToast();

const handleSubmit = async (payload) => {
    try {
        await axios.post(route('api.draft-rentals.store'), payload);
        window.location.href = '/dashboard';
    } catch (error) {
        console.error('Failed to save draft rental:', error);
        const message = error?.response?.data?.message || error?.message || 'Failed to save draft rental';
        toast.error(message);
    }
};
</script>

<template>
    <AdminLayout>
        <div class="mx-auto py-8">
            <NewRentalModal :show-modal="true" inline @submit="handleSubmit" @close="() => (window.location.href = route('dashboard'))" />
        </div>
    </AdminLayout>
</template>

<style scoped></style>
