<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '../layouts/AppLayout.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    }
});

// Определяем активную вкладку по текущему URL
const currentUrl = usePage().url;
const activeTab = ref(
    currentUrl.includes('/news') ? 'news' :
        currentUrl.includes('/results') ? 'results' : 'groups'
);
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ olympiad.name }}</h1>
                <p class="text-gray-500">Управление олимпиадой</p>
            </div>

            <div class="flex gap-1 bg-gray-100 rounded-xl p-1 w-fit mb-8">
                <Link :href="route('olympiad.olympiad-manager.applications.show', { olympiad: olympiad.slug })" :class="[
                    'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                    activeTab === 'groups'
                        ? 'bg-white text-indigo-600 shadow-sm'
                        : 'text-gray-500 hover:text-gray-700'
                ]">
                    <i class="fas fa-users mr-2"></i>
                    Группы и заявки
                </Link>
                <Link :href="route('olympiad.new-management.index', { olympiad: olympiad.slug })" :class="[
                    'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                    activeTab === 'news'
                        ? 'bg-white text-indigo-600 shadow-sm'
                        : 'text-gray-500 hover:text-gray-700'
                ]">
                    <i class="fas fa-newspaper mr-2"></i>
                    Новости
                </Link>
                <Link :class="[
                    'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                    activeTab === 'results'
                        ? 'bg-white text-indigo-600 shadow-sm'
                        : 'text-gray-500 hover:text-gray-700'
                ]">
                    <i class="fas fa-chart-line mr-2"></i>
                    Редактирование результатов
                </Link>
            </div>

            <slot />
        </div>
    </AppLayout>
</template>
