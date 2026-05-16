<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    posts: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Welcome" />
    
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50 min-h-screen">
        <div class="relative flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header class="flex justify-between items-center py-10">
                    <div class="flex items-center space-x-4">
                         <div class="w-10 h-10 bg-[#FF2D20] rounded-lg flex items-center justify-center text-white font-bold">B</div>
                         <h1 class="text-2xl font-bold text-black dark:text-white">MyBlog</h1>
                    </div>
                    
                    <nav v-if="canLogin" class="flex items-center space-x-4">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white dark:hover:text-white/80"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white dark:hover:text-white/80"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-md px-3 py-2 text-black transition hover:text-black/70 dark:text-white dark:hover:text-white/80"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </header>

                <main class="mt-6">
                    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="post in posts" :key="post.id" class="flex flex-col bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="aspect-video w-full overflow-hidden bg-gray-100 relative">
                                <img v-if="post.thumbnail" :src="post.thumbnail.startsWith('http') ? post.thumbnail : '/storage/' + post.thumbnail" :alt="post.title" class="w-full h-full object-cover">
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                                <div v-if="post.category" class="absolute top-4 left-4 bg-[#FF2D20] text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">
                                    {{ post.category.name }}
                                </div>
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-3">
                                    <span class="font-bold text-[#FF2D20]">{{ post.user.name }}</span>
                                    <span>•</span>
                                    <span>{{ new Date(post.created_at).toLocaleDateString() }}</span>
                                </div>
                                <h2 class="text-xl font-bold text-black dark:text-white mb-2 line-clamp-2">
                                    <Link :href="route('posts.show', post.id)" class="hover:text-[#FF2D20] transition-colors">
                                        {{ post.title }}
                                    </Link>
                                </h2>
                                <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-3 mb-4">
                                    {{ post.content }}
                                </p>
                                <div class="mt-auto">
                                    <Link :href="route('posts.show', post.id)" class="text-[#FF2D20] font-bold text-sm hover:underline">Read More →</Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="posts.length === 0" class="text-center py-20">
                        <p class="text-gray-500">No posts found yet.</p>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70 border-t border-gray-100 dark:border-zinc-800 mt-10">
                    &copy; 2026 MyBlog. All rights reserved.
                </footer>
            </div>
        </div>
    </div>
</template>
