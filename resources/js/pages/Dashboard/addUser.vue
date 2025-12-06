<template>
    <Head title="Add User" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">Add New User</h2>
                
                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <div class="mt-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">Name *</label>
                        <input
                            type="text"
                            id="name"
                            v-model="form.name"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>

                    <div class="mt-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                        <input
                            type="email"
                            id="email"
                            v-model="form.email"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <div class="mt-2">
                        <label for="user_type" class="block text-sm font-medium text-gray-700">User Type *</label>
                        <select
                            id="user_type"
                            v-model="form.user_type"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500/50 focus:ring-1"
                            required
                        >
                            <option value="">Select user type</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            <option value="priest">Priest</option>
                        </select>
                        <p v-if="form.errors.user_type" class="mt-1 text-sm text-red-600">{{ form.errors.user_type }}</p>
                    </div>

                    <div class="mt-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
                        <input
                            type="password"
                            id="password"
                            v-model="form.password"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500/50 focus:ring-1"
                            required
                        />
                        <p class="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
                        <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <div class="mt-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password *</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-blue-500 focus:ring-blue-500/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing || !isFormValid"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors"
                        >
                            <span v-if="form.processing">Creating...</span>
                            <span v-else>
                                <i class="fas fa-user-plus mr-2"></i>Create User
                            </span>
                        </button>
                        <button
                            type="button"
                            @click="$inertia.visit('/dashboard/users')"
                            class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
       </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/dashboard/users',
    },
    {
        title: 'Add User',
        href: '/dashboard/users/add',
    },
];

const form = useForm({
    name: '',
    email: '',
    user_type: 'user',
    password: '',
    password_confirmation: '',
});

const isFormValid = computed(() => {
    return form.name.trim() !== '' && 
           form.email.trim() !== '' && 
           form.user_type !== '' &&
           form.password.length >= 8 &&
           form.password === form.password_confirmation;
});

const handleSubmit = () => {
    form.post('/dashboard/users/store', {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
