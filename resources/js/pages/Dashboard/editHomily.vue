<template>
    <Head title="Edit Homily" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">Edit Homily</h2>
                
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
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input
                            type="text"
                            id="title"
                            v-model="form.title"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                        <input
                            type="date"
                            id="date"
                            v-model="form.date"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.date" class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p>
                    </div>

                    <!-- Season -->
                    <div>
                        <label for="season" class="block text-sm font-medium text-gray-700">Liturgical Season</label>
                         <input
                            type="text"
                            id="season"
                            v-model="form.season"
                            placeholder="First Sunday of Advent Year A"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.season" class="mt-1 text-sm text-red-600">{{ form.errors.season }}</p>
                    </div>

                    <!-- Scripture Reading -->
                    <div>
                        <label for="reading" class="block text-sm font-medium text-gray-700">Scripture Reading</label>
                        <input
                            type="text"
                            id="reading"
                            v-model="form.reading"
                            placeholder="e.g., John 18:33-37"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                            required
                        />
                        <p v-if="form.errors.reading" class="mt-1 text-sm text-red-600">{{ form.errors.reading }}</p>
                    </div>

                    <!-- Preacher -->
                    <div>
                        <label for="preacher" class="block text-sm font-medium text-gray-700">Preacher (Optional)</label>
                        <input
                            type="text"
                            id="preacher"
                            v-model="form.preacher"
                            placeholder="e.g., Rev. Fr. Ben"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:border-primary focus:ring-primary/50 focus:ring-1"
                        />
                        <p v-if="form.errors.preacher" class="mt-1 text-sm text-red-600">{{ form.errors.preacher }}</p>
                    </div>

                    <!-- Content Editor -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Homily Content</label>
                        <ckeditor
                            v-model="form.content"
                            :editor="ClassicEditor"
                            :config="config"
                        />
                        <p v-if="form.errors.content" class="mt-1 text-sm text-red-600">{{ form.errors.content }}</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="form.processing || !isFormValid"
                            class="px-4 py-2 bg-primary disabled:bg-gray-400 text-white rounded-lg hover:bg-primary/90 transition-colors"
                        >
                            <span v-if="form.processing">Updating...</span>
                            <span v-else>Update Homily</span>
                        </button>
                        <button
                            type="button"
                            @click="$inertia.visit('/dashboard/homilies')"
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

import { 
    ClassicEditor, 
    Essentials, 
    Paragraph, 
    Bold, 
    Italic,
    Heading,
    Link,
    List,
    ListProperties,
    Indent,
    BlockQuote,
    Alignment,
    Image,
    ImageUpload,
    ImageToolbar,
    ImageCaption,
    ImageStyle,
    ImageResize,
    Undo
} from 'ckeditor5';

import { Ckeditor } from '@ckeditor/ckeditor5-vue';
import 'ckeditor5/ckeditor5.css';

interface Homily {
    id: number;
    title: string;
    date: string;
    season: string;
    reading: string;
    preacher?: string;
    content: string;
    cover_image: string;
}

const props = defineProps<{
    homily: Homily;
}>();

// Custom Upload Adapter
class MyUploadAdapter {
    loader: any;
    xhr: XMLHttpRequest | null = null;

    constructor(loader: any) {
        this.loader = loader;
    }

    upload() {
        return this.loader.file.then((file: File) => new Promise((resolve, reject) => {
            this._initRequest();
            this._initListeners(resolve, reject, file);
            this._sendRequest(file);
        }));
    }

    abort() {
        if (this.xhr) {
            this.xhr.abort();
        }
    }

    _initRequest() {
        const xhr = this.xhr = new XMLHttpRequest();
        const csrfToken = document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement;
        
        xhr.open('POST', '/dashboard/upload-image', true);
        
        if (csrfToken) {
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken.content);
        }
        
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.responseType = 'json';
    }

    _initListeners(resolve: any, reject: any, file: File) {
        const xhr = this.xhr!;
        const loader = this.loader;
        const genericErrorText = `Couldn't upload file: ${file.name}.`;

        xhr.addEventListener('error', () => reject(genericErrorText));
        xhr.addEventListener('abort', () => reject());
        xhr.addEventListener('load', () => {
            const response = xhr.response;

            if (!response || response.error) {
                return reject(response && response.error ? response.error.message : genericErrorText);
            }

            resolve({
                default: response.url
            });
        });

        if (xhr.upload) {
            xhr.upload.addEventListener('progress', (evt: ProgressEvent) => {
                if (evt.lengthComputable) {
                    loader.uploadTotal = evt.total;
                    loader.uploaded = evt.loaded;
                }
            });
        }
    }

    _sendRequest(file: File) {
        const data = new FormData();
        data.append('image', file);
        this.xhr!.send(data);
    }
}

function MyCustomUploadAdapterPlugin(editor: any) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader: any) => {
        return new MyUploadAdapter(loader);
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Homilies',
        href: '/dashboard/homilies',
    },
    {
        title: 'Edit Homily',
        href: `/dashboard/homilies/edit/${props.homily.id}`,
    },
];

// CKEditor Configuration
const config = {
    plugins: [
        Essentials,
        Paragraph,
        Bold,
        Italic,
        Heading,
        Link,
        List,
        ListProperties,
        Indent,
        BlockQuote,
        Alignment,
        Image,
        ImageUpload,
        ImageToolbar,
        ImageCaption,
        ImageStyle,
        ImageResize,
        Undo
    ],
    toolbar: [
        'undo', 'redo', '|',
        'heading', '|',
        'bold', 'italic', '|',
        'link', 'blockQuote', '|',
        'bulletedList', 'numberedList', 'outdent', 'indent', '|',
        'alignment', '|',
        'uploadImage'
    ],
    heading: {
        options: [
            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
        ]
    },
    image: {
        toolbar: [
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side',
            '|',
            'toggleImageCaption',
            'imageTextAlternative'
        ]
    },
    list: {
        properties: {
            styles: true,
            startIndex: true,
            reversed: true
        }
    },
    extraPlugins: [MyCustomUploadAdapterPlugin],
    licenseKey: 'GPL'
};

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

const form = useForm({
    cover_image: null as File | null,
    title: props.homily.title,
    date: formatDateForInput(props.homily.date),
    season: props.homily.season,
    reading: props.homily.reading,
    preacher: props.homily.preacher || '',
    content: props.homily.content,
});

// Set initial preview to existing cover image
onMounted(() => {
    if (props.homily.cover_image) {
        previewUrl.value = `/${props.homily.cover_image}`;
    }
});

const isFormValid = computed(() => {
    return form.title.trim() !== '' && 
           form.date !== '' && 
           form.reading.trim() !== '' && 
           form.content.trim() !== '';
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
    previewUrl.value = props.homily.cover_image ? `/${props.homily.cover_image}` : null;
    fileError.value = null;
    
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const handleSubmit = () => {
    form.post(`/dashboard/homilies/update/${props.homily.id}`, {
        onSuccess: () => {
            // Redirect handled by controller
        },
        onError: () => {
            // Errors are automatically handled by the form object
        }
    });
};
</script>
