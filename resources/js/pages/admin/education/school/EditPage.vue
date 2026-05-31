<script setup>
import { ref, computed, onMounted } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../../../../layouts/AdminLayout.vue';
import BaseInput from '../../../../components/inputs/BaseInput.vue';
import BaseList from '../../../../components/selects/BaseList.vue';
import PhoneInput from '../../../../components/inputs/PhoneInput.vue';

const props = defineProps({
    school: {
        type: Object,
        required: true
    },
    directions: {
        type: Object,
        default: () => ({ data: [] })
    }
});

const form = useForm({
    full_name: props.school.full_name || '',
    short_name: props.school.short_name || '',
    director_full_name: props.school.director_full_name || '',
    inn: props.school.inn || '',
    address: props.school.address || '',
    email: props.school.email || '',
    phone: props.school.phone || '',
    directions: props.school.directions?.map(d => d.id) || []
});

const selectedDirections = ref(props.school.directions || []);
const tempDirection = ref(null);

// Доступные направления - берем из directions.data
const availableDirections = computed(() => {
    const allDirections = props.directions?.data || [];
    return allDirections.filter(dir => !selectedDirections.value.some(s => s.id === dir.id));
});

const addDirection = (directionId) => {
    if (!directionId) return;
    const allDirections = props.directions?.data || [];
    const direction = allDirections.find(d => d.id === directionId);
    if (direction && !selectedDirections.value.some(d => d.id === direction.id)) {
        selectedDirections.value.push(direction);
        form.directions.push(direction.id);
    }
    tempDirection.value = null;
};

const removeDirection = (direction) => {
    selectedDirections.value = selectedDirections.value.filter(d => d.id !== direction.id);
    form.directions = form.directions.filter(id => id !== direction.id);
};

const submit = () => {
    form.patch(route('admin.education-schools.update', props.school.id), {
        preserveScroll: true
    });
};
</script>

<template>
    <AdminLayout>
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Редактирование учебного заведения</h1>
                    <p class="text-gray-500 mt-1">{{ school.full_name }}</p>
                </div>
                <Link :href="route('admin.education-schools.index')"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Назад
                </Link>
            </div>
        </div>

        <form @submit.prevent="submit" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <!-- Основная информация -->
            <div>
                <h2 class="text-base font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">
                    Основная информация
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <BaseInput v-model="form.full_name" label="Полное название" placeholder="Введите полное название"
                        :required="true" :error="form.errors.full_name" name="full_name" />
                    <BaseInput v-model="form.short_name" label="Краткое название" placeholder="Введите краткое название"
                        :error="form.errors.short_name" name="short_name" />
                    <BaseInput v-model="form.director_full_name" label="ФИО директора"
                        placeholder="Введите ФИО директора" :error="form.errors.director_full_name"
                        name="director_full_name" />
                    <BaseInput v-model="form.inn" label="ИНН" placeholder="Введите ИНН" :error="form.errors.inn"
                        name="inn" />
                    <BaseInput v-model="form.address" label="Адрес" placeholder="Введите адрес"
                        :error="form.errors.address" name="address" />
                    <BaseInput v-model="form.email" type="email" label="Email" placeholder="example@school.ru"
                        :error="form.errors.email" name="email" />
                    <PhoneInput v-model="form.phone" label="Телефон" :error="form.errors.phone" name="phone" />
                </div>
            </div>

            <!-- Направления подготовки -->
            <div>
                <h2 class="text-base font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">
                    Направления подготовки
                </h2>

                <div class="mb-4">
                    <BaseList v-model="tempDirection" :options="availableDirections" option-label="name"
                        option-value="id" label="Добавить направление" placeholder="Выберите направление"
                        @update:model-value="addDirection" />
                </div>

                <div v-if="selectedDirections.length > 0" class="flex flex-wrap gap-2">
                    <div v-for="dir in selectedDirections" :key="dir.id"
                        class="flex items-center gap-2 px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-sm">
                        <span>{{ dir.name }}</span>
                        <button type="button" @click="removeDirection(dir)"
                            class="text-indigo-400 hover:text-red-500 transition">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-400 italic">
                    Направления не выбраны
                </p>
            </div>

            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <Link :href="route('admin.education-schools.index')"
                    class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium">
                    Отмена
                </Link>
                <button type="submit" :disabled="form.processing"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-sm disabled:opacity-50">
                    <i v-if="form.processing" class="fas fa-spinner fa-spin mr-2"></i>
                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
