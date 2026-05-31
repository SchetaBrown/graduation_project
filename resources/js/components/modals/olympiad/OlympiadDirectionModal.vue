<template>
    <!-- Кнопка открытия -->
    <button
        v-if="!inline"
        @click="openModal"
        :class="buttonClass"
    >
        <slot name="trigger">
            <i class="fas fa-plus mr-2"></i>
            {{ buttonText }}
        </slot>
    </button>

    <!-- Модальное окно -->
    <div v-if="isOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="closeModal">
        <div class="bg-white rounded-xl max-w-md w-full mx-4 shadow-2xl">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-directions text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ editingDirection ? 'Редактирование направления' : 'Создание направления' }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ editingDirection ? 'Измените данные направления' : 'Заполните информацию о новом направлении' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-5 space-y-4">
                <div v-if="Object.keys(form.errors).length > 0" class="bg-red-50 border border-red-200 rounded-lg p-3">
                    <p v-for="(error, key) in form.errors" :key="key" class="text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ error }}
                    </p>
                </div>

                <!-- Slug (только для редактирования) -->
                <div v-if="editingDirection">
                    <BaseInput
                        v-model="form.slug"
                        label="Slug"
                        placeholder="slug"
                        :error="form.errors.slug"
                        name="slug"
                        disabled
                    />
                </div>

                <!-- Название направления -->
                <BaseInput
                    v-model="form.name"
                    label="Название направления"
                    placeholder="Введите название направления"
                    :required="true"
                    :error="form.errors.name"
                    name="name"
                />
            </div>

            <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                <button @click="closeModal"
                    class="px-4 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium">
                    Отмена
                </button>
                <button @click="save" :disabled="form.processing"
                    class="px-5 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-md disabled:opacity-50 flex items-center gap-2">
                    <i v-if="form.processing" class="fas fa-spinner fa-spin"></i>
                    <i v-else class="fas fa-save"></i>
                    {{ form.processing ? 'Сохранение...' : 'Сохранить' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import BaseInput from '../../inputs/BaseInput.vue';

const props = defineProps({
    direction: {
        type: Object,
        default: null
    },
    buttonText: {
        type: String,
        default: 'Создать направление'
    },
    buttonClass: {
        type: String,
        default: 'px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium'
    },
    inline: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['saved']);

const isOpen = ref(false);
const editingDirection = ref(null);
const form = useForm({
    name: '',
    slug: ''
});

const openModal = () => {
    editingDirection.value = props.direction || null;
    if (editingDirection.value) {
        form.name = editingDirection.value.name;
        form.slug = editingDirection.value.slug || '';
    } else {
        form.reset();
    }
    form.clearErrors();
    isOpen.value = true;
};

const closeModal = () => {
    isOpen.value = false;
    editingDirection.value = null;
    form.reset();
};

const save = () => {
    const url = editingDirection.value
        ? route('admin.olympiad-directions.update', editingDirection.value)
        : route('admin.olympiad-directions.store');

    const method = editingDirection.value ? 'patch' : 'post';

    const data = { name: form.name };

    form[method](url, data, {
        preserveScroll: true,
        onSuccess: () => {
            emit('saved');
            closeModal();
        },
        onError: (errors) => {
            console.log('Ошибка:', errors);
        }
    });
};
</script>
