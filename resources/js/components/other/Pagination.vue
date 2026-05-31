<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true
    }
});

const prevLink = computed(() => props.links[0]);
const nextLink = computed(() => props.links[props.links.length - 1]);
const pageLinks = computed(() => props.links.slice(1, -1));
</script>

<template>
    <div v-if="links.length > 0" class="flex justify-center items-center gap-2 mt-8 flex-wrap">
        <!-- Стрелка назад -->
        <Link :href="prevLink?.url || '#'" :class="[
            'w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200',
            prevLink?.url
                ? 'bg-white border border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600'
                : 'bg-gray-100 text-gray-400 cursor-not-allowed pointer-events-none'
        ]">
            <i class="fas fa-chevron-left"></i>
        </Link>

        <!-- Кнопки страниц -->
        <Link v-for="(link, index) in pageLinks" :key="index" :href="link.url || '#'" :class="[
            'min-w-[40px] h-10 px-3 flex items-center justify-center rounded-xl text-sm font-medium transition-all duration-200',
            link.active
                ? 'bg-indigo-600 text-white shadow-md'
                : 'bg-white border border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600'
        ]" v-html="link.label" />

        <!-- Стрелка вперед -->
        <Link :href="nextLink?.url || '#'" :class="[
            'w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200',
            nextLink?.url
                ? 'bg-white border border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600'
                : 'bg-gray-100 text-gray-400 cursor-not-allowed pointer-events-none'
        ]">
            <i class="fas fa-chevron-right"></i>
        </Link>
    </div>
</template>
