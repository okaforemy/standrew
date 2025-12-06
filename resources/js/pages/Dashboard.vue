<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Users, Calendar, BookOpen, ShoppingBag, UserCircle, TrendingUp, Clock } from 'lucide-vue-next';

interface DashboardStats {
    totalUsers: number;
    totalAppointments: number;
    totalEvents: number;
    totalHomilies: number;
    totalMerch: number;
    totalLeadership: number;
    recentAppointments: Array<{
        id: number;
        name: string;
        appointment_date: string;
        priest: string;
    }>;
    upcomingEvents: Array<{
        id: number;
        title: string;
        event_date: string;
    }>;
}

const props = defineProps<{
    stats: DashboardStats;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
            <!-- Welcome Section -->
            <div class="rounded-xl bg-gradient-to-r from-primary/10 to-primary/5 p-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Welcome to St. Andrew Dashboard
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Manage your parish content, appointments, and community
                </p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <!-- Total Users -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Users</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalUsers }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                            <Users class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/users" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        View all users →
                    </Link>
                </div>

                <!-- Total Appointments -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Appointments</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalAppointments }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                            <Calendar class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/appointments" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        Manage appointments →
                    </Link>
                </div>

                <!-- Total Events -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Events</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalEvents }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                            <Calendar class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/events" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        View all events →
                    </Link>
                </div>

                <!-- Total Homilies -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Homilies</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalHomilies }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-orange-100 p-3 dark:bg-orange-900/30">
                            <BookOpen class="h-6 w-6 text-orange-600 dark:text-orange-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/homilies" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        View all homilies →
                    </Link>
                </div>

                <!-- Total Merchandise -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Merchandise</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalMerch }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-pink-100 p-3 dark:bg-pink-900/30">
                            <ShoppingBag class="h-6 w-6 text-pink-600 dark:text-pink-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/merch" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        Manage store →
                    </Link>
                </div>

                <!-- Total Leadership -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Leadership</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ stats.totalLeadership }}
                            </h3>
                        </div>
                        <div class="rounded-full bg-indigo-100 p-3 dark:bg-indigo-900/30">
                            <UserCircle class="h-6 w-6 text-indigo-600 dark:text-indigo-400" />
                        </div>
                    </div>
                    <Link 
                        href="/dashboard/leadership" 
                        class="mt-4 inline-flex items-center text-sm text-primary hover:underline"
                    >
                        View leadership →
                    </Link>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Recent Appointments -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Recent Appointments
                        </h2>
                        <Clock class="h-5 w-5 text-gray-400" />
                    </div>
                    <div v-if="stats.recentAppointments.length > 0" class="space-y-4">
                        <div 
                            v-for="appointment in stats.recentAppointments" 
                            :key="appointment.id"
                            class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0 dark:border-gray-800"
                        >
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">
                                    {{ appointment.name }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ formatDate(appointment.appointment_date) }}
                                </p>
                            </div>
                            <TrendingUp class="h-4 w-4 text-green-500" />
                        </div>
                    </div>
                    <p v-else class="text-center text-gray-500 dark:text-gray-400">
                        No recent appointments
                    </p>
                </div>

                <!-- Upcoming Events -->
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Upcoming Events
                        </h2>
                        <Calendar class="h-5 w-5 text-gray-400" />
                    </div>
                    <div v-if="stats.upcomingEvents.length > 0" class="space-y-4">
                        <div 
                            v-for="event in stats.upcomingEvents" 
                            :key="event.id"
                            class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0 dark:border-gray-800"
                        >
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">
                                    {{ event.title }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ formatDate(event.event_date) }}
                                </p>
                            </div>
                            <TrendingUp class="h-4 w-4 text-purple-500" />
                        </div>
                    </div>
                    <p v-else class="text-center text-gray-500 dark:text-gray-400">
                        No upcoming events
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
