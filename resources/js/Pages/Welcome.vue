<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();
</script>

<template>
    <Head title="Event RSVP - Manage Your Events" />

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <nav class="bg-white/80 backdrop-blur-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="text-2xl font-bold text-indigo-600">EventRSVP</span>
                    </div>
                    <div v-if="canLogin" class="flex items-center space-x-4">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium"
                        >
                            Dashboard
                        </Link>
                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium"
                            >
                                Log in
                            </Link>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-lg text-sm font-medium transition"
                            >
                                Get Started
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <div class="text-center">
                    <h1 class="text-5xl font-extrabold text-gray-900 sm:text-6xl">
                        Simple Event
                        <span class="text-indigo-600">RSVP</span>
                        Management
                    </h1>
                    <p class="mt-6 text-xl text-gray-600 max-w-3xl mx-auto">
                        Create beautiful event pages, share them with your guests, and track RSVPs effortlessly.
                        Perfect for parties, meetings, weddings, and more.
                    </p>
                    <div class="mt-10 flex justify-center gap-4">
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="bg-indigo-600 text-white hover:bg-indigo-700 px-8 py-3 rounded-lg text-lg font-semibold transition shadow-lg shadow-indigo-200"
                        >
                            Create Your First Event
                        </Link>
                        <Link
                            :href="route('login')"
                            class="bg-white text-gray-700 hover:bg-gray-50 px-8 py-3 rounded-lg text-lg font-semibold transition border border-gray-200"
                        >
                            Sign In
                        </Link>
                    </div>
                </div>

                <div class="mt-24 grid md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Create Events</h3>
                        <p class="text-gray-600">
                            Set up your event with a title, description, date, image, and optional capacity limits.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Share Links</h3>
                        <p class="text-gray-600">
                            Get a shareable link for your event. Guests can RSVP without creating an account.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Track RSVPs</h3>
                        <p class="text-gray-600">
                            See who's going, maybe, interested, or not going. Automatic waitlist management included.
                        </p>
                    </div>
                </div>

                <div class="mt-24 bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">RSVP Options</h2>
                    <div class="grid sm:grid-cols-4 gap-4">
                        <div class="text-center p-4 rounded-xl bg-green-50 border border-green-200">
                            <span class="text-2xl">&#10003;</span>
                            <p class="mt-2 font-medium text-green-800">Going</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-yellow-50 border border-yellow-200">
                            <span class="text-2xl">&#63;</span>
                            <p class="mt-2 font-medium text-yellow-800">Maybe</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-blue-50 border border-blue-200">
                            <span class="text-2xl">&#9829;</span>
                            <p class="mt-2 font-medium text-blue-800">Interested in Future</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-gray-50 border border-gray-200">
                            <span class="text-2xl">&#10005;</span>
                            <p class="mt-2 font-medium text-gray-800">Not Going</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-100 py-8">
            <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
                Built with Laravel & Vue.js
            </div>
        </footer>
    </div>
</template>
