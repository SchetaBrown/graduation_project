<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import OlympiadApplicationLayout from '../../../layouts/OlympiadApplicationLayout.vue';
import BaseInput from '../../../components/inputs/BaseInput.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    applications: {
        type: Object,
        default: () => []
    }
});
const originalScores = ref({});
const currentScores = ref({});
const hasChanges = ref(false);
const isSticky = ref(false);

const initScores = () => {
    props.applications.data.forEach(app => {
        const score = app.qualification_score || 0;
        originalScores.value[app.id] = score;
        currentScores.value[app.id] = score;
    });
};

const checkChanges = () => {
    for (const app of props.applications.data) {
        if (currentScores.value[app.id] !== originalScores.value[app.id]) {
            hasChanges.value = true;
            return;
        }
    }
    hasChanges.value = false;
};

// Обновляем очки
const updateScore = (appId, value) => {
    const numValue = parseInt(value) || 0;
    currentScores.value[appId] = Math.max(0, Math.min(1000, numValue));
    checkChanges();
};

const getChangedScores = () => {
    const changed = [];
    for (const app of props.applications.data) {
        if (currentScores.value[app.id] !== originalScores.value[app.id]) {
            changed.push({
                id: app.id,
                qualification_score: currentScores.value[app.id]
            });
        }
    }
    return changed;
};

// Сохраняем результаты
const saveResults = () => {
    const changedScores = getChangedScores();

    if (changedScores.length === 0) {
        alert('Нет изменений для сохранения');
        return;
    }

    const form = useForm({
        scores: changedScores
    });

    form.patch(route('olympiad.results.update', { olympiad: props.olympiad.slug }), {
        preserveScroll: true,
        onSuccess: () => {
            changedScores.forEach(score => {
                originalScores.value[score.id] = score.qualification_score;
            });
            hasChanges.value = false;
        },
    });
};

// Отслеживаем скролл для sticky кнопки
const handleScroll = () => {
    isSticky.value = window.scrollY > 300;
};

onMounted(() => {
    initScores();
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

const sortedApplications = computed(() => {
    return [...props.applications.data].sort((a, b) => {
        return (a.participant_full_name || '').localeCompare(b.participant_full_name || '');
    });
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};
</script>

<template>
    <OlympiadApplicationLayout :olympiad="olympiad">
        <!-- Таблица с результатами -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Участник</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Учебное заведение</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-gray-500">Руководитель</th>
                            <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 w-32">Квалификационные
                                очки</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="app in sortedApplications" :key="app.id" class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ app.participant_full_name }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ app.participant_course || '—' }} курс</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ app.participant_education_school?.name || '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ app.education_manager || '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <BaseInput v-model="currentScores[app.id]" type="number" placeholder="0"
                                    class="w-28 mx-auto" @update:model-value="(val) => updateScore(app.id, val)"
                                    maxLength="100" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Пустое состояние -->
        <div v-if="applications.length === 0" class="bg-white rounded-xl border border-gray-200 p-12 text-center mt-6">
            <div class="w-20 h-20 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                <i class="fas fa-users text-3xl text-gray-400"></i>
            </div>
            <p class="text-gray-500 text-lg">Нет участников</p>
            <p class="text-gray-400 text-sm mt-1">На эту олимпиаду пока никто не подал заявку</p>
        </div>

        <!-- Sticky кнопка сохранения -->
        <div class="fixed bottom-8 right-8 transition-all duration-300 z-50"
            :class="{ 'opacity-100 translate-y-0': hasChanges, 'opacity-0 translate-y-10 pointer-events-none': !hasChanges }">
            <button @click="saveResults"
                class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-lg hover:shadow-xl flex items-center gap-2 font-medium">
                <i class="fas fa-save"></i>
                Сохранить изменения
            </button>
        </div>

        <!-- Индикатор изменений внизу страницы -->
        <div v-if="hasChanges"
            class="fixed bottom-4 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-sm px-4 py-2 rounded-full shadow-lg z-40">
            Есть несохранённые изменения
        </div>
    </OlympiadApplicationLayout>
</template>

<style scoped>
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    opacity: 1;
}
</style>
