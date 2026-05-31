<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '../layouts/AppLayout.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    title: {
        type: String,
    }
});

const currentUrl = usePage().url;

const activeTab = computed(() => {
    if (currentUrl.includes('/general-info')) return 'index';
    if (currentUrl.includes('/news')) return 'news';
    if (currentUrl.includes('/results')) return 'results';
    if (currentUrl.includes('/participant-applications')) return 'groups';
    return 'index';
});

const getBreadcrumbTitle = computed(() => {
    const titles = {
        index: 'Общая информация',
        groups: 'Группы и заявки',
        news: 'Новости',
        results: 'Редактирование результатов'
    };
    return titles[activeTab.value] || 'Управление';
});

const user_role = usePage().props.is_auth?.user_info?.data.role.slug;

const isAccompaning = computed(() => {
    return user_role === 'accompaning';
});

const isOlympiadManager = computed(() => {
    return user_role === 'olympiad_manager';
});

const isAdmin = computed(() => {
    return user_role === 'admin';
});
</script>

<template>
    <AppLayout :title="title">
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <!-- Хлебные крошки -->
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                <Link :href="route('olympiads.index')" class="hover:text-indigo-600 transition">
                    <i class="fas fa-trophy mr-1"></i>
                    Олимпиады
                </Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <Link :href="route('olympiads.show', { olympiad: olympiad.slug })"
                    class="hover:text-indigo-600 transition">
                    {{ olympiad.name }}
                </Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">{{ getBreadcrumbTitle }}</span>
            </div>

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ olympiad.name }}</h1>
                <p class="text-gray-500">Управление олимпиадой</p>
            </div>

            <div class="flex gap-1 bg-gray-100 rounded-xl p-1 w-fit mb-8">
                <Link :href="route('olympiad.show-general-info', { olympiad: olympiad.slug })" :class="[
                    'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                    activeTab === 'index'
                        ? 'bg-white text-indigo-600 shadow-sm'
                        : 'text-gray-500 hover:text-gray-700'
                ]">
                    <i class="fas fa-info-circle mr-2"></i>
                    Общая информация
                </Link>
                <Link v-if="isOlympiadManager || isAdmin"
                    :href="route('olympiad.olympiad-manager.applications.show', { olympiad: olympiad.slug })" :class="[
                        'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                        activeTab === 'groups'
                            ? 'bg-white text-indigo-600 shadow-sm'
                            : 'text-gray-500 hover:text-gray-700'
                    ]">
                    <i class="fas fa-users mr-2"></i>
                    Группы и заявки
                </Link>
                <Link v-if="isOlympiadManager || isAdmin"
                    :href="route('olympiad.new-management.index', { olympiad: olympiad.slug })" :class="[
                        'px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200',
                        activeTab === 'news'
                            ? 'bg-white text-indigo-600 shadow-sm'
                            : 'text-gray-500 hover:text-gray-700'
                    ]">
                    <i class="fas fa-newspaper mr-2"></i>
                    Новости
                </Link>
                <Link v-if="isOlympiadManager || isAdmin"
                    :href="route('olympiad.results.edit', { olympiad: olympiad.slug })" :class="[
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
