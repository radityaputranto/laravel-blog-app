<script setup>
import { Icon } from '@iconify/vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        default: null
    },
    icon: {
        type: String,
        required: true
    },
    tooltip: {
        type: String,
        default: ''
    },
    variant: {
        type: String,
        default: 'indigo' // indigo, red, green, amber
    },
    type: {
        type: String,
        default: 'link' // link, button
    }
});

const variants = {
    indigo: 'text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-200',
    red: 'text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-200',
    green: 'text-green-500 hover:text-green-700 dark:text-green-400 dark:hover:text-green-200',
    amber: 'text-amber-500 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-200',
};
</script>

<template>
    <div v-tooltip="tooltip" class="inline-block">
        <Link 
            v-if="type === 'link'" 
            :href="href" 
            class="transition-colors duration-200"
            :class="variants[variant]"
        >
            <Icon :icon="icon" class="w-5 h-5" />
        </Link>
        <button 
            v-else 
            type="button"
            class="transition-colors duration-200 focus:outline-none"
            :class="variants[variant]"
            @click="$emit('click')"
        >
            <Icon :icon="icon" class="w-5 h-5" />
        </button>
    </div>
</template>
