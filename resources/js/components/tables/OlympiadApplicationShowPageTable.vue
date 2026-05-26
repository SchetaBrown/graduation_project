<template>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Участник</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Руководитель</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">ОУ
                            и направление</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Курс</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Статус</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Балл</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="application in applications" :key="application.id" class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900">{{ application.participant_full_name
                                    }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-600">{{ application.education_manager || '—' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm text-gray-800">{{ application.participant_education_school?.name ||
                                    '—' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{
                                    application.participant_education_direction?.name || '—' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600">{{ application.participant_course || '—' }} курс</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <Status :status="application.status" :show-icon="true" size="sm" />
                                <Status :status="application.contest_status" :show-icon="true" size="sm" />
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-star text-yellow-400 text-xs"></i>
                                <span class="text-sm font-semibold text-indigo-600">{{ application.qualification_score
                                    || 0 }}</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="applications?.length === 0" class="py-12 text-center">
            <div class="w-16 h-16 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                <i class="fas fa-file-alt text-2xl text-gray-400"></i>
            </div>
            <p class="text-gray-500">Заявок пока нет</p>
            <p class="text-gray-400 text-sm mt-1">Участники еще не подали заявки на эту олимпиаду</p>
        </div>
    </div>
</template>

<script setup>
import Status from '../other/StatusBadge.vue';

defineProps({
    applications: {
        type: Array,
        default: () => []
    }
});
</script>
