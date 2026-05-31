<script setup>
import AppLayout from '../layouts/AppLayout.vue';
import Pagination from '../components/other/Pagination.vue';
import OlympiadCard from '../components/cards/olympiad/OlympiadCard.vue';
import HomePageOlympiadFilterForm from '../components/forms/filters/olympiad/HomePageOlympiadFilterForm.vue';
import { ref, watch } from 'vue';
import { router, Head } from '@inertiajs/vue3';

const props = defineProps({
    olympiads: {
        type: Object,
        default: () => ({ data: [], links: [] })
    },
    directions: {
        type: Array,
        default: () => []
    },
    statuses: {
        type: Object,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({ search: '', direction: '', status: '' })
    }
});

const localFilters = ref({
    search: props.filters.search || '',
    direction: props.filters.direction || '',
    status: props.filters.status || ''
});

watch(localFilters, (newFilters) => {
    router.get(route('olympiads.index'), newFilters, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
}, { deep: true });

const handleUpdateFilters = (newFilters) => {
    localFilters.value = newFilters;
};
</script>

<template>
    <AppLayout title="Главная">
        <div class="space-y-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Все олимпиады</h1>
                <p class="text-gray-500 mt-1">Выбери соревнование и участвуй</p>
            </div>

            <HomePageOlympiadFilterForm :filters="localFilters" :directions="directions" :statuses="statuses"
                @update:filters="handleUpdateFilters" />

            <div v-if="olympiads.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <OlympiadCard v-for="olympiad in olympiads.data" :key="olympiad.id" :olympiad="olympiad" />
            </div>

            <div v-else class="text-center py-16 bg-white rounded-2xl shadow-sm">
                <i class="fas fa-trophy text-7xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg font-medium">Пока нет доступных олимпиад</p>
                <p class="text-gray-400 text-sm mt-1">Загляните позже</p>
            </div>

            <Pagination :links="olympiads.links" />
        </div>
    </AppLayout>
</template>
