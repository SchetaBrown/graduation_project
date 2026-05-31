<template>
    <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
        <div class="bg-white rounded-xl max-w-md w-full mx-4 shadow-2xl">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ editing ? 'Редактирование направления' : 'Создание направления' }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ editing ? 'Измените данные направления' : 'Заполните информацию о новом направлении' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-5 space-y-4">
                <!-- Ошибки формы -->
                <div v-if="hasErrors" class="bg-red-50 border border-red-200 rounded-lg p-3">
                    <div class="flex items-start gap-2">
                        <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-red-800 mb-1">Пожалуйста, исправьте следующие ошибки:</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                                <li v-for="(error, key) in form.errors" :key="key">
                                    {{ getErrorMessage(key, error) }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Код направления -->
                <div>
                    <BaseInput v-model="form.code" label="Код направления"
                        placeholder="Введите код (например: 09.03.03)" :required="true" :error="form.errors.code"
                        name="code" />
                </div>

                <!-- Название направления -->
                <div>
                    <BaseInput v-model="form.name" label="Название направления" placeholder="Введите полное название"
                        :required="true" :error="form.errors.name" name="name" />
                </div>
            </div>

            <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                <button @click="close"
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
import { computed } from 'vue';
import BaseInput from '../../inputs/BaseInput.vue';

const props = defineProps({
    show: Boolean,
    editing: Boolean,
    form: {
        type: Object,
        required: true,
        default: () => ({ errors: {} })
    }
});

const emit = defineEmits(['close', 'save']);

const hasErrors = computed(() => {
    return props.form.errors && Object.keys(props.form.errors).length > 0;
});

const getErrorMessage = (key, error) => {
    const fieldNames = {
        code: 'Код направления',
        name: 'Название направления'
    };
    const fieldName = fieldNames[key] || key;

    if (typeof error === 'string') {
        return error;
    }
    if (Array.isArray(error)) {
        return `${fieldName}: ${error.join(', ')}`;
    }
    return `${fieldName}: ${error}`;
};

const close = () => {
    emit('close');
};

const save = () => {
    emit('save');
};
</script>
