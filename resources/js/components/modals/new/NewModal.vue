<template>
    <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
        <div class="bg-white rounded-xl max-w-lg w-full mx-4 shadow-2xl">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-newspaper text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ editing ? 'Редактирование новости' : 'Создание новости' }}
                        </h3>
                        <p class="text-sm text-gray-500">{{ olympiadName }}</p>
                    </div>
                </div>
            </div>

            <div class="p-5 space-y-4">

                <div>
                    <Input label="Заголовок" v-model="formData.title" placeholder="Введите заголовок новости"
                        :error="errors.title" required />
                </div>

                <Textarea v-model="formData.description" label="Описание" placeholder="Введите текст новости..."
                    :rows="5" :required="true" :error="errors.description" :max-length="500" :show-count="true" />
            </div>

            <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                <button @click="close"
                    class="px-4 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium cursor-pointer">
                    Отмена
                </button>
                <button @click="save" :disabled="processing"
                    class="px-5 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-md disabled:opacity-50 flex items-center gap-2 cursor-pointer">
                    <i v-if="processing" class="fas fa-spinner fa-spin"></i>
                    <i v-else class="fas fa-save"></i>
                    {{ processing ? 'Сохранение...' : 'Сохранить' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import Input from '../../inputs/BaseInput.vue'
import Textarea from '../../inputs/TextareaInput.vue'

const props = defineProps({
    show: Boolean,
    editing: Boolean,
    olympiadName: String,
    formData: Object,
    errors: Object,
    processing: Boolean
});

const emit = defineEmits(['close', 'save']);

const close = () => {
    emit('close');
};

const save = () => {
    emit('save');
};
</script>
