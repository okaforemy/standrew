<template>
    <Head title="Edit Event" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">Edit Event</h2>
                
                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <!-- Cover Image Upload Section -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Cover Image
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
                        <label for="title" class="block text-sm font-medium text-gray-700">Event Title</label>
                        <input
                            type="text"
                            id="title"
                            v-model="form.title"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                    </div>

                    <!-- Event Date and Time -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="event_date" class="block text-sm font-medium text-gray-700">Event Date</label>
                            <input
                                type="date"
                                id="event_date"
                                v-model="form.event_date"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                                required
                            />
                            <p v-if="form.errors.event_date" class="mt-1 text-sm text-red-600">{{ form.errors.event_date }}</p>
                        </div>

                        <div>
                            <label for="event_time" class="block text-sm font-medium text-gray-700">Event Time (Optional)</label>
                            <input
                                type="time"
                                id="event_time"
                                v-model="form.event_time"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            />
                            <p v-if="form.errors.event_time" class="mt-1 text-sm text-red-600">{{ form.errors.event_time }}</p>
                        </div>
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">Location (Optional)</label>
                        <input
                            type="text"
                            id="location"
                            v-model="form.location"
                            placeholder="e.g., Parish Hall, Church Grounds"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                        />
                        <p v-if="form.errors.location" class="mt-1 text-sm text-red-600">{{ form.errors.location }}</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            placeholder="Enter event description..."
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
                            <span v-else>Update Event</span>
                        </button>
                        <button
                            type="button"
                            @click="$inertia.visit('/dashboard/events')"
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

interface Event {
    id: number;
    title: string;
    event_date: string;
    event_time?: string;
    location?: string;
    description?: string;
    cover_image: string;
}

const props = defineProps<{
    event: Event;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Events',
        href: '/dashboard/events',
    },
    {
        title: 'Edit Event',
        href: `/dashboard/events/edit/${props.event.id}`,
    },
];

// File upload handling
const fileInput = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const previewUrl = ref<string | null>(null);
const fileError = ref<string | null>(null);
const selectedFile = ref<File | null>(null);

// Format date to YYYY-MM-DD for HTML5 date input
const formatDateForInput = (dateString: string) => {
    const date = new Date(dateString);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

// Format time to HH:MM for HTML5 time input
const formatTimeForInput = (timeString?: string) => {
    if (!timeString) return '';
    // If timeString is in HH:MM:SS format, extract HH:MM
    return timeString.substring(0, 5);
};

const form = useForm({
    cover_image: null as File | null,
    title: props.event.title,
    event_date: formatDateForInput(props.event.event_date),
    event_time: formatTimeForInput(props.event.event_time),
    location: props.event.location || '',
    description: props.event.description || '',
});

// Set initial preview to existing cover image
onMounted(() => {
    if (props.event.cover_image) {
        previewUrl.value = `/${props.event.cover_image}`;
    }
});

const isFormValid = computed(() => {
    return form.title.trim() !== '' && 
           form.event_date !== '';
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
    previewUrl.value = props.event.cover_image ? `/${props.event.cover_image}` : null;
    fileError.value = null;
    
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const handleSubmit = () => {
    form.post(`/dashboard/events/update/${props.event.id}`, {
        onSuccess: () => {
            // Redirect handled by controller
        },
        onError: () => {
            // Errors are automatically handled by the form object
        }
    });
};
</script>
