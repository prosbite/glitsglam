<script setup>
import axios from 'axios';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import NewRentalModal from '@/Components/Dashboard/NewRentalModal.vue';

const handleSubmit = async (payload) => {
    try {
        await axios.post(route('api.draft-rentals.store'), payload);
    } catch (error) {
        console.error('Failed to save draft rental:', error);
    } finally {
        window.location.href = '/dashboard';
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
