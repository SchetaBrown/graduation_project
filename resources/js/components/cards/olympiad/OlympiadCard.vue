<script setup>
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Status from '../../other/StatusBadge.vue'

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    }
});

const page = usePage();
const user = computed(() => page.props.is_auth || null);
const userRole = computed(() => user.value?.user_role || null);
const isAuthenticated = computed(() => !!user.value);

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const getStatusText = (status) => {
    const statusMap = {
        'register_open': 'Регистрация открыта',
        'register_closed': 'Регистрация закрыта',
        'completed': 'Завершена',
        'will_be_available': 'Скоро'
    };
    return statusMap[status] || status;
};

const getStatusClass = (status) => {
    const classMap = {
        'register_open': 'bg-green-500 text-white',
        'register_closed': 'bg-red-500 text-white',
        'completed': 'bg-gray-500 text-white',
        'will_be_available': 'bg-yellow-500 text-white'
    };
    return classMap[status] || 'bg-gray-500 text-white';
};

// Динамическая ссылка в зависимости от роли
const getCardLink = () => {
    // Если пользователь не авторизован - обычный показ
    if (!isAuthenticated.value) {
        return route('olympiads.show', { olympiad: props.olympiad.slug });
    }

    // В зависимости от роли
    switch (userRole.value) {
        case 'Участник':
            return route('olympiads.show', { olympiad: props.olympiad.slug });
        case 'Руководитель УЗ':
            return route('olympiad.applications.education-manager.show', { olympiad: props.olympiad.slug });
        case 'Ответственный за олимпиаду':
            return route('olympiad.olympiad-manager.applications.show', { olympiad: props.olympiad.slug });
        case 'Администратор':
            return route('olympiad.olympiad-manager.applications.show', { olympiad: props.olympiad.slug });
        default:
            return '#';
    }
};

// Текст на кнопке (если ссылка заблокирована)
const isButtonDisabled = computed(() => {
    return getCardLink() === '#';
});
</script>

<template>
    <Link v-if="!isButtonDisabled" :href="getCardLink()" class="block group">
        <div
            class="h-full bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-indigo-200 hover:-translate-y-1 flex flex-col cursor-pointer">
            <div class="p-6 flex flex-col h-full">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2 leading-tight">
                        {{ olympiad.name }}
                    </h3>
                    <span :class="getStatusClass(olympiad.status)"
                        class="text-xs px-2.5 py-1 rounded-full whitespace-nowrap font-medium shadow-sm shrink-0">
                        {{ getStatusText(olympiad.status) }}
                    </span>
                </div>

                <p class="text-gray-500 text-sm mb-4 line-clamp-2 leading-relaxed">
                    {{ olympiad.description }}
                </p>

                <div class="space-y-2.5 text-sm border-t border-gray-100 pt-4 flex-1">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-alt w-4 text-indigo-500"></i>
                        <span>Старт: {{ formatDate(olympiad.start_date) }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-flag-checkered w-4 text-indigo-500"></i>
                        <span>Финиш: {{ formatDate(olympiad.end_date) }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-hourglass-half w-4 text-indigo-500"></i>
                        <span>Регистрация до: {{ formatDate(olympiad.reg_end) }}</span>
                    </div>
                </div>

                <div class="mt-5">
                    <div
                        class="block text-center bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-4 py-2.5 rounded-xl hover:from-indigo-700 hover:to-indigo-800 transition-all duration-200 font-medium shadow-md hover:shadow-lg">
                        Подробнее →
                    </div>
                </div>
            </div>
        </div>
    </Link>

    <div v-else class="block group cursor-not-allowed">
        <div
            class="h-full bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 flex flex-col opacity-75">
            <div class="p-6 flex flex-col h-full">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2 leading-tight">
                        {{ olympiad.name }}
                    </h3>
                    <span :class="getStatusClass(olympiad.status)"
                        class="text-xs px-2.5 py-1 rounded-full whitespace-nowrap font-medium shadow-sm shrink-0">
                        {{ getStatusText(olympiad.status) }}
                    </span>
                </div>

                <p class="text-gray-500 text-sm mb-4 line-clamp-2 leading-relaxed">
                    {{ olympiad.description }}
                </p>

                <div class="space-y-2.5 text-sm border-t border-gray-100 pt-4 flex-1">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-alt w-4 text-indigo-500"></i>
                        <span>Старт: {{ formatDate(olympiad.start_date) }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-flag-checkered w-4 text-indigo-500"></i>
                        <span>Финиш: {{ formatDate(olympiad.end_date) }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-hourglass-half w-4 text-indigo-500"></i>
                        <span>Регистрация до: {{ formatDate(olympiad.reg_end) }}</span>
                    </div>
                </div>

                <div class="mt-5">
                    <div
                        class="block text-center bg-gray-300 text-gray-500 px-4 py-2.5 rounded-xl font-medium cursor-not-allowed">
                        Доступ ограничен
                    </div>
                </div>
            </div>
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
