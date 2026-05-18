<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    news: {
        type: Array,
        default: () => []
    },
    currentNewsId: {
        type: Number,
        required: true
    },
    olympiadSlug: {
        type: String,
        required: true
    }
});

const formatDateShort = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const otherNews = props.news.filter(n => n.id !== props.currentNewsId);
</script>

<template>
    <div v-if="otherNews.length > 0">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <i class="fas fa-newspaper text-indigo-600 text-2xl"></i>
            Другие новости
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Link v-for="item in otherNews" :key="item.id"
                :href="route('olympiads.news.show', { olympiad: olympiadSlug, new: item.slug })"
                class="group block p-5 rounded-xl border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all bg-white">
                <div class="text-xs text-gray-400 mb-2">
                    {{ formatDateShort(item.publish_date) }}
                </div>
                <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600 transition mb-2 line-clamp-2">
                    {{ item.title }}
                </h3>
                <p class="text-gray-500 text-sm line-clamp-2">
                    {{ item.description }}
                </p>
                <div class="mt-3 text-indigo-600 text-sm font-medium opacity-0 group-hover:opacity-100 transition">
                    Читать →
                </div>
            </Link>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
