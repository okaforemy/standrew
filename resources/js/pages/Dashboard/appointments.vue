<script setup lang="ts">
import { ref, computed } from 'vue';
import { router, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';

interface Appointment {
    id: number;
    name: string;
    phone: string;
    priest: string;
    appointment_date: string;
    appointment_time: string;
    description?: string;
    created_at: string;
}

const props = defineProps<{
    appointments: Appointment[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Appointments',
        href: '/dashboard/appointments',
    },
];

const searchQuery = ref('');
const filterStatus = ref('all');
const showDeleteModal = ref(false);
const appointmentToDelete = ref<number | null>(null);
const appointmentNameToDelete = ref('');

const filteredAppointments = computed(() => {
    return props.appointments.filter(appointment => {
        const matchesSearch = 
            appointment.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            appointment.phone.includes(searchQuery.value);
        
        return matchesSearch;
    }).sort((b, a) => {
        // Sort by date, most recent first
        return new Date(b.appointment_date).getTime() - new Date(a.appointment_date).getTime();
    });
});

const confirmDelete = (id: number, name: string) => {
    appointmentToDelete.value = id;
    appointmentNameToDelete.value = name;
    showDeleteModal.value = true;
};

const deleteAppointment = () => {
    if (appointmentToDelete.value) {
        router.delete(`/dashboard/appointments/delete/${appointmentToDelete.value}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                appointmentToDelete.value = null;
                appointmentNameToDelete.value = '';
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    appointmentToDelete.value = null;
    appointmentNameToDelete.value = '';
};

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        weekday: 'long',
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
};

const formatTime = (timeString: string) => {
    // Handle both full datetime and time-only formats
    const time = timeString.includes('T') ? new Date(timeString) : new Date(`2000-01-01T${timeString}`);
    return time.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: true
    });
};

const isPastAppointment = (dateString: string, timeString: string) => {
    const appointmentDateTime = new Date(`${dateString}T${timeString}`);
    return appointmentDateTime < new Date();
};

const isUpcoming = (dateString: string, timeString: string) => {
    const appointmentDateTime = new Date(`${dateString}T${timeString}`);
    const now = new Date();
    const sevenDaysFromNow = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
    return appointmentDateTime > now && appointmentDateTime <= sevenDaysFromNow;
};
</script>

<template>
     <Head title="Appointments" />

    <AppLayout :breadcrumbs="breadcrumbs">
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Appointments</h1>
                <p class="mt-2 text-gray-600">View and manage all appointment bookings</p>
            </div>

            <!-- Search and Filter -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Search Appointments
                        </label>
                        <input 
                            v-model="searchQuery"
                            type="text" 
                            placeholder="Search by name or phone..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="fas fa-calendar-check text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Total Appointments</p>
                            <p class="text-2xl font-bold text-gray-800">{{ appointments.length }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="fas fa-clock text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Upcoming (7 days)</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ appointments.filter(a => isUpcoming(a.appointment_date, a.appointment_time)).length }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-gray-100 rounded-full">
                            <i class="fas fa-history text-2xl text-gray-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Past Appointments</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ appointments.filter(a => isPastAppointment(a.appointment_date, a.appointment_time)).length }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointments List -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">All Appointments</h2>
                
                <div v-if="filteredAppointments.length === 0" class="text-center py-12 text-gray-500">
                    <i class="fas fa-calendar-times text-5xl mb-4"></i>
                    <p v-if="searchQuery">No appointments found matching your search</p>
                    <p v-else>No appointments booked yet</p>
                </div>

                <!-- Desktop View -->
                <div v-else class="hidden lg:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Phone
                                </th>
                                
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Time
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr 
                                v-for="appointment in filteredAppointments" 
                                :key="appointment.id"
                                :class="{ 'bg-gray-50': isPastAppointment(appointment.appointment_date, appointment.appointment_time) }"
                            >
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ appointment.name }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <a :href="`tel:${appointment.phone}`" class="hover:text-blue-600">
                                            {{ appointment.phone }}
                                        </a>
                                    </div>
                                </td>
                                
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ formatDate(appointment.appointment_date) }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ formatTime(appointment.appointment_time) }}
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs truncate">
                                        {{ appointment.description || 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span 
                                        v-if="isUpcoming(appointment.appointment_date, appointment.appointment_time)"
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                                    >
                                        Upcoming
                                    </span>
                                    <span 
                                        v-else-if="isPastAppointment(appointment.appointment_date, appointment.appointment_time)"
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800"
                                    >
                                        Past
                                    </span>
                                    <span 
                                        v-else
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"
                                    >
                                        Scheduled
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button 
                                        @click="confirmDelete(appointment.id, appointment.name)"
                                        class="text-red-600 hover:text-red-900 cursor-pointer"
                                    >Delete
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="lg:hidden space-y-4">
                    <div 
                        v-for="appointment in filteredAppointments" 
                        :key="appointment.id"
                        class="border border-gray-200 rounded-lg p-4"
                        :class="{ 'bg-gray-50': isPastAppointment(appointment.appointment_date, appointment.appointment_time) }"
                    >
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ appointment.name }}</h3>
                                <a :href="`tel:${appointment.phone}`" class="text-sm text-blue-600 hover:underline">
                                    {{ appointment.phone }}
                                </a>
                            </div>
                            <span 
                                v-if="isUpcoming(appointment.appointment_date, appointment.appointment_time)"
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                            >
                                Upcoming
                            </span>
                            <span 
                                v-else-if="isPastAppointment(appointment.appointment_date, appointment.appointment_time)"
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800"
                            >
                                Past
                            </span>
                            <span 
                                v-else
                                class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"
                            >
                                Scheduled
                            </span>
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-user-tie w-5"></i>
                                <span class="font-medium">{{ appointment.priest }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar w-5"></i>
                                <span>{{ formatDate(appointment.appointment_date) }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-clock w-5"></i>
                                <span>{{ formatTime(appointment.appointment_time) }}</span>
                            </div>
                            <div v-if="appointment.description" class="flex items-start text-gray-600">
                                <i class="fas fa-comment w-5 mt-1"></i>
                                <span>{{ appointment.description }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-t border-gray-200">
                            <button 
                                @click="confirmDelete(appointment.id, appointment.name)"
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                            >
                                <i class="fas fa-trash mr-2"></i>Delete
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
        @click="cancelDelete"
    >
        <div 
            class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 p-6"
            @click.stop
        >
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
            
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">
                Delete Appointment
            </h3>
            
            <p class="text-gray-600 text-center mb-6">
                Are you sure you want to delete the appointment for <strong>{{ appointmentNameToDelete }}</strong>? This action cannot be undone.
            </p>
            
            <div class="flex gap-3">
                <button
                    @click="cancelDelete"
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                >
                    Cancel
                </button>
                <button
                    @click="deleteAppointment"
                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                >
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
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
