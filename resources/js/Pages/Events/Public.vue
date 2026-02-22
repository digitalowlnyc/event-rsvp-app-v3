<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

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
    organizer: {
        id: number;
        name: string;
    };
}

interface RsvpCounts {
    going: number;
    maybe: number;
    interested: number;
    not_going: number;
    waitlisted: number;
}

interface ExistingRsvp {
    id: number;
    first_name: string;
    last_initial: string;
    email: string | null;
    status: string;
    is_waitlisted: boolean;
}

const props = defineProps<{
    event: Event;
    rsvpCounts: RsvpCounts;
    isAtCapacity: boolean;
    spotsRemaining: number | null;
}>();

const page = usePage();
const existingRsvp = ref<ExistingRsvp | null>(null);
const showLoginForm = ref(false);
const isEditing = ref(false);

const form = useForm({
    first_name: '',
    last_initial: '',
    email: '',
    status: 'going' as 'going' | 'maybe' | 'interested' | 'not_going',
});

const loginForm = useForm({
    email: '',
});

const flashSuccess = computed(() => page.props.flash?.success as string | undefined);
const flashError = computed(() => page.props.flash?.error as string | undefined);
const flashStatus = computed(() => page.props.flash?.status as string | undefined);
const flashRsvp = computed(() => page.props.flash?.rsvp as ExistingRsvp | undefined);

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

const checkExistingRsvp = async () => {
    try {
        const response = await axios.get(route('rsvp.check', props.event.slug));
        if (response.data.rsvp) {
            existingRsvp.value = response.data.rsvp;
            form.first_name = response.data.rsvp.first_name;
            form.last_initial = response.data.rsvp.last_initial;
            form.status = response.data.rsvp.status;
        }
    } catch {
        // No existing RSVP
    }
};

onMounted(() => {
    checkExistingRsvp();

    // Check if we got an RSVP from the flash data (e.g., after login link verification)
    if (flashRsvp.value) {
        existingRsvp.value = flashRsvp.value;
        form.first_name = flashRsvp.value.first_name;
        form.last_initial = flashRsvp.value.last_initial;
        form.status = flashRsvp.value.status as 'going' | 'maybe' | 'interested' | 'not_going';
    }
});

const submitRsvp = () => {
    if (existingRsvp.value) {
        form.put(route('rsvp.update', props.event.slug), {
            preserveScroll: true,
            onSuccess: () => {
                isEditing.value = false;
                checkExistingRsvp();
            },
        });
    } else {
        form.post(route('rsvp.store', props.event.slug), {
            preserveScroll: true,
            onSuccess: () => {
                checkExistingRsvp();
            },
        });
    }
};

const requestLoginLink = () => {
    loginForm.post(route('rsvp.login.request', props.event.slug), {
        preserveScroll: true,
        onSuccess: () => {
            showLoginForm.value = false;
        },
    });
};

const startEditing = () => {
    isEditing.value = true;
};

const cancelEditing = () => {
    isEditing.value = false;
    if (existingRsvp.value) {
        form.first_name = existingRsvp.value.first_name;
        form.last_initial = existingRsvp.value.last_initial;
        form.status = existingRsvp.value.status as 'going' | 'maybe' | 'interested' | 'not_going';
    }
};

const statusOptions = [
    { value: 'going', label: 'Going', icon: '&#10003;', color: 'bg-green-100 border-green-500 text-green-800' },
    { value: 'maybe', label: 'Maybe', icon: '?', color: 'bg-yellow-100 border-yellow-500 text-yellow-800' },
    { value: 'interested', label: 'Interested in Future', icon: '&#9829;', color: 'bg-blue-100 border-blue-500 text-blue-800' },
    { value: 'not_going', label: 'Not Going', icon: '&#10005;', color: 'bg-gray-100 border-gray-500 text-gray-800' },
];
</script>

<template>
    <Head :title="event.title" />

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="max-w-4xl mx-auto px-4 py-12">
            <!-- Flash Messages -->
            <div v-if="flashSuccess" class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ flashSuccess }}
            </div>
            <div v-if="flashError" class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                {{ flashError }}
            </div>
            <div v-if="flashStatus" class="mb-6 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg">
                {{ flashStatus }}
            </div>

            <!-- Event Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Event Image -->
                <div v-if="event.image_path" class="aspect-video">
                    <img
                        :src="`/storage/${event.image_path}`"
                        :alt="event.title"
                        class="w-full h-full object-cover"
                    />
                </div>

                <div class="p-8">
                    <!-- Event Header -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ event.title }}</h1>
                    <p class="text-gray-500 mb-6">Hosted by {{ event.organizer.name }}</p>

                    <!-- Event Details -->
                    <div class="grid md:grid-cols-2 gap-6 mb-8">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 text-gray-600">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>{{ formatDate(event.starts_at) }}</span>
                            </div>
                            <div v-if="event.ends_at" class="flex items-center gap-3 text-gray-600">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Until {{ formatDate(event.ends_at) }}</span>
                            </div>
                            <div v-if="event.location" class="flex items-center gap-3 text-gray-600">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ event.location }}</span>
                            </div>
                        </div>

                        <!-- RSVP Stats -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h3 class="font-semibold text-gray-900 mb-3">Responses</h3>
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Going</span>
                                    <span class="font-medium text-green-600">{{ rsvpCounts.going }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Maybe</span>
                                    <span class="font-medium text-yellow-600">{{ rsvpCounts.maybe }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Interested</span>
                                    <span class="font-medium text-blue-600">{{ rsvpCounts.interested }}</span>
                                </div>
                                <div v-if="event.capacity" class="flex items-center justify-between">
                                    <span class="text-gray-600">Spots left</span>
                                    <span class="font-medium" :class="spotsRemaining === 0 ? 'text-red-600' : 'text-gray-900'">
                                        {{ spotsRemaining === null ? 'Unlimited' : spotsRemaining }}
                                    </span>
                                </div>
                            </div>
                            <div v-if="isAtCapacity" class="mt-3 text-sm text-orange-600 font-medium">
                                Event is full - you'll be added to the waitlist
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div v-if="event.description" class="prose prose-sm max-w-none text-gray-600 mb-8 pb-8 border-b">
                        {{ event.description }}
                    </div>

                    <!-- RSVP Section -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">
                            {{ existingRsvp && !isEditing ? 'Your RSVP' : 'RSVP to this event' }}
                        </h2>

                        <!-- Existing RSVP Display -->
                        <div v-if="existingRsvp && !isEditing" class="bg-indigo-50 rounded-xl p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="text-lg font-medium text-gray-900">
                                        {{ existingRsvp.first_name }} {{ existingRsvp.last_initial }}.
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        Status:
                                        <span class="font-medium" :class="{
                                            'text-green-600': existingRsvp.status === 'going' && !existingRsvp.is_waitlisted,
                                            'text-yellow-600': existingRsvp.status === 'maybe',
                                            'text-blue-600': existingRsvp.status === 'interested',
                                            'text-gray-600': existingRsvp.status === 'not_going',
                                            'text-orange-600': existingRsvp.is_waitlisted,
                                        }">
                                            {{ existingRsvp.is_waitlisted ? 'Waitlisted' :
                                               existingRsvp.status === 'going' ? 'Going' :
                                               existingRsvp.status === 'maybe' ? 'Maybe' :
                                               existingRsvp.status === 'interested' ? 'Interested in Future' : 'Not Going' }}
                                        </span>
                                    </p>
                                </div>
                                <button
                                    @click="startEditing"
                                    class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-medium transition"
                                >
                                    Update RSVP
                                </button>
                            </div>
                        </div>

                        <!-- RSVP Form -->
                        <form v-else @submit.prevent="submitRsvp" class="space-y-6">
                            <!-- Status Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Your Response</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <label
                                        v-for="option in statusOptions"
                                        :key="option.value"
                                        :class="[
                                            'flex flex-col items-center p-4 rounded-xl border-2 cursor-pointer transition',
                                            form.status === option.value
                                                ? option.color + ' border-2'
                                                : 'bg-white border-gray-200 hover:border-gray-300'
                                        ]"
                                    >
                                        <input
                                            type="radio"
                                            :value="option.value"
                                            v-model="form.status"
                                            class="sr-only"
                                        />
                                        <span class="text-2xl mb-1" v-html="option.icon"></span>
                                        <span class="text-sm font-medium text-center">{{ option.label }}</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Name Fields -->
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        First Name *
                                    </label>
                                    <input
                                        id="first_name"
                                        type="text"
                                        v-model="form.first_name"
                                        required
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="John"
                                    />
                                    <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.first_name }}
                                    </p>
                                </div>
                                <div>
                                    <label for="last_initial" class="block text-sm font-medium text-gray-700 mb-1">
                                        Last Initial *
                                    </label>
                                    <input
                                        id="last_initial"
                                        type="text"
                                        v-model="form.last_initial"
                                        required
                                        maxlength="1"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 uppercase"
                                        placeholder="D"
                                    />
                                    <p v-if="form.errors.last_initial" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.last_initial }}
                                    </p>
                                </div>
                            </div>

                            <!-- Email (optional for new RSVPs) -->
                            <div v-if="!existingRsvp">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email (optional)
                                </label>
                                <input
                                    id="email"
                                    type="email"
                                    v-model="form.email"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="john@example.com"
                                />
                                <p class="mt-1 text-sm text-gray-500">
                                    Provide your email to receive updates and to update your RSVP from any device.
                                </p>
                                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.email }}
                                </p>
                            </div>

                            <div class="flex items-center gap-4">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="bg-indigo-600 text-white hover:bg-indigo-700 px-6 py-3 rounded-lg font-medium transition disabled:opacity-50"
                                >
                                    {{ form.processing ? 'Submitting...' : (existingRsvp ? 'Update RSVP' : 'Submit RSVP') }}
                                </button>
                                <button
                                    v-if="isEditing"
                                    type="button"
                                    @click="cancelEditing"
                                    class="text-gray-600 hover:text-gray-900 px-4 py-2"
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>

                        <!-- Already RSVP'd? Login Link -->
                        <div v-if="!existingRsvp" class="mt-8 pt-6 border-t">
                            <p class="text-sm text-gray-600 mb-3">
                                Already RSVP'd and want to update your response?
                            </p>
                            <button
                                v-if="!showLoginForm"
                                @click="showLoginForm = true"
                                class="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                            >
                                Get a link sent to your email
                            </button>
                            <form v-else @submit.prevent="requestLoginLink" class="flex gap-3">
                                <input
                                    type="email"
                                    v-model="loginForm.email"
                                    required
                                    placeholder="Enter your email"
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <button
                                    type="submit"
                                    :disabled="loginForm.processing"
                                    class="bg-gray-800 text-white hover:bg-gray-900 px-4 py-2 rounded-lg text-sm font-medium transition disabled:opacity-50"
                                >
                                    Send Link
                                </button>
                                <button
                                    type="button"
                                    @click="showLoginForm = false"
                                    class="text-gray-500 hover:text-gray-700 px-2"
                                >
                                    Cancel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="mt-8 text-center text-sm text-gray-500">
                Powered by EventRSVP
            </footer>
        </div>
    </div>
</template>
