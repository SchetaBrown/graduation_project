<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    links: {
        type: Array,
        required: true
    }
});

const getPageLink = (link) => {
    if (!link.url) return '#';
    return link.url;
};

const isActive = (link) => {
    return link.active;
};

const getCurrentPage = () => {
    const activeLink = props.links.find(link => link.active);
    if (!activeLink) return 1;

    const match = activeLink.label.match(/\d+/);
    return match ? parseInt(match[0]) : 1;
};

const getLastPage = () => {
    const lastLink = props.links[props.links.length - 2];
    if (!lastLink) return 1;

    const match = lastLink.label.match(/\d+/);
    return match ? parseInt(match[0]) : 1;
};
</script>

<template>
    <div v-if="links.length > 3" class="flex justify-center mt-8">
        <div class="hidden md:flex items-center gap-2">
            <Link v-for="(link, index) in links" :key="index" :href="getPageLink(link)" :class="[
                'px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200',
                isActive(link)
                    ? 'bg-indigo-600 text-white shadow-md'
                    : 'bg-white text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 border border-gray-200',
                !link.url && !isActive(link) ? 'cursor-not-allowed opacity-50' : ''
            ]" v-html="link.label" />
        </div>

        <div class="flex md:hidden items-center gap-2">
            <!-- Назад -->
            <Link :href="links[0]?.url || '#'" :class="[
                'px-3 py-2 rounded-xl text-sm font-medium transition',
                links[0]?.url
                    ? 'bg-white text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 border border-gray-200'
                    : 'bg-gray-100 text-gray-400 cursor-not-allowed'
            ]">
                Назад
            </Link>

            <div class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium shadow-md">
                {{ getCurrentPage() }} / {{ getLastPage() }}
            </div>

            <!-- Вперед -->
            <Link :href="links[links.length - 1]?.url || '#'" :class="[
                'px-3 py-2 rounded-xl text-sm font-medium transition',
                links[links.length - 1]?.url
                    ? 'bg-white text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 border border-gray-200'
                    : 'bg-gray-100 text-gray-400 cursor-not-allowed'
            ]">
                Вперед
            </Link>
        </div>
    </div>
</template>
