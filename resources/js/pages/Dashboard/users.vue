<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
    created_at: string;
}

const props = defineProps<{
    users: User[];
}>();

const searchQuery = ref('');

const filteredUsers = computed(() => {
    return props.users.filter(user => {
        const matchesSearch = 
            user.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            user.email.toLowerCase().includes(searchQuery.value.toLowerCase());
        
        return matchesSearch;
    }).sort((a, b) => {
        return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
    });
});

const deleteUser = (id: number) => {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        router.delete(route('dashboard.deleteUser', id));
    }
};

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const isVerified = (verifiedDate?: string) => {
    return verifiedDate !== null && verifiedDate !== undefined;
};
</script>

<template>
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Users</h1>
                <p class="mt-2 text-gray-600">Manage all registered users</p>
            </div>

            <!-- Search -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Search Users
                        </label>
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Search by name or email..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-users text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Total Users</p>
                            <p class="text-2xl font-bold text-gray-800">{{ users.length }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-user-check text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Verified Users</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ users.filter(u => isVerified(u.email_verified_at)).length }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-full">
                            <i class="fas fa-user-clock text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Unverified</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ users.filter(u => !isVerified(u.email_verified_at)).length }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">All Users</h2>
                
                <div v-if="filteredUsers.length === 0" class="text-center py-12 text-gray-500">
                    <i class="fas fa-users-slash text-5xl mb-4"></i>
                    <p v-if="searchQuery">No users found matching your search</p>
                    <p v-else>No users registered yet</p>
                </div>

                <!-- Desktop View -->
                <div v-else class="hidden lg:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Registered
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr 
                                v-for="user in filteredUsers" 
                                :key="user.id"
                            >
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-blue-600 font-semibold text-sm">
                                                    {{ user.name.charAt(0).toUpperCase() }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ user.name }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <a :href="`mailto:${user.email}`" class="hover:text-blue-600">
                                            {{ user.email }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span 
                                        v-if="isVerified(user.email_verified_at)"
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                                    >
                                        <i class="fas fa-check-circle mr-1"></i>Verified
                                    </span>
                                    <span 
                                        v-else
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800"
                                    >
                                        <i class="fas fa-clock mr-1"></i>Unverified
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ formatDate(user.created_at) }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button 
                                        @click="deleteUser(user.id)"
                                        class="text-red-600 hover:text-red-900"
                                        title="Delete user"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="lg:hidden space-y-4">
                    <div 
                        v-for="user in filteredUsers" 
                        :key="user.id"
                        class="border border-gray-200 rounded-lg p-4"
                    >
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center">
                                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span class="text-blue-600 font-semibold text-lg">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <h3 class="font-semibold text-gray-900">{{ user.name }}</h3>
                                    <a :href="`mailto:${user.email}`" class="text-sm text-blue-600 hover:underline">
                                        {{ user.email }}
                                    </a>
                                </div>
                            </div>
                            <span 
                                v-if="isVerified(user.email_verified_at)"
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                            >
                                Verified
                            </span>
                            <span 
                                v-else
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800"
                            >
                                Unverified
                            </span>
                        </div>
                        
                        <div class="space-y-2 text-sm mb-3">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar w-5"></i>
                                <span>{{ formatDate(user.created_at) }}</span>
                            </div>
                        </div>
                        
                        <div class="pt-3 border-t border-gray-200">
                            <button 
                                @click="deleteUser(user.id)"
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                            >
                                <i class="fas fa-trash mr-2"></i>Delete User
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
