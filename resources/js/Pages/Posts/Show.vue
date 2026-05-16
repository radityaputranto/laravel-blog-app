<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    post: Object,
});
</script>

<template>
    <Head :title="post.title" />

    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50 min-h-screen">
        <div class="relative flex flex-col items-center selection:bg-[#FF2D20] selection:text-white">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-4xl">
                <header class="flex justify-between items-center py-10">
                    <Link :href="route('home')" class="flex items-center space-x-2 text-[#FF2D20] font-bold">
                        <span>← Back to Home</span>
                    </Link>
                </header>

                <main class="mt-6 bg-white dark:bg-zinc-900 rounded-3xl overflow-hidden shadow-sm p-8 md:p-12">
                    <div class="mb-8">
                        <div class="flex items-center space-x-3 mb-4">
                            <div v-if="post.category" class="bg-[#FF2D20]/10 text-[#FF2D20] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                {{ post.category.name }}
                            </div>
                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                <span class="font-bold text-gray-900 dark:text-gray-100">{{ post.user.name }}</span>
                                <span>•</span>
                                <span>{{ new Date(post.created_at).toLocaleDateString() }}</span>
                            </div>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-black text-black dark:text-white leading-tight">
                            {{ post.title }}
                        </h1>
                    </div>

                    <div v-if="post.thumbnail" class="aspect-video w-full rounded-2xl overflow-hidden mb-10 shadow-lg">
                        <img :src="post.thumbnail.startsWith('http') ? post.thumbnail : '/storage/' + post.thumbnail" :alt="post.title" class="w-full h-full object-cover">
                    </div>

                    <div class="prose dark:prose-invert max-w-none text-lg leading-relaxed text-gray-700 dark:text-gray-300 whitespace-pre-wrap mb-12">
                        {{ post.content }}
                    </div>

                    <!-- Additional Images Gallery -->
                    <div v-if="post.images && post.images.length > 0" class="border-t border-gray-100 dark:border-zinc-800 pt-10 mt-10">
                        <h3 class="text-2xl font-bold text-black dark:text-white mb-6">Gallery</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div v-for="image in post.images" :key="image.id" class="aspect-square rounded-xl overflow-hidden bg-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                                <img :src="'/storage/' + image.path" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70 border-t border-gray-100 dark:border-zinc-800 mt-10">
                    &copy; 2026 MyBlog. All rights reserved.
                </footer>
            </div>
        </div>
    </div>
</template>
