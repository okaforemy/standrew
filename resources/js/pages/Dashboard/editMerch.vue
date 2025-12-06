<template>
    <Head title="Edit Merch" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">Edit Merch Item</h2>
                
                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <!-- Cover Image Upload Section -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Product Image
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
                                <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 5MB (Leave empty to keep current image)</p>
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
                            <p v-if="form.errors.cover_image" class="mt-2 text-sm text-red-600">{{ form.errors.cover_image }}</p>
                        </div>
                    </div>

                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">Product Title</label>
                        <input
                            type="text"
                            id="title"
                            v-model="form.title"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Price (₦)</label>
                        <input
                            type="number"
                            id="price"
                            v-model="form.price"
                            step="0.01"
                            min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
                    </div>

                    <!-- Size and Color -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700">Size (Optional)</label>
                            <input
                                type="text"
                                id="size"
                                v-model="form.size"
                                placeholder="e.g., S, M, L, XL"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            />
                            <p v-if="form.errors.size" class="mt-1 text-sm text-red-600">{{ form.errors.size }}</p>
                        </div>

                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700">Color (Optional)</label>
                            <input
                                type="text"
                                id="color"
                                v-model="form.color"
                                placeholder="e.g., White, Black, Blue"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            />
                            <p v-if="form.errors.color" class="mt-1 text-sm text-red-600">{{ form.errors.color }}</p>
                        </div>
                    </div>

                    <!-- Features -->
                    <div>
                        <label for="features" class="block text-sm font-medium text-gray-700">Features (Optional)</label>
                        <input
                            type="text"
                            id="features"
                            v-model="form.features"
                            placeholder="e.g., Cotton blend, Machine washable"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                        />
                        <p class="mt-1 text-xs text-gray-500">Separate multiple features with commas</p>
                        <p v-if="form.errors.features" class="mt-1 text-sm text-red-600">{{ form.errors.features }}</p>
                    </div>

                    <!-- Is New Badge -->
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="is_new"
                            v-model="form.is_new"
                            class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary"
                        />
                        <label for="is_new" class="ml-2 text-sm font-medium text-gray-700">
                            Mark as "New" item
                        </label>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            placeholder="Enter product description..."
                            required
                        ></textarea>
                        <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="form.processing || !isFormValid"
                            class="px-4 py-2 bg-primary disabled:bg-gray-400 text-white rounded-lg hover:bg-primary/90 transition-colors"
                        >
                            <span v-if="form.processing">Updating...</span>
                            <span v-else>Update Merch Item</span>
                        </button>
                        <button
                            type="button"
                            @click="$inertia.visit('/dashboard/merch')"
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
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

interface Merch {
    id: number;
    title: string;
    price: string;
    size?: string;
    color?: string;
    features?: string;
    is_new: boolean;
    description: string;
    cover_image: string;
}

const props = defineProps<{
    merch: Merch;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Merch',
        href: '/dashboard/merch',
    },
    {
        title: 'Edit Merch',
        href: `/dashboard/merch/edit/${props.merch.id}`,
    },
];

// File upload handling
const fileInput = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const previewUrl = ref<string | null>(null);
const fileError = ref<string | null>(null);
const selectedFile = ref<File | null>(null);

const form = useForm({
    cover_image: null as File | null,
    title: props.merch.title,
    price: props.merch.price,
    size: props.merch.size || '',
    color: props.merch.color || '',
    features: props.merch.features || '',
    is_new: props.merch.is_new,
    description: props.merch.description,
});

// Set initial preview to existing cover image
onMounted(() => {
    if (props.merch.cover_image) {
        previewUrl.value = `/${props.merch.cover_image}`;
    }
});

const isFormValid = computed(() => {
    return form.title.trim() !== '' && 
           form.price !== '' &&
           form.description.trim() !== '';
});

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    
    if (files && files.length > 0) {
        validateAndSetFile(files[0]);
    }
};

const handleDrop = (event: DragEvent) => {
    isDragging.value = false;
    const files = event.dataTransfer?.files;
    
    if (files && files.length > 0) {
        validateAndSetFile(files[0]);
    }
};

const validateAndSetFile = (file: File) => {
    fileError.value = null;
    
    // Validate file type
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    if (!validTypes.includes(file.type)) {
        fileError.value = 'Please upload a valid image file (JPEG, JPG, PNG, or WEBP)';
        return;
    }
    
    // Validate file size (5MB)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
        fileError.value = 'File size must be less than 5MB';
        return;
    }
    
    selectedFile.value = file;
    form.cover_image = file;
    
    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        previewUrl.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
};

const removeFile = () => {
    selectedFile.value = null;
    form.cover_image = null;
    previewUrl.value = props.merch.cover_image ? `/${props.merch.cover_image}` : null;
    fileError.value = null;
    
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const handleSubmit = () => {
    form.post(`/dashboard/merch/update/${props.merch.id}`, {
        onSuccess: () => {
            // Redirect handled by controller
        },
        onError: () => {
            // Errors are automatically handled by the form object
        }
    });
};
</script>
