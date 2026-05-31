<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import OlympiadApplicationLayout from '../../../../layouts/OlympiadApplicationLayout.vue';
import Status from '../../../../components/other/StatusBadge.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    groups: {
        type: Array,
        default: () => []
    }
});

// Группы, которым нужно общежитие
const groupsWithHotel = computed(() => {
    return props.groups.filter(group => group.needs_hotel === true);
});

// Форматирование даты
const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
};

const formatDateTime = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

// Статус олимпиады
const getOlympiadStatus = (status) => {
    const statusMap = {
        'register_open': { text: 'Регистрация открыта', class: 'bg-green-100 text-green-700' },
        'register_closed': { text: 'Регистрация закрыта', class: 'bg-red-100 text-red-700' },
        'will_be_available': { text: 'Скоро', class: 'bg-blue-100 text-blue-700' },
        'completed': { text: 'Завершена', class: 'bg-gray-100 text-gray-600' }
    };
    return statusMap[status] || { text: status, class: 'bg-gray-100 text-gray-600' };
};
</script>

<template>
    <OlympiadApplicationLayout :olympiad="olympiad">
        <div class="space-y-6">
            <!-- Основная информация -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-info-circle text-indigo-500"></i>
                        Общая информация
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Название олимпиады</p>
                                <p class="text-sm font-medium text-gray-800">{{ olympiad.name }}</p>
                            </div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Направление</p>
                                <p class="text-sm font-medium text-gray-800">{{ olympiad.direction?.name || '—' }}</p>
                            </div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Slug</p>
                                <p class="text-sm font-mono text-gray-600">{{ olympiad.slug }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Статус</p>
                                <span
                                    :class="['px-2 py-1 text-xs rounded-full', getOlympiadStatus(olympiad.status).class]">
                                    {{ getOlympiadStatus(olympiad.status).text }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Даты регистрации</p>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ formatDate(olympiad.register_start_date) }} — {{
                                        formatDate(olympiad.register_end_date) }}
                                </p>
                            </div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Лимит участников в конкурсе</p>
                                <p class="text-sm font-medium text-gray-800">{{ olympiad.in_contest_limit || '—' }} чел.
                                </p>
                            </div>
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 mb-1">Дата создания</p>
                                <p class="text-sm font-medium text-gray-800">{{ formatDateTime(olympiad.created_at) }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Дата обновления</p>
                                <p class="text-sm font-medium text-gray-800">{{ formatDateTime(olympiad.updated_at) }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs text-gray-400 mb-1">Описание</p>
                        <p class="text-sm text-gray-600">{{ olympiad.description || '—' }}</p>
                    </div>
                </div>
            </div>

            <!-- Группы, которым нужно общежитие -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div
                    class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex justify-between items-center">
                    <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-hotel text-indigo-500"></i>
                        Потребность в общежитии
                    </h2>
                    <span class="text-sm text-gray-500">Всего: {{ groupsWithHotel.length }}</span>
                </div>

                <div v-if="groupsWithHotel.length > 0" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Руководитель</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Учебное заведение</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Кол-во участников</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Дата заезда</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Дата отъезда</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="group in groupsWithHotel" :key="group.id" class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{
                                            group.education_manager?.full_name || '—' }}</p>
                                        <p class="text-xs text-gray-400">{{ group.education_manager?.email || '—' }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ group.education_manager?.education_school?.short_name ||
                                        group.education_manager?.education_school?.name || '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ group.participants_count || 1 }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ formatDate(group.check_in) || '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ formatDate(group.check_out) || '—' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="p-12 text-center">
                    <i class="fas fa-hotel text-3xl text-gray-300 mb-3 block"></i>
                    <p class="text-gray-500">Нет групп, которым требуется общежитие</p>
                </div>
            </div>

            <!-- Статистика -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">Всего групп</p>
                            <p class="text-2xl font-bold text-gray-800">{{ groups.length }}</p>
                        </div>
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-indigo-600"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">Требуют общежитие</p>
                            <p class="text-2xl font-bold text-green-600">{{ groupsWithHotel.length }}</p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-hotel text-green-600"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400">Всего участников</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{groups.reduce((sum, group) => sum + (group.participants_count || 1), 0)}}
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-graduate text-yellow-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </OlympiadApplicationLayout>
</template>
