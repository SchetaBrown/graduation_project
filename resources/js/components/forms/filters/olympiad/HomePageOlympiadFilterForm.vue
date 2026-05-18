<script setup>
import { ref, watch } from 'vue';

const emit = defineEmits(['update:filters']);

const props = defineProps({
    filters: {
        type: Object,
        default: () => ({ search: '', direction: '', status: '' })
    },
    directions: {
        type: Array,
        default: () => []
    },
    statuses: {
        type: Array,
        default: () => []
    }
});

const localFilters = ref({ ...props.filters });

watch(localFilters, (newVal) => {
    emit('update:filters', newVal);
}, { deep: true });

const resetFilters = () => {
    localFilters.value = {
        search: '',
        direction: '',
        status: ''
    };
};

const getStatusLabel = (status) => {
    const statusMap = {
        'register_open': 'Регистрация открыта',
        'register_closed': 'Регистрация закрыта',
        'completed': 'Завершена',
        'will_be_available': 'Скоро'
    };
    return statusMap[status] || status;
};
</script>

<template>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex flex-col md:flex-row gap-3">
            <div class="flex-1">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input v-model="localFilters.search" type="text" placeholder="Поиск олимпиады..."
                        class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white outline-none transition">
                </div>
            </div>

            <div class="flex-1">
                <div class="relative">
                    <i class="fas fa-layer-group absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <select v-model="localFilters.direction"
                        class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white outline-none transition appearance-none cursor-pointer">
                        <option value="">Все направления</option>
                        <option v-for="direction in directions" :key="direction.id" :value="direction.slug">
                            {{ direction.name }}
                        </option>
                    </select>
                    <i
                        class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>
            </div>

            <div class="flex-1">
                <div class="relative">
                    <i class="fas fa-chart-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <select v-model="localFilters.status"
                        class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white outline-none transition appearance-none cursor-pointer">
                        <option value="">Все статусы</option>
                        <option v-for="status in statuses" :key="status" :value="status">
                            {{ getStatusLabel(status) }}
                        </option>
                    </select>
                    <i
                        class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                </div>
            </div>

            <div>
                <button @click="resetFilters"
                    class="w-full md:w-auto px-5 py-2.5 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition font-medium border border-gray-200 hover:border-indigo-200">
                    <i class="fas fa-undo-alt mr-2"></i>
                    Сбросить
                </button>
            </div>
        </div>
    </div>
</template>
