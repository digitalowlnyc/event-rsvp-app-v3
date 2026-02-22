<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

interface EventData {
    id: number;
    title: string;
    description: string | null;
    image_path: string | null;
    starts_at: string;
    ends_at: string | null;
    location: string | null;
    capacity: number | null;
    is_published: boolean;
}

const props = defineProps<{
    event: EventData;
}>();

const formatDateForInput = (date: string | null) => {
    if (!date) return '';
    return new Date(date).toISOString().slice(0, 16);
};

const form = useForm({
    title: props.event.title,
    description: props.event.description || '',
    image: null as File | null,
    remove_image: false,
    starts_at: formatDateForInput(props.event.starts_at),
    ends_at: formatDateForInput(props.event.ends_at),
    location: props.event.location || '',
    capacity: props.event.capacity?.toString() || '',
    is_published: props.event.is_published,
    _method: 'PUT',
});

const handleImageChange = (e: globalThis.Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.image = target.files[0];
        form.remove_image = false;
    }
};

const removeImage = () => {
    form.image = null;
    form.remove_image = true;
};

const submit = () => {
    form.post(route('events.update', props.event.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="`Edit: ${event.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('events.show', event.id)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Edit Event
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel for="title" value="Event Title *" />
                            <TextInput
                                id="title"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.title"
                                required
                                autofocus
                            />
                            <InputError class="mt-2" :message="form.errors.title" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Description" />
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.description" />
                        </div>

                        <div>
                            <InputLabel for="image" value="Event Image" />
                            <div v-if="event.image_path && !form.remove_image" class="mt-2 mb-4">
                                <div class="relative inline-block">
                                    <img
                                        :src="`/storage/${event.image_path}`"
                                        alt="Event image"
                                        class="w-40 h-40 object-cover rounded-lg"
                                    />
                                    <button
                                        type="button"
                                        @click="removeImage"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <input
                                id="image"
                                type="file"
                                @change="handleImageChange"
                                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                            />
                            <InputError class="mt-2" :message="form.errors.image" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel for="starts_at" value="Start Date & Time *" />
                                <TextInput
                                    id="starts_at"
                                    type="datetime-local"
                                    class="mt-1 block w-full"
                                    v-model="form.starts_at"
                                    required
                                />
                                <InputError class="mt-2" :message="form.errors.starts_at" />
                            </div>

                            <div>
                                <InputLabel for="ends_at" value="End Date & Time" />
                                <TextInput
                                    id="ends_at"
                                    type="datetime-local"
                                    class="mt-1 block w-full"
                                    v-model="form.ends_at"
                                />
                                <InputError class="mt-2" :message="form.errors.ends_at" />
                            </div>
                        </div>

                        <div>
                            <InputLabel for="location" value="Location" />
                            <TextInput
                                id="location"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.location"
                            />
                            <InputError class="mt-2" :message="form.errors.location" />
                        </div>

                        <div>
                            <InputLabel for="capacity" value="Capacity (optional)" />
                            <TextInput
                                id="capacity"
                                type="number"
                                class="mt-1 block w-full"
                                v-model="form.capacity"
                                min="1"
                                placeholder="Leave empty for unlimited"
                            />
                            <InputError class="mt-2" :message="form.errors.capacity" />
                        </div>

                        <div class="flex items-center gap-3">
                            <input
                                id="is_published"
                                type="checkbox"
                                v-model="form.is_published"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            />
                            <InputLabel for="is_published" value="Published" class="!mb-0" />
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-4 border-t">
                            <Link
                                :href="route('events.show', event.id)"
                                class="text-gray-600 hover:text-gray-900"
                            >
                                Cancel
                            </Link>
                            <PrimaryButton
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing"
                            >
                                Save Changes
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
