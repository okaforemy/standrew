<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm, router, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';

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

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Appointment Settings',
        href: '/dashboard/appointment-settings',
    },
];

const form = useForm({
    available_month: '',
    available_days: [] as string[],
    start_time: '09:00',
    end_time: '12:00',
});

// Generate calendar days for the selected month
const selectedMonthDays = ref<number[]>([]);
const selectedMonthYear = ref(new Date().getFullYear());
const enabledDates = ref<number[]>([]); // Track individual dates that are enabled

const months = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
];

// Generate calendar days when month is selected
const generateCalendarDays = () => {
    if (!form.available_month) {
        selectedMonthDays.value = [];
        return;
    }
    
    const monthIndex = months.indexOf(form.available_month);
    const daysInMonth = new Date(selectedMonthYear.value, monthIndex + 1, 0).getDate();
    selectedMonthDays.value = Array.from({ length: daysInMonth }, (_, i) => i + 1);
};

// Get day of week for a specific date
const getDayOfWeek = (day: number) => {
    if (!form.available_month) return '';
    const monthIndex = months.indexOf(form.available_month);
    const date = new Date(selectedMonthYear.value, monthIndex, day);
    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    return dayNames[date.getDay()];
};

// Check if a specific date is enabled
const isDateEnabled = (day: number) => {
    return enabledDates.value.includes(day);
};

// Toggle individual date
const toggleDate = (day: number) => {
    const index = enabledDates.value.indexOf(day);
    if (index > -1) {
        enabledDates.value.splice(index, 1);
    } else {
        enabledDates.value.push(day);
    }
    
    // Update available_days with actual dates in YYYY-MM-DD format
    const monthIndex = months.indexOf(form.available_month);
    const dates = enabledDates.value.map(d => {
        const month = String(monthIndex + 1).padStart(2, '0');
        const dayStr = String(d).padStart(2, '0');
        return `${selectedMonthYear.value}-${month}-${dayStr}`;
    });
    form.available_days = dates;
};

// Watch for month changes and load existing dates
const onMonthChange = () => {
    generateCalendarDays();
    enabledDates.value = [];
    form.available_days = [];
    
    // Load existing dates for this month from settings
    const monthIndex = months.indexOf(form.available_month);
    const existingSetting = props.settings.find(s => s.available_month === form.available_month);
    
    console.log('Month changed to:', form.available_month);
    console.log('Found setting:', existingSetting);
    
    if (existingSetting) {
        if (existingSetting.available_days) {
            const savedDates = existingSetting.available_days.split(',').map(d => d.trim());
            
            // Extract day numbers from saved dates that match current month/year
            savedDates.forEach(dateStr => {
                const date = new Date(dateStr);
                if (date.getMonth() === monthIndex && date.getFullYear() === selectedMonthYear.value) {
                    const day = date.getDate();
                    enabledDates.value.push(day);
                }
            });
            
            // Update form with existing dates
            form.available_days = savedDates;
        }
        
        // Load existing time slots - force update with direct assignment
        console.log('Setting start_time from:', existingSetting.start_time);
        console.log('Setting end_time from:', existingSetting.end_time);
        
        // Extract time from datetime string (format: 2025-12-06T09:00:00.000000Z)
        let startTime = '09:00';
        let endTime = '12:00';
        
        if (existingSetting.start_time) {
            if (existingSetting.start_time.includes('T')) {
                // ISO datetime format - extract time part
                const timePart = existingSetting.start_time.split('T')[1];
                startTime = timePart.substring(0, 5); // Get HH:MM
            } else if (existingSetting.start_time.includes(':')) {
                startTime = existingSetting.start_time.substring(0, 5);
            }
        }
        
        if (existingSetting.end_time) {
            if (existingSetting.end_time.includes('T')) {
                // ISO datetime format - extract time part
                const timePart = existingSetting.end_time.split('T')[1];
                endTime = timePart.substring(0, 5); // Get HH:MM
            } else if (existingSetting.end_time.includes(':')) {
                endTime = existingSetting.end_time.substring(0, 5);
            }
        }
            
        form.start_time = startTime;
        form.end_time = endTime;
        
        console.log('Form times set to:', form.start_time, form.end_time);
    } else {
        // Reset time to defaults if no existing setting
        form.start_time = '09:00';
        form.end_time = '12:00';
    }
};

const submit = () => {
    form.post('/dashboard/appointment-settings/store', {
        onSuccess: () => {
            form.reset();
            selectedMonthDays.value = [];
            enabledDates.value = [];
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
</script>

<template>
    <Head title="Appointment Settings" />

    <AppLayout :breadcrumbs="breadcrumbs">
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
                            @change="onMonthChange"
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

                    <!-- Calendar View -->
                    <div v-if="selectedMonthDays.length > 0" class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Calendar Preview for {{ form.available_month }} {{ selectedMonthYear }}
                        </label>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-7 gap-1">
                                <!-- Day headers -->
                                <div v-for="dayName in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" 
                                     :key="dayName"
                                     class="text-center font-semibold text-gray-600 text-xs py-1">
                                    {{ dayName }}
                                </div>
                                
                                <!-- Empty cells for alignment -->
                                <div v-for="n in new Date(selectedMonthYear, months.indexOf(form.available_month), 1).getDay()"
                                     :key="'empty-' + n"
                                     class="h-8"></div>
                                
                                <!-- Calendar days -->
                                <button
                                    type="button"
                                    v-for="day in selectedMonthDays" 
                                    :key="day"
                                    @click="toggleDate(day)"
                                    :class="[
                                        'h-8 flex items-center justify-center rounded text-xs font-medium transition-all cursor-pointer hover:scale-105',
                                        isDateEnabled(day) 
                                            ? 'bg-green-500 text-white shadow-sm hover:bg-green-600' 
                                            : 'bg-gray-200 text-gray-500 hover:bg-gray-300'
                                    ]">
                                    {{ day }}
                                </button>
                            </div>
                            <div class="mt-4 flex items-center gap-6 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-green-500 rounded"></div>
                                    <span class="text-gray-700">Available</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-gray-200 rounded"></div>
                                    <span class="text-gray-700">Unavailable</span>
                                </div>
                            </div>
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
    </AppLayout>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
