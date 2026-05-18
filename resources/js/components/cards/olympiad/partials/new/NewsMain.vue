<script setup>
const props = defineProps({
    news: {
        type: Object,
        required: true
    }
});

const formatDateTime = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};
</script>

<template>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-1 bg-indigo-600"></div>

        <div class="p-8 md:p-10">
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-4">
                <i class="far fa-calendar-alt"></i>
                <span>{{ formatDateTime(news.publish_date) }}</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-6">
                {{ news.title }}
            </h1>

            <div class="bg-gray-50 rounded-xl p-6 md:p-8">
                <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                    {{ news.description }}
                </p>
            </div>
        </div>
    </div>
</template>
