<script setup>
import { ref, computed } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import Pagination from '../../../components/other/Pagination.vue';
import Status from '../../../components/other/StatusBadge.vue'

const props = defineProps({
    olympiads: {
        type: Object,
        default: () => ({ data: [], links: [] })
    },
    directions: {
        type: Array,
        default: () => []
    },
    statuses: {
        type: Object,
        default: () => ({})
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const activeTab = ref('olympiads');
const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const directionFilter = ref(props.filters.direction || '');
const searchTimeout = ref(null);

// Статусы из пропсов
const statusOptions = computed(() => {
    const options = [{ value: '', label: 'Все статусы' }];
    if (props.statuses && typeof props.statuses === 'object') {
        Object.entries(props.statuses).forEach(([key, label]) => {
            options.push({ value: key, label });
        });
    }
    return options;
});

const getStatusClass = (status) => {
    const classes = {
        'register_open': 'bg-green-100 text-green-700',
        'register_closed': 'bg-red-100 text-red-700',
        'will_be_available': 'bg-blue-100 text-blue-700',
        'completed': 'bg-gray-100 text-gray-600'
    };
    return classes[status] || 'bg-gray-100 text-gray-600';
};

const getStatusLabel = (status) => {
    const labels = {
        'register_open': 'Регистрация открыта',
        'register_closed': 'Регистрация закрыта',
        'will_be_available': 'Скоро',
        'completed': 'Завершена'
    };
    return labels[status] || status;
};

const applyFilters = () => {
    const params = {};
    if (search.value) params.search = search.value;
    if (statusFilter.value) params.status = statusFilter.value;
    if (directionFilter.value) params.direction = directionFilter.value;

    router.get(route('admin.olympiads.index'), params, {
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
    directionFilter.value = '';
    applyFilters();
};

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};

const deleteOlympiad = (olympiad) => {
    if (confirm(`Вы уверены, что хотите удалить олимпиаду "${olympiad.name}"?`)) {
        router.delete(route('admin.olympiads.destroy', olympiad.slug), {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <AdminLayout>
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Управление олимпиадами</h1>
                    <p class="text-gray-500 mt-1">Создание и редактирование олимпиад</p>
                </div>
                <Link :href="route('admin.olympiads.create')"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>
                    Создать олимпиаду
                </Link>
            </div>
        </div>

        <div class="flex gap-1 bg-gray-100 rounded-xl p-1 w-fit mb-6">
            <Link :href="route('admin.olympiads.index')"
                class="px-5 py-2 rounded-lg text-sm font-medium transition-all duration-200" :class="activeTab === 'olympiads'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'">
                <i class="fas fa-trophy mr-2"></i>
                Олимпиады
            </Link>
            <Link :href="route('admin.olympiad-directions.index')"
                class="px-5 py-2 rounded-lg text-sm font-medium transition-all duration-200" :class="activeTab === 'directions'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'">
                <i class="fas fa-directions mr-2"></i>
                Направления
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-4 mb-6">
            <div class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-50">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Поиск</label>
                    <input type="text" v-model="search" @input="onSearchInput" placeholder="Название олимпиады..."
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                </div>
                <div class="w-44">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Статус</label>
                    <select v-model="statusFilter" @change="applyFilters"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}
                        </option>
                    </select>
                </div>
                <div class="w-56">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Направление</label>
                    <select v-model="directionFilter" @change="applyFilters"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        <option value="">Все направления</option>
                        <option v-for="dir in directions" :key="dir.id" :value="dir.slug">{{ dir.name }}</option>
                    </select>
                </div>
                <button @click="resetFilters"
                    class="px-4 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-undo-alt mr-1"></i>
                    Сбросить
                </button>
            </div>
        </div>

        <div v-if="olympiads?.data?.length > 0" class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Название</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Направление</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Даты регистрации</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Лимит</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Статус</th>
                            <th class="text-right px-5 py-3 text-xs font-medium text-gray-500">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="olympiad in olympiads.data" :key="olympiad.id" class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3">
                                <span class="text-sm font-medium text-gray-800">{{ olympiad.name }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ olympiad.slug }}</p>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ olympiad.direction?.name || '—' }}</td>
                            <td class="px-5 py-3">
                                <div class="text-xs text-gray-600">
                                    <div>{{ formatDate(olympiad.reg_start) }} - {{
                                        formatDate(olympiad.reg_end) }}</div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ olympiad.in_contest_limit || '—' }}</td>
                            <td class="px-5 py-3">
                                <Status :status="olympiad.status" />
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <Link :href="route('admin.olympiads.edit', olympiad.slug)"
                                        class="p-1.5 text-gray-400 hover:text-indigo-600 transition">
                                        <i class="fas fa-edit"></i>
                                    </Link>
                                    <button @click="deleteOlympiad(olympiad)"
                                        class="p-1.5 text-gray-400 hover:text-red-600 transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="bg-white rounded-xl border border-gray-100 p-12 text-center">
            <i class="fas fa-trophy text-4xl text-gray-300 mb-3 block"></i>
            <p class="text-gray-500">Олимпиады не найдены</p>
            <Link :href="route('admin.olympiads.create')"
                class="inline-block mt-3 text-indigo-500 hover:text-indigo-600">
                Создать олимпиаду
            </Link>
        </div>

        <div v-if="olympiads?.links?.length > 3" class="mt-6">
            <Pagination :links="olympiads.links" />
        </div>
    </AdminLayout>
</template>
