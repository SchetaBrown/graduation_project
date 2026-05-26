<template>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4">
        <div class="p-5">
            <div class="flex items-center gap-4">
                <Input v-model="search" icon="fas fa-search" type="text" placeholder="Поиск по имени или email..."
                    @update:model-value="onSearchInput" class="w-full" />

                <div class="flex items-center gap-3">
                    <div class="w-48">
                        <Select v-model="statusFilter" :options="statusOptions" placeholder="Все статусы"
                            @update:model-value="applyFilters" />
                    </div>
                    <div class="w-44">
                        <Select v-model="contestFilter" :options="contestOptions" placeholder="Все типы"
                            @update:model-value="applyFilters" />
                    </div>
                    <button @click="resetFilters"
                        class="flex items-center gap-2 px-4 py-2.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition text-sm">
                        <i class="fas fa-undo-alt text-xs"></i>
                        Сбросить
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Input from '../../../inputs/BaseInput.vue';
import Select from '../../../selects/BaseSelect.vue';

const props = defineProps({
    olympiadSlug: {
        type: String,
        required: true
    },
    filters: {
        type: Object,
        default: () => ({})
    },
    statuses: {
        type: Object,
    },
    totalCount: {
        type: Number,
        default: 0
    },
    pendingCount: {
        type: Number,
        default: 0
    }
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const contestFilter = ref(props.filters.contest_type || '');
const searchTimeout = ref(null);

const statusOptions = [
    { value: '', label: 'Все статусы' },
    { value: 'pending_education_manager', label: 'На рассмотрении у руководителя' },
    { value: 'pending_olympiad_manager', label: 'На рассмотрении у ответственного' },
    { value: 'approved', label: 'Принятые' },
    { value: 'rejected', label: 'Отклоненные' },
    { value: 'in_contest', label: 'В конкурсе' },
    { value: 'out_of_contest', label: 'Вне конкурса' },
];

const contestOptions = [
    { value: '', label: 'Все типы' },
    { value: 'in_contest', label: 'В конкурсе' },
    { value: 'out_of_contest', label: 'Вне конкурса' }
];

const applyFilters = () => {
    const params = {};
    if (search.value) params.search = search.value;
    if (statusFilter.value) params.status = statusFilter.value;
    if (contestFilter.value) params.contest_type = contestFilter.value;

    router.get(route('olympiad.applications.education-manager.show', { olympiad: props.olympiadSlug }), params, {
        preserveState: true,
        preserveScroll: true
    });
};

const onSearchInput = () => {
    if (searchTimeout.value) clearTimeout(searchTimeout.value);
    searchTimeout.value = setTimeout(() => applyFilters(), 500);
};

const resetFilters = () => {
    search.value = '';
    statusFilter.value = '';
    contestFilter.value = '';
    applyFilters();
};
</script>
