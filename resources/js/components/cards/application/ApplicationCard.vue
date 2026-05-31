<template>
    <div
        class="group bg-white rounded-2xl border border-gray-100 hover:border-indigo-200 hover:shadow-lg transition-all duration-300 overflow-hidden">
        <div class="h-1 w-full" :class="statusGradient" />

        <div class="p-6">
            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-trophy text-indigo-600 text-sm"></i>
                        </div>
                        <Link :href="route('olympiads.show', { olympiad: application.olympiad?.slug })"
                            class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">
                            {{ application.olympiad?.name || 'Олимпиада' }}
                        </Link>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-gray-400 ml-10">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-hashtag text-xs"></i>
                            Заявка №{{ application.id }}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-calendar-alt text-xs"></i>
                            {{ application.created_at }}
                        </span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-user-tie text-xs"></i>
                            Руководитель: {{ application.education_manager?.user?.surname }} {{
                                application.education_manager?.user?.name }}
                        </span>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-gray-400 ml-10 mt-1">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-calendar-check text-xs"></i>
                            Регистрация: {{ formatDate(application.olympiad?.reg_start) }} — {{
                                formatDate(application.olympiad?.reg_end) }}
                        </span>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <Status :status="application.status" :show-icon="true" />
                    <Status :status="application.contest_status" :show-icon="true" />
                </div>
            </div>

            <slot :application="application" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Status from '@/components/other/StatusBadge.vue';

const props = defineProps({
    application: Object
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};

const statusGradient = computed(() => {
    const status = props.application.status;
    if (status === 'pending_education_manager') return 'bg-gradient-to-r from-yellow-400 to-orange-400';
    if (status === 'approved') return 'bg-gradient-to-r from-green-400 to-emerald-400';
    if (status === 'rejected') return 'bg-gradient-to-r from-red-400 to-rose-400';
    return '';
});
</script>
