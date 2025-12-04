<template>
    <Head title="edit Leadership" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">Edit Leadership</h2>
                
                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <!-- File Upload Section -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Photo
                        </label>
                        
                        <div
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop"
                            :class="[
                                'relative border-2 border-dashed rounded-lg p-8 transition-colors',
                                isDragging ? 'border-primary bg-primary/5' : 'border-gray-300 hover:border-gray-400'
                            ]"
                        >
                            <input
                                ref="fileInput"
                                type="file"
                                accept="image/*"
                                @change="handleFileSelect"
                                class="hidden"
                            />

                            <!-- Upload UI -->
                            <div v-if="!previewUrl" class="text-center">
                                <div class="mx-auto w-16 h-16 mb-4 flex items-center justify-center rounded-full bg-gray-100">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>
                                <div class="text-sm text-gray-600 mb-2">
                                    <button
                                        type="button"
                                        @click="$refs.fileInput.click()"
                                        class="font-medium text-primary hover:text-primary/80"
                                    >
                                        Click to upload
                                    </button>
                                    or drag and drop
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 5MB</p>
                            </div>

                            <!-- Preview -->
                            <div v-else class="relative">
                                <img
                                    :src="previewUrl"
                                    alt="Preview"
                                    class="w-full h-64 object-cover rounded-lg"
                                />
                                <button
                                    type="button"
                                    @click="removeFile"
                                    class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Error Message -->
                            <p v-if="fileError" class="mt-2 text-sm text-red-600">{{ fileError }}</p>
                            <p v-if="form.errors.photo" class="mt-2 text-sm text-red-600">{{ form.errors.photo }}</p>
                        </div>
                    </div>

                    <div class="mt-2">
                        <label for="name">Name:</label>
                        <input
                            type="text"
                            id="name"
                            v-model="form.name"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>

                     <div class="mt-2">
                        <label for="position">Position:</label>
                        <input
                            type="text"
                            id="position"
                            v-model="form.position"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.position" class="mt-1 text-sm text-red-600">{{ form.errors.position }}</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4">
                        <button
                        @click="handleSubmit"
                        :disabled="form.name =='' || form.position ==''"
                            type="submit"
                            class="px-4 py-2 bg-primary disabled:bg-gray-900 text-white rounded-lg hover:bg-primary/90 transition-colors"
                        >
                            Save
                        </button>
                        <button
                            type="button"
                            @click="$inertia.visit('/dashboard/leadership')"
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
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
import { ref, defineProps, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm, usePage } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Leadership',
        href: '/dashboard/leadership',
    },
    {
        title: 'Add Leadership',
        href: '/dashboard/leadership/add',
    },
];
const props = defineProps<{ leadership: { id: number; name: string; position: string; photo_path: string } }>();
const page = usePage();

const fileInput = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const previewUrl = ref<string | null>(null);
const fileError = ref<string | null>(null);
const selectedFile = ref<File | null>(null);

const form = useForm({
    photo: null as File | null,
    name: '',
    position: '',
    id: null as number | null,
});

const validateFile = (file: File): boolean => {
    fileError.value = null;

    // Check file type - accept common image formats
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    const fileExtension = file.name.toLowerCase().split('.').pop();
    const validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    
    if (!validTypes.includes(file.type) && !validExtensions.includes(fileExtension || '')) {
        fileError.value = 'Please upload an image file (JPG, PNG, GIF, WEBP)';
        return false;
    }

    // Check file size (12MB)
    if (file.size > 12 * 1024 * 1024) {
        fileError.value = 'File size must be less than 12MB';
        return false;
    }

    return true;
};

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    
    if (file && validateFile(file)) {
        selectedFile.value = file;
        form.photo = file;
        previewUrl.value = URL.createObjectURL(file);
    }
};

const handleDrop = (event: DragEvent) => {
    isDragging.value = false;
    const file = event.dataTransfer?.files[0];
    
    if (file && validateFile(file)) {
        selectedFile.value = file;
        form.photo = file;
        previewUrl.value = URL.createObjectURL(file);
    }
};

const removeFile = () => {
    selectedFile.value = null;
    form.photo = null;
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
        previewUrl.value = null;
    }
    fileError.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const handleSubmit = () => {
    form.post('/dashboard/leadership/update/' + form.id, {
        forceFormData: true,
        onSuccess: () => {
            // Handle success
            form.reset();
            removeFile();
        },
        onError: (errors) => {
            // Handle error
            console.error('Form errors:', errors);
            if (errors.photo) {
                fileError.value = errors.photo;
            }
        },
    });
};

watch(
    () => props.leadership,
    (newLeadership) => {
        form.name = newLeadership.name;
        form.position = newLeadership.position;
        previewUrl.value = page.props.root + '/' + newLeadership.photo_path;
        form.id = newLeadership.id;
    },
    { immediate: true }
);
</script>