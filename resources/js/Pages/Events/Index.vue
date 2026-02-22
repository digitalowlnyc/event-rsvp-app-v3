<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

interface Event {
    id: number;
    title: string;
    slug: string;
    starts_at: string;
    is_published: boolean;
    capacity: number | null;
    going_count: number;
    waitlist_count: number;
}

defineProps<{
    events: Event[];
}>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};

const deleteEvent = (event: Event) => {
    if (confirm(`Are you sure you want to delete "${event.title}"?`)) {
        router.delete(route('events.destroy', event.id));
    }
};
</script>

<template>
    <Head title="My Events" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    My Events
                </h2>
                <Link
                    :href="route('events.create')"
                    class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-medium transition"
                >
                    Create Event
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="events.length === 0" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No events yet</h3>
                    <p class="text-gray-500 mb-6">Get started by creating your first event.</p>
                    <Link
                        :href="route('events.create')"
                        class="bg-indigo-600 text-white hover:bg-indigo-700 px-6 py-3 rounded-lg font-medium transition inline-block"
                    >
                        Create Your First Event
                    </Link>
                </div>

                <div v-else class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <ul class="divide-y divide-gray-200">
                        <li v-for="event in events" :key="event.id" class="p-6 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-3">
                                        <Link :href="route('events.show', event.id)" class="text-lg font-semibold text-gray-900 hover:text-indigo-600 truncate">
                                            {{ event.title }}
                                        </Link>
                                        <span
                                            :class="event.is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                                            class="px-2 py-1 text-xs font-medium rounded-full"
                                        >
                                            {{ event.is_published ? 'Published' : 'Draft' }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ formatDate(event.starts_at) }}
                                    </p>
                                    <div class="mt-2 flex items-center gap-4 text-sm">
                                        <span class="text-green-600 font-medium">
                                            {{ event.going_count }} going
                                        </span>
                                        <span v-if="event.capacity" class="text-gray-500">
                                            / {{ event.capacity }} capacity
                                        </span>
                                        <span v-if="event.waitlist_count > 0" class="text-orange-600">
                                            {{ event.waitlist_count }} waitlisted
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 ml-4">
                                    <Link
                                        :href="route('events.edit', event.id)"
                                        class="text-gray-400 hover:text-indigo-600 p-2"
                                        title="Edit"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </Link>
                                    <button
                                        @click="deleteEvent(event)"
                                        class="text-gray-400 hover:text-red-600 p-2"
                                        title="Delete"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
