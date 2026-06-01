<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const sidebarOpen = ref(true);
const mobileOpen = ref(false);

const navItems = [
    {
        label: 'Dashboard',
        icon: 'M3 12a9 9 0 0 1 9-9a.75.75 0 1 1 0 1.5A7.5 7.5 0 1 0 18.75 9a.75.75 0 1 1 1.5 0a9 9 0 0 1-9 9',
        route: 'dashboard',
    },
    {
        label: 'Rentals',
        icon: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2m0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8m-1-13h2v6h-2zm0 8h2v2h-2z',
        route: 'rentals',
    },
    {
        label: 'Inventory',
        icon: 'M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-1-2-2-2M1 3c0 .55.45 1 1 1h1l3.6 7.59-1.35 2.45c-.1.2-.15.42-.15.65 0 1.1.9 2 2 2h12c.55 0 1-.45 1-1s-.45-1-1-1H9.45c-.25 0-.45-.15-.49-.4L8.1 11h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1c-.55 0-1 .45-1 1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z',
        route: 'inventory',
    },
    {
        label: 'Categories',
        icon: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2m0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8m3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z',
        route: 'categories',
    },
    {
        label: 'Tags',
        icon: 'M21 12a1 1 0 0 0-.22-.63l-4.75-6A1 1 0 0 0 15 5H9a1 1 0 0 0-.79.37l-4.75 6a1 1 0 0 0 0 1.26l4.75 6A1 1 0 0 0 9 19h6a1 1 0 0 0 .79-.37l4.75-6A1 1 0 0 0 21 12M10 7h4l3 4-3 4h-4l-3-4Z',
        route: 'tags',
    },
];
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Desktop Sidebar -->
        <div class="hidden md:flex"
            :class="[
                'transition-all duration-300 ease-in-out flex flex-col bg-gradient-to-b from-gray-900 to-gray-800 text-white',
                sidebarOpen ? 'w-64' : 'w-20',
            ]"
        >
            <!-- Logo and Name -->
            <div class="p-4 border-b border-gray-700 flex items-center justify-between">
                <div v-if="sidebarOpen" class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center font-bold text-sm">
                        GG
                    </div>
                    <span class="font-bold text-lg">Glitz&Glam</span>
                </div>
                <div v-else class="flex justify-center w-full">
                    <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center font-bold text-sm">
                        GG
                    </div>
                </div>
            </div>

            <!-- Navigation Items -->
            <nav class="flex-1 px-2 py-6 space-y-2">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="route(item.route)"
                    :class="[
                        'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200',
                        route().current(item.route)
                            ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white'
                            : 'text-gray-300 hover:bg-gray-700 hover:text-white',
                    ]"
                >
                    <svg
                        class="w-5 h-5 flex-shrink-0"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path :d="item.icon" />
                    </svg>
                    <span v-if="sidebarOpen" class="font-medium text-sm">
                        {{ item.label }}
                    </span>
                </Link>
            </nav>

            <!-- Toggle Button -->
            <div class="p-4 border-t border-gray-700">
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-700 transition-colors"
                >
                    <svg
                        :class="[
                            'w-5 h-5 transition-transform duration-300',
                            sidebarOpen ? 'rotate-180' : '',
                        ]"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Sidebar (overlay) -->
        <div v-if="mobileOpen" class="md:hidden fixed inset-0 z-40 flex">
            <div class="fixed inset-0 bg-black bg-opacity-50" @click="mobileOpen = false"></div>
            <div class="relative w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white">
                <!-- reuse the same content as desktop sidebar -->
                <div class="p-4 border-b border-gray-700 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center font-bold text-sm">
                            GG
                        </div>
                        <span class="font-bold text-lg">Glitz&Glam</span>
                    </div>
                    <button class="p-2" @click="mobileOpen = false">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 px-2 py-6 space-y-2">
                    <Link
                        v-for="item in navItems"
                        :key="item.label"
                        :href="route(item.route)"
                        @click="mobileOpen = false"
                        :class="[
                            'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200',
                            route().current(item.route)
                                ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white'
                                : 'text-gray-300 hover:bg-gray-700 hover:text-white',
                        ]"
                    >
                        <svg
                            class="w-5 h-5 flex-shrink-0"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path :d="item.icon" />
                        </svg>
                        <span class="font-medium text-sm">
                            {{ item.label }}
                        </span>
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-md hover:bg-gray-100">
                        <svg class="w-6 h-6 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-2xl font-bold text-gray-900">
                    {{ route().current('dashboard') ? '' : '' }}
                    {{ route().current('rentals') ? '' : '' }}
                    {{ route().current('inventory') ? '' : '' }}
                    {{ route().current('categories') ? '' : '' }}
                    {{ route().current('tags') ? 'Tags' : '' }}
                    </h1>
                </div>

                <!-- User Menu -->
                <div class="relative">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <span class="inline-flex rounded-md">
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                >
                                    {{ $page.props.auth.user.name }}

                                    <svg
                                        class="-me-0.5 ms-2 h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </button>
                            </span>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Profile
                            </DropdownLink>
                            <DropdownLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-auto p-6">
                <slot />
            </div>
        </div>
    </div>
</template>
