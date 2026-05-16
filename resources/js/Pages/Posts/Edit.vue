<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Input from '@/Components/Base/Form/Input.vue';
import Textarea from '@/Components/Base/Form/Textarea.vue';
import Select from '@/Components/Base/Form/Select.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useValidation, messageHelpers } from '@/Composables/useValidation';

const props = defineProps({
    post: Object,
    categories: Array,
});

const form = useForm({
    _method: 'PATCH',
    category_id: props.post.category_id || '',
    title: props.post.title,
    content: props.post.content,
    thumbnail: null,
    additional_images: [],
});

const { validate, getErrorMessage, isInvalid } = useValidation({
    category_id: { required: messageHelpers.required },
    title: { 
        required: messageHelpers.required,
        minLength: messageHelpers.minLength(5)
    },
    content: { 
        required: messageHelpers.required,
        minLength: messageHelpers.minLength(20)
    },
}, form);


const submit = async () => {
    const isValid = await validate();
    if (!isValid) return;

    form.post(route('posts.update', props.post.id));
};

</script>

<template>
    <Head title="Edit Post" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Post</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit" class="space-y-6">
                            <Select
                                v-model="form.category_id"
                                label="Category"
                                :error="getErrorMessage('category_id') || form.errors.category_id"
                                :is-invalid="isInvalid('category_id')"
                            >
                                <option value="" disabled>Select a category</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </Select>

                            <Input
                                v-model="form.title"
                                label="Title"
                                placeholder="Enter post title"
                                :error="getErrorMessage('title') || form.errors.title"
                                :is-invalid="isInvalid('title')"
                            />

                            <Textarea
                                v-model="form.content"
                                label="Content"
                                placeholder="Write your content here..."
                                :error="getErrorMessage('content') || form.errors.content"
                                :is-invalid="isInvalid('content')"
                                rows="10"
                            />

                            <div>
                                <Input
                                    type="file"
                                    label="New Thumbnail (optional)"
                                    @input="form.thumbnail = $event.target.files[0]"
                                    :error="form.errors.thumbnail"
                                />
                                <div v-if="post.thumbnail" class="mt-2">
                                    <p class="text-sm text-gray-500 mb-1">Current Thumbnail:</p>
                                    <img :src="post.thumbnail.startsWith('http') ? post.thumbnail : '/storage/' + post.thumbnail" class="h-20 w-auto rounded border dark:border-gray-700">
                                </div>
                            </div>

                            <div>
                                <Input
                                    type="file"
                                    label="Add More Images"
                                    multiple
                                    @input="form.additional_images = $event.target.files"
                                    :error="form.errors.additional_images"
                                />
                                <div v-if="post.images && post.images.length > 0" class="mt-4">
                                    <p class="text-sm text-gray-500 mb-2">Existing Images:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <img v-for="image in post.images" :key="image.id" :src="'/storage/' + image.path" class="h-16 w-16 object-cover rounded shadow-sm border dark:border-gray-700">
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <PrimaryButton :disabled="form.processing">Update Post</PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
