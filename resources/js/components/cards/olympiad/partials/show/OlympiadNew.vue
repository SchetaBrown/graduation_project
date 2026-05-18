<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    news: {
        type: Array,
        default: () => []
    },
    olympiad_slug: {
        type: String,
    }
});

const formatDateTime = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-newspaper text-indigo-600 text-xl"></i>
            <h2 class="text-xl font-semibold text-gray-900">Новости олимпиады</h2>
        </div>
        <div v-if="news.length" class="space-y-4">
            <Link :href="route('olympiads.news.show', {
                olympiad: olympiad_slug,
                new: item.slug,
            })" v-for="item in news" :key="item.id"
                class="block border-l-2 border-indigo-300 pl-4 py-1 hover:border-indigo-600 hover:bg-gray-50 rounded-r-lg transition group">
                <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-indigo-600 transition">
                    {{ item.title }}
                </h3>
                <p class="text-gray-600 text-sm mb-1">{{ item.description }}</p>
                <span class="text-xs text-gray-400">
                    <i class="far fa-clock mr-1"></i>
                    {{ formatDateTime(item.publish_date) }}
                </span>
            </Link>
        </div>
        <div v-else class="text-center py-8">
            <i class="fas fa-newspaper text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-500">Новостей пока нет</p>
        </div>
    </div>
</template>
