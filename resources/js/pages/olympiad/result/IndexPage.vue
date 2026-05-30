<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../../layouts/AppLayout.vue';
import Status from '../../../components/other/StatusBadge.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    applications: {
        type: Array,
        default: () => []
    }
});

const sortedApplications = computed(() => {
    return [...props.applications.data].sort((a, b) => {
        const scoreA = a.qualification_score || 0;
        const scoreB = b.qualification_score || 0;
        return scoreB - scoreA;
    });
});

const topThree = computed(() => {
    return sortedApplications.value.slice(0, 3);
});

const otherParticipants = computed(() => {
    return sortedApplications.value.slice(3);
});

const getMedalClass = (index) => {
    const medals = {
        0: 'bg-yellow-100 text-yellow-700 border-yellow-200',
        1: 'bg-gray-100 text-gray-600 border-gray-200',
        2: 'bg-amber-100 text-amber-700 border-amber-200'
    };
    return medals[index] || '';
};

const getMedalIcon = (index) => {
    const icons = {
        0: 'fas fa-crown text-yellow-500',
        1: 'fas fa-medal text-gray-500',
        2: 'fas fa-medal text-amber-500'
    };
    return icons[index] || '';
};

const getMedalTitle = (index) => {
    const titles = {
        0: '1 место',
        1: '2 место',
        2: '3 место'
    };
    return titles[index] || '';
};

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <!-- Хлебные крошки -->
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <Link :href="route('olympiads.index')" class="hover:text-indigo-600 transition">
                    <i class="fas fa-trophy mr-1"></i>
                    Олимпиады
                </Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">{{ olympiad.name }}</span>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-indigo-600">Результаты</span>
            </div>

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ olympiad.name }}</h1>
                <p class="text-gray-500">Результаты олимпиады</p>
            </div>

            <div v-if="topThree.length > 0" class="mb-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-if="topThree[1]" class="order-2 md:order-1">
                        <div
                            class="bg-white rounded-xl border border-gray-200 p-6 text-center hover:shadow-lg transition">
                            <div
                                class="w-20 h-20 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-medal text-4xl text-gray-500"></i>
                            </div>
                            <div
                                class="px-3 py-1 bg-gray-100 text-gray-600 text-sm font-medium rounded-full inline-block mb-3">
                                2 место
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">{{ topThree[1].participant_full_name }}
                            </h3>
                            <p class="text-sm text-gray-500 mb-3">{{ topThree[1].participant_education_school?.name ||
                                '—' }}</p>
                            <div class="flex items-center justify-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span class="text-2xl font-bold text-indigo-600">{{ topThree[1].qualification_score || 0
                                    }}</span>
                                <span class="text-sm text-gray-400">баллов</span>
                            </div>
                        </div>
                    </div>

                    <!-- 1 место (центр, выделенный) -->
                    <div v-if="topThree[0]" class="order-1 md:order-2 -mt-4 md:mt-0">
                        <div
                            class="bg-gradient-to-br from-yellow-50 to-white rounded-xl border-2 border-yellow-200 p-6 text-center shadow-lg">
                            <div
                                class="w-24 h-24 mx-auto bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-crown text-5xl text-yellow-500"></i>
                            </div>
                            <div
                                class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm font-medium rounded-full inline-block mb-3">
                                1 место
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">{{ topThree[0].participant_full_name }}
                            </h3>
                            <p class="text-sm text-gray-500 mb-3">{{ topThree[0].participant_education_school?.name ||
                                '—' }}</p>
                            <div class="flex items-center justify-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span class="text-3xl font-bold text-indigo-600">{{ topThree[0].qualification_score || 0
                                    }}</span>
                                <span class="text-sm text-gray-400">баллов</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3 место (справа) -->
                    <div v-if="topThree[2]" class="order-3">
                        <div
                            class="bg-white rounded-xl border border-gray-200 p-6 text-center hover:shadow-lg transition">
                            <div
                                class="w-20 h-20 mx-auto bg-amber-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-medal text-4xl text-amber-500"></i>
                            </div>
                            <div
                                class="px-3 py-1 bg-amber-100 text-amber-700 text-sm font-medium rounded-full inline-block mb-3">
                                3 место
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">{{ topThree[2].participant_full_name }}
                            </h3>
                            <p class="text-sm text-gray-500 mb-3">{{ topThree[2].participant_education_school?.name ||
                                '—' }}</p>
                            <div class="flex items-center justify-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span class="text-2xl font-bold text-indigo-600">{{ topThree[2].qualification_score || 0
                                    }}</span>
                                <span class="text-sm text-gray-400">баллов</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Таблица всех результатов -->
            <div v-if="sortedApplications.length > 0"
                class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h2 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-table-list text-indigo-500"></i>
                        Все участники
                        <span class="text-sm text-gray-400 font-normal ml-2">({{ sortedApplications.length }}
                            человек)</span>
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">№</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Участник</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Учебное заведение</th>
                                <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Руководитель</th>
                                <th class="text-center px-6 py-3 text-xs font-medium text-gray-500">Баллы</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="(app, index) in sortedApplications" :key="app.id"
                                class="hover:bg-gray-50 transition" :class="{ 'bg-yellow-50/30': index < 3 }">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span v-if="index === 0"
                                            class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center text-xs font-bold text-yellow-700">1</span>
                                        <span v-else-if="index === 1"
                                            class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs font-bold text-gray-600">2</span>
                                        <span v-else-if="index === 2"
                                            class="w-6 h-6 bg-amber-100 rounded-full flex items-center justify-center text-xs font-bold text-amber-700">3</span>
                                        <span v-else class="text-sm text-gray-400">{{ index + 1 }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ app.participant_full_name }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ app.participant_course || '—' }} курс
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ app.participant_education_school?.name || '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ app.education_manager || '—' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-lg font-bold text-indigo-600">{{ app.qualification_score || 0
                                        }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Пустое состояние -->
            <div v-else class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                <div class="w-20 h-20 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-simple text-3xl text-gray-400"></i>
                </div>
                <p class="text-gray-500 text-lg">Результаты пока не опубликованы</p>
                <p class="text-gray-400 text-sm mt-1">Следите за обновлениями</p>
            </div>
        </div>
    </AppLayout>
</template>
