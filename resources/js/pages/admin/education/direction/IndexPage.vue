<script setup>
import { ref, computed } from 'vue';
import { router, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../../layouts/AdminLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';
import DirectionModal from '../../../../components/modals/education/EducationDirectionModal.vue';

const props = defineProps({
    directions: {
        type: Object,
        default: () => ({ data: [], links: [] })
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const activeTab = ref('directions');
const search = ref(props.filters.search || '');
const searchTimeout = ref(null);

const showModal = ref(false);
const editingDirection = ref(null);
const directionForm = useForm({
    name: '',
    code: ''
});

const openCreateModal = () => {
    editingDirection.value = null;
    directionForm.reset();
    directionForm.clearErrors();
    showModal.value = true;
};

const openEditModal = (direction) => {
    editingDirection.value = direction;
    directionForm.name = direction.name;
    directionForm.code = direction.code;
    directionForm.clearErrors();
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingDirection.value = null;
    directionForm.reset();
};

const saveDirection = () => {
    if (editingDirection.value) {
        directionForm.patch(route('admin.education-directions.update', editingDirection.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
            onError: () => {
                console.log('Ошибка валидации');
            }
        });
    } else {
        directionForm.post(route('admin.education-directions.store'), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
            onError: () => {
                console.log('Ошибка валидации');
            }
        });
    }
};

const deleteDirection = (direction) => {
    if (confirm(`Вы уверены, что хотите удалить направление "${direction.name}"?`)) {
        router.delete(route('admin.education-directions.destroy', direction.id), {
            preserveScroll: true
        });
    }
};

const applyFilters = () => {
    const params = {};
    if (search.value) params.search = search.value;

    router.get(route('admin.education-directions.index'), params, {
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
    applyFilters();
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
                    <h1 class="text-2xl font-bold text-gray-900">Управление учебными направлениями</h1>
                    <p class="text-gray-500 mt-1">Создание и редактирование направлений подготовки</p>
                </div>
                <button @click="openCreateModal"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium cursor-pointer">
                    <i class="fas fa-plus mr-2"></i>
                    Создать направление
                </button>
            </div>
        </div>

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
                        placeholder="Название или код направления..."
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                </div>
                <button @click="resetFilters"
                    class="px-4 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-undo-alt mr-1"></i>
                    Сбросить
                </button>
            </div>
        </div>

        <div v-if="directions?.data?.length > 0" class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Код</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Название</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Slug</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Дата создания</th>
                            <th class="text-right px-5 py-3 text-xs font-medium text-gray-500">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="direction in directions.data" :key="direction.id"
                            class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3">
                                <span class="text-sm font-mono text-gray-800">{{ direction.code || '—' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-sm font-medium text-gray-800">{{ direction.name }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs text-gray-400 font-mono">{{ direction.slug }}</span>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-500">
                                {{ formatDate(direction.created_at) }}
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <button @click="openEditModal(direction)"
                                        class="p-1.5 text-gray-400 hover:text-indigo-600 transition">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="deleteDirection(direction)"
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
            <i class="fas fa-graduation-cap text-4xl text-gray-300 mb-3 block"></i>
            <p class="text-gray-500">Учебные направления не найдены</p>
            <button @click="openCreateModal" class="inline-block mt-3 text-indigo-500 hover:text-indigo-600">
                Создать направление
            </button>
        </div>

        <div v-if="directions?.links?.length > 3" class="mt-6">
            <Pagination :links="directions.links" />
        </div>

        <DirectionModal :show="showModal" :editing="!!editingDirection" :form="directionForm" @close="closeModal"
            @save="saveDirection" />
    </AdminLayout>
</template>
