<template>
    <Head title="Merch" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-4 py-6">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Merch Items</h2>
                    <button
                        @click="$inertia.visit('/dashboard/merch/add')"
                        class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Merch Item
                    </button>
                </div>

                <div v-if="merch.length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <p class="mt-4 text-gray-500">No merch items yet. Create your first one!</p>
                </div>

                <div v-else class="grid gap-6">
                    <div
                        v-for="item in merch"
                        :key="item.id"
                        class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                    >
                        <div class="flex gap-4 p-4">
                            <!-- Cover Image -->
                            <div class="flex-shrink-0">
                                <img
                                    v-if="item.cover_image"
                                    :src="`/${item.cover_image}`"
                                    :alt="item.title"
                                    class="w-32 h-32 object-cover rounded-lg"
                                />
                                <div
                                    v-else
                                    class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center"
                                >
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Merch Details -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-xl font-semibold text-gray-900">{{ item.title }}</h3>
                                    <span v-if="item.is_new" class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded">
                                        NEW
                                    </span>
                                </div>
                                
                                <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                    <span class="flex items-center gap-1 font-semibold text-lg text-primary">
                                        ₦{{ formatPrice(item.price) }}
                                    </span>
                                    
                                    <span v-if="item.size" class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        Size: {{ item.size }}
                                    </span>
                                    
                                    <span v-if="item.color" class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                        </svg>
                                        Color: {{ item.color }}
                                    </span>
                                </div>

                                <p class="text-gray-600 line-clamp-2 mb-2">{{ item.description }}</p>
                                
                                <div v-if="item.features" class="text-sm text-gray-500">
                                    <span class="font-medium">Features:</span> {{ item.features }}
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-col gap-2">
                                <button
                                    @click="editMerch(item.id)"
                                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    title="Edit"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                
                                <button
                                    @click="confirmDelete(item)"
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Delete"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div
            v-if="showDeleteModal"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            @click="showDeleteModal = false"
        >
            <div
                class="bg-white rounded-lg p-6 max-w-md mx-4"
                @click.stop
            >
                <h3 class="text-lg font-semibold mb-4">Delete Merch Item</h3>
                <p class="text-gray-600 mb-6">
                    Are you sure you want to delete "{{ merchToDelete?.title }}"? This action cannot be undone.
                </p>
                <div class="flex gap-4 justify-end">
                    <button
                        @click="showDeleteModal = false"
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        @click="deleteMerch"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';

interface Merch {
    id: number;
    title: string;
    description: string;
    cover_image: string | null;
    price: number;
    size: string | null;
    color: string | null;
    is_new: boolean;
    features: string | null;
}

defineProps<{
    merch: Merch[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Merch',
        href: '/dashboard/merch',
    },
];

const showDeleteModal = ref(false);
const merchToDelete = ref<Merch | null>(null);

const formatPrice = (price: number) => {
    return price.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const editMerch = (id: number) => {
    router.visit(`/dashboard/merch/edit/${id}`);
};

const confirmDelete = (item: Merch) => {
    merchToDelete.value = item;
    showDeleteModal.value = true;
};

const deleteMerch = () => {
    if (merchToDelete.value) {
        router.delete(`/dashboard/merch/delete/${merchToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                merchToDelete.value = null;
            },
        });
    }
};
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
