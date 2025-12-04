<template>
    <Head title="edit Leadership" />

    <AppLayout :breadcrumbs="breadcrumbs">
       <div class="px-4 py-6">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl font-semibold mb-6">About</h2>
                <!-- <editor
      id="uuid"
      apiKey="ft1hq73pp20mj7ca8im5dpq4jki93x08danb7z4wzrhr0t06"
      :init="{
        plugins: 'advlist anchor autolink charmap code fullscreen help image insertdatetime link lists media preview searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
        height: 500,
      }"
    /> -->
    <ckeditor
		v-model="data"
		:editor="ClassicEditor"
		:config="config"
	/>
            </div>
       </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, defineProps, watch, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm, usePage } from '@inertiajs/vue3';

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
            xhr.upload.addEventListener('progress', (evt) => {
                if (evt.lengthComputable) {
                    loader.uploadTotal = evt.total;
                    loader.uploaded = evt.loaded;
                }
            });
        }
    }

    _sendRequest(file: File) {
        const data = new FormData();
        data.append('upload', file);
        this.xhr!.send(data);
    }
}

function MyCustomUploadAdapterPlugin(editor: any) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader: any) => {
        return new MyUploadAdapter(loader);
    };
}

const data = ref( '<p>Hello world!</p>' );
const config = computed( () => {
    return {
        licenseKey: 'GPL',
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
        extraPlugins: [MyCustomUploadAdapterPlugin],
        toolbar: [ 
            'undo', 'redo', '|', 
            'heading', '|',
            'bold', 'italic', '|',
            'bulletedList', 'numberedList', '|',
            'outdent', 'indent', '|',
            'alignment', '|',
            'link', 'uploadImage', '|',
            'blockQuote'
        ],
        list: {
            properties: {
                styles: true,
                startIndex: true,
                reversed: true
            }
        },
        image: {
            toolbar: [
                'imageTextAlternative', '|',
                'imageStyle:inline', 'imageStyle:block', 'imageStyle:side'
            ]
        }
    };
} );
// const config = computed( () => {
// 	return {
// 		licenseKey: 'GPL', // Or 'GPL'.
// 		plugins: [ Essentials, Paragraph, Bold, Italic ],
// 		toolbar: [ 'undo', 'redo', '|', 'bold', 'italic' ]
// 	};
// } );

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

</script>