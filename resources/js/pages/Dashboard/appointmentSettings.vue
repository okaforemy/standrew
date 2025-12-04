<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

interface AppointmentSetting {
    id: number;
    available_month: string;
    available_days: string;
    start_time: string;
    end_time: string;
}

const props = defineProps<{
    settings: AppointmentSetting[];
}>();

const form = useForm({
    available_month: '',
    available_days: [] as string[],
    start_time: '09:00',
    end_time: '12:00',
});

const months = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
];

const daysOfWeek = [
    { value: 'Monday', label: 'Monday' },
    { value: 'Tuesday', label: 'Tuesday' },
    { value: 'Wednesday', label: 'Wednesday' },
    { value: 'Thursday', label: 'Thursday' },
    { value: 'Friday', label: 'Friday' },
    { value: 'Saturday', label: 'Saturday' },
    { value: 'Sunday', label: 'Sunday' },
];

const submit = () => {
    form.post('/dashboard/appointment-settings/store', {
        onSuccess: () => {
            form.reset();
        },
    });
};

const deleteSetting = (id: number) => {
    if (confirm('Are you sure you want to delete this setting?')) {
        router.delete('/dashboard/appointment-settings/delete/' + id, {
            onSuccess: () => {
                // Handle success if needed
            },
        });
    }
};

const toggleDay = (day: string) => {
    const index = form.available_days.indexOf(day);
    if (index > -1) {
        form.available_days.splice(index, 1);
    } else {
        form.available_days.push(day);
    }
};
</script>

<template>
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Appointment Settings</h1>
                <p class="mt-2 text-gray-600">Configure available months, days, and time slots for appointments</p>
            </div>

            <!-- Add New Setting Form -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Add Availability</h2>
                
                <form @submit.prevent="submit">
                    <!-- Month Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select Month *
                        </label>
                        <select 
                            v-model="form.available_month" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Choose a month</option>
                            <option v-for="month in months" :key="month" :value="month">
                                {{ month }}
                            </option>
                        </select>
                        <div v-if="form.errors.available_month" class="text-red-600 text-sm mt-1">
                            {{ form.errors.available_month }}
                        </div>
                    </div>

                    <!-- Days Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Select Available Days *
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label 
                                v-for="day in daysOfWeek" 
                                :key="day.value"
                                class="flex items-center space-x-2 cursor-pointer"
                            >
                                <input 
                                    type="checkbox"
                                    :value="day.value"
                                    :checked="form.available_days.includes(day.value)"
                                    @change="toggleDay(day.value)"
                                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                >
                                <span class="text-gray-700">{{ day.label }}</span>
                            </label>
                        </div>
                        <div v-if="form.errors.available_days" class="text-red-600 text-sm mt-1">
                            {{ form.errors.available_days }}
                        </div>
                    </div>

                    <!-- Time Slots -->
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Start Time *
                            </label>
                            <input 
                                type="time" 
                                v-model="form.start_time"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <div v-if="form.errors.start_time" class="text-red-600 text-sm mt-1">
                                {{ form.errors.start_time }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                End Time *
                            </label>
                            <input 
                                type="time" 
                                v-model="form.end_time"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <div v-if="form.errors.end_time" class="text-red-600 text-sm mt-1">
                                {{ form.errors.end_time }}
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="w-full md:w-auto px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors"
                    >
                        <span v-if="form.processing">Saving...</span>
                        <span v-else>
                            <i class="fas fa-plus mr-2"></i>Add Availability
                        </span>
                    </button>
                </form>
            </div>

            <!-- Existing Settings List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Current Availability Settings</h2>
                
                <div v-if="settings.length === 0" class="text-center py-12 text-gray-500">
                    <i class="fas fa-calendar-times text-5xl mb-4"></i>
                    <p>No availability settings configured yet</p>
                </div>

                <div v-else class="space-y-4">
                    <div 
                        v-for="setting in settings" 
                        :key="setting.id"
                        class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
                    >
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <span class="text-lg font-semibold text-gray-800">
                                        {{ setting.available_month }}
                                    </span>
                                </div>
                                
                                <div class="mb-2">
                                    <span class="text-sm text-gray-600">Days: </span>
                                    <span class="text-sm font-medium text-gray-800">
                                        {{ setting.available_days }}
                                    </span>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Time: </span>
                                    <span class="text-sm font-medium text-gray-800">
                                        {{ setting.start_time }} - {{ setting.end_time }}
                                    </span>
                                </div>
                            </div>
                            
                            <button 
                                @click="deleteSetting(setting.id)"
                                class="ml-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                            >
                                <i class="fas fa-trash"></i>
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
