<script setup>
import { ref, computed } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../../layouts/AdminLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';

const props = defineProps({
    schools: {
        type: Object,
        default: () => ({ data: [], links: [] })
    },
    directions: {
        type: Object,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const activeTab = ref('schools');
const search = ref(props.filters.search || '');
const directionFilter = ref(props.filters.education_directions || '');
const searchTimeout = ref(null);

const applyFilters = () => {
    const params = {};
    if (search.value) params.search = search.value;
    if (directionFilter.value) params.education_directions = directionFilter.value;

    router.get(route('admin.education-schools.index'), params, {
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
    directionFilter.value = '';
    applyFilters();
};

const deleteSchool = (school) => {
    if (confirm(`Вы уверены, что хотите удалить учебное заведение "${school.full_name}"?`)) {
        router.delete(route('admin.education-schools.destroy', school.id), {
            preserveScroll: true
        });
    }
};

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};
</script>

<template>
    <AdminLayout>
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Управление учебными заведениями</h1>
                    <p class="text-gray-500 mt-1">Создание и редактирование учебных заведений</p>
                </div>
                <Link :href="route('admin.education-schools.create')"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>
                    Создать учебное заведение
                </Link>
            </div>
        </div>

        <!-- Переключатели -->
        <div class="flex gap-1 bg-gray-100 rounded-xl p-1 w-fit mb-6">
            <Link :href="route('admin.education-schools.index')"
                class="px-5 py-2 rounded-lg text-sm font-medium transition-all duration-200" :class="activeTab === 'schools'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'">
                <i class="fas fa-building mr-2"></i>
                Учебные заведения
            </Link>
            <Link :href="route('admin.education-directions.index')"
                class="px-5 py-2 rounded-lg text-sm font-medium transition-all duration-200" :class="activeTab === 'directions'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'">
                <i class="fas fa-graduation-cap mr-2"></i>
                Учебные направления
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-4 mb-6">
            <div class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Поиск</label>
                    <input type="text" v-model="search" @input="onSearchInput"
                        placeholder="Название учебного заведения..."
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                </div>

                <div class="w-64">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Направление подготовки</label>
                    <select v-model="directionFilter" @change="applyFilters"
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        <option value="">Все направления</option>
                        <option v-for="dir in directions" :key="dir.id" :value="dir.code">{{ dir.name }}</option>
                    </select>
                </div>
                <button @click="resetFilters"
                    class="px-4 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-undo-alt mr-1"></i>
                    Сбросить
                </button>
            </div>
        </div>

        <!-- Таблица учебных заведений -->
        <div v-if="schools?.data?.length > 0" class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Полное название</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Краткое название</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">ИНН</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">ФИО директора</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Телефон</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Email</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Адрес</th>
                            <th class="text-right px-5 py-3 text-xs font-medium text-gray-500">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="school in schools.data" :key="school.id" class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3">
                                <span class="text-sm font-medium text-gray-800">{{ school.full_name }}</span>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.short_name || '—' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.inn || '—' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.director_full_name || '—' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.phone || '—' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.email || '—' }}</td>
                            <td class="px-5 py-3 text-sm text-gray-600">{{ school.address || '—' }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <Link :href="route('admin.education-schools.edit', school.id)"
                                        class="p-1.5 text-gray-400 hover:text-indigo-600 transition cursor-pointer">
                                        <i class="fas fa-edit"></i>
                                    </Link>
                                    <button @click="deleteSchool(school)"
                                        class="p-1.5 text-gray-400 hover:text-red-600 transition cursor-pointer">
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
            <i class="fas fa-building text-4xl text-gray-300 mb-3 block"></i>
            <p class="text-gray-500">Учебные заведения не найдены</p>
            <Link :href="route('admin.education-schools.create')"
                class="inline-block mt-3 text-indigo-500 hover:text-indigo-600">
                Создать учебное заведение
            </Link>
        </div>

        <div v-if="schools?.links?.length > 3" class="mt-6">
            <Pagination :links="schools.links" />
        </div>
    </AdminLayout>
</template>
