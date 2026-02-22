<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Rsvp {
    id: number;
    first_name: string;
    last_initial: string;
    email: string | null;
    status: 'going' | 'maybe' | 'interested' | 'not_going';
    is_waitlisted: boolean;
    created_at: string;
}

interface Event {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    image_path: string | null;
    starts_at: string;
    ends_at: string | null;
    location: string | null;
    capacity: number | null;
    is_published: boolean;
    rsvps: Rsvp[];
}

interface RsvpCounts {
    going: number;
    maybe: number;
    interested: number;
    not_going: number;
    waitlisted: number;
}

const props = defineProps<{
    event: Event;
    rsvpCounts: RsvpCounts;
    shareUrl: string;
}>();

const copied = ref(false);

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};

const copyShareUrl = async () => {
    await navigator.clipboard.writeText(props.shareUrl);
    copied.value = true;
    setTimeout(() => copied.value = false, 2000);
};

const getStatusColor = (status: string, isWaitlisted: boolean) => {
    if (isWaitlisted) return 'bg-orange-100 text-orange-800';
    switch (status) {
        case 'going': return 'bg-green-100 text-green-800';
        case 'maybe': return 'bg-yellow-100 text-yellow-800';
        case 'interested': return 'bg-blue-100 text-blue-800';
        case 'not_going': return 'bg-gray-100 text-gray-800';
        default: return 'bg-gray-100 text-gray-800';
    }
};

const getStatusLabel = (status: string, isWaitlisted: boolean) => {
    if (isWaitlisted) return 'Waitlisted';
    switch (status) {
        case 'going': return 'Going';
        case 'maybe': return 'Maybe';
        case 'interested': return 'Interested';
        case 'not_going': return 'Not Going';
        default: return status;
    }
};

const deleteEvent = () => {
    if (confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
        router.delete(route('events.destroy', props.event.id));
    }
};
</script>

<template>
    <Head :title="event.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('events.index')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        {{ event.title }}
                    </h2>
                    <span
                        :class="event.is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                        class="px-2 py-1 text-xs font-medium rounded-full"
                    >
                        {{ event.is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('events.edit', event.id)"
                        class="bg-white text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium border border-gray-300 transition"
                    >
                        Edit
                    </Link>
                    <button
                        @click="deleteEvent"
                        class="text-red-600 hover:text-red-800 px-4 py-2 rounded-lg text-sm font-medium transition"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Share URL Card -->
                <div v-if="event.is_published" class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-indigo-800">Share this event</p>
                            <p class="text-sm text-indigo-600 font-mono">{{ shareUrl }}</p>
                        </div>
                        <button
                            @click="copyShareUrl"
                            class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2"
                        >
                            <svg v-if="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ copied ? 'Copied!' : 'Copy Link' }}
                        </button>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-6">
                    <!-- Event Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div v-if="event.image_path" class="aspect-video">
                                <img
                                    :src="`/storage/${event.image_path}`"
                                    :alt="event.title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-gray-500 mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ formatDate(event.starts_at) }}</span>
                                </div>
                                <div v-if="event.ends_at" class="flex items-center gap-2 text-gray-500 mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Ends {{ formatDate(event.ends_at) }}</span>
                                </div>
                                <div v-if="event.location" class="flex items-center gap-2 text-gray-500 mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ event.location }}</span>
                                </div>
                                <div v-if="event.capacity" class="flex items-center gap-2 text-gray-500 mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ rsvpCounts.going }} / {{ event.capacity }} capacity</span>
                                </div>
                                <div v-if="event.description" class="prose prose-sm max-w-none text-gray-600 mt-6">
                                    {{ event.description }}
                                </div>
                            </div>
                        </div>

                        <!-- RSVPs List -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900">RSVPs ({{ event.rsvps.length }})</h3>
                            </div>
                            <div v-if="event.rsvps.length === 0" class="p-12 text-center text-gray-500">
                                No RSVPs yet. Share your event link to start collecting responses.
                            </div>
                            <ul v-else class="divide-y divide-gray-200">
                                <li v-for="rsvp in event.rsvps" :key="rsvp.id" class="p-4 flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ rsvp.first_name }} {{ rsvp.last_initial }}.
                                        </p>
                                        <p v-if="rsvp.email" class="text-sm text-gray-500">{{ rsvp.email }}</p>
                                    </div>
                                    <span
                                        :class="getStatusColor(rsvp.status, rsvp.is_waitlisted)"
                                        class="px-3 py-1 text-xs font-medium rounded-full"
                                    >
                                        {{ getStatusLabel(rsvp.status, rsvp.is_waitlisted) }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Stats Sidebar -->
                    <div class="space-y-6">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">RSVP Summary</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Going</span>
                                    <span class="font-semibold text-green-600">{{ rsvpCounts.going }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Maybe</span>
                                    <span class="font-semibold text-yellow-600">{{ rsvpCounts.maybe }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Interested</span>
                                    <span class="font-semibold text-blue-600">{{ rsvpCounts.interested }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Not Going</span>
                                    <span class="font-semibold text-gray-600">{{ rsvpCounts.not_going }}</span>
                                </div>
                                <div v-if="rsvpCounts.waitlisted > 0" class="flex items-center justify-between pt-3 border-t">
                                    <span class="text-gray-600">Waitlisted</span>
                                    <span class="font-semibold text-orange-600">{{ rsvpCounts.waitlisted }}</span>
                                </div>
                            </div>
                        </div>

                        <a
                            v-if="event.is_published"
                            :href="shareUrl"
                            target="_blank"
                            class="block bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 transition"
                        >
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                <span class="text-gray-700 font-medium">Preview Public Page</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
