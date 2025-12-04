
<template>
    <Head title="Leadership" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="p-4 space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-semibold">Leadership Members</h2>
                <Link href="/dashboard/leadership/add" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary/90 transition-colors">
                    Add Leadership
                </Link>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Photo
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Position
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-if="leaderships.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    No leadership members found. Add one to get started.
                                </td>
                            </tr>
                            <tr v-for="leader in leaderships" :key="leader.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img 
                                        :src="`/${leader.photo_path}`" 
                                        :alt="leader.name"
                                        class="h-12 w-12 rounded-full object-cover"
                                    />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ leader.name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ leader.position }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">
                                        <Link 
                                            :href="`/dashboard/leadership/edit/${leader.id}`"
                                            class="text-primary px-2 hover:text-primary/80 transition-colors"
                                        >
                                            Edit
                                        </Link>
                                        <button 
                                            @click="deleteLeader(leader.id)"
                                            class="text-red-600 hover:text-red-800 transition-colors"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
       </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';

interface Leadership {
    id: number;
    name: string;
    position: string;
    photo_path: string;
}

defineProps<{
    leaderships: Leadership[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Leadership',
        href: '/dashboard/leadership',
    },
];

const editLeader = (id: number) => {
    router.visit(`/dashboard/leadership/${id}/edit`);
};

const deleteLeader = (id: number) => {
    if (confirm('Are you sure you want to delete this leadership member?')) {
        router.delete(`/dashboard/leadership/delete/${id}`, {
            onSuccess: () => {
                // Handle success
            },
        });
    }
};
</script>