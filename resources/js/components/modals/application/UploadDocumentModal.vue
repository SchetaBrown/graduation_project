<template>
    <Teleport to="body">
        <div v-if="show"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 transition-all"
            @click.self="close">
            <div class="bg-white rounded-2xl max-w-md w-full mx-4 shadow-2xl">
                <div class="p-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cloud-upload-alt text-indigo-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ title }}</h3>
                            <p class="text-sm text-gray-500">{{ olympiadName }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div v-if="hasErrors" class="bg-red-50 border border-red-200 rounded-lg p-3">
                        <p v-for="(error, key) in errors" :key="key" class="text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ error }}
                        </p>
                    </div>

                    <div>
                        <label
                            :class="['flex flex-col items-center justify-center w-full py-8 px-4 border-2 border-dashed rounded-xl cursor-pointer transition-all', fileInputClass]">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                <i
                                    class="fas fa-cloud-upload-alt text-2xl text-gray-400 group-hover:text-indigo-500 transition"></i>
                            </div>
                            <span class="text-base font-medium text-gray-600 hover:text-indigo-600 transition">
                                {{ fileName || 'Нажмите для выбора файла' }}
                            </span>
                            <span class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, JPG, PNG (до 10MB)</span>
                            <input type="file" @change="onFileChange" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                class="hidden" />
                        </label>
                        <p v-if="errorFile" class="text-xs text-red-500 mt-1 ml-1">{{ errorFile }}</p>
                    </div>

                    <div class="text-xs text-gray-400 flex items-center gap-2 justify-center">
                        <i class="fas fa-info-circle"></i>
                        <span>Допустимые форматы: PDF, DOC, DOCX, JPG, PNG. Максимальный размер: 10MB</span>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                    <button @click="close"
                        class="px-4 py-2 text-sm border border-gray-200 rounded-xl hover:bg-gray-50 transition-all font-medium">
                        Отмена
                    </button>
                    <button @click="upload" :disabled="processing"
                        class="px-5 py-2 text-sm bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-medium shadow-md disabled:opacity-50 flex items-center gap-2">
                        <i v-if="processing" class="fas fa-spinner fa-spin"></i>
                        <i v-else class="fas fa-upload"></i>
                        {{ processing ? 'Загрузка...' : 'Загрузить' }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    show: Boolean,
    title: String,
    olympiadName: String,
    file: Object,
    errors: Object,
    processing: Boolean
});

const emit = defineEmits(['close', 'file-change', 'upload']);

const fileName = computed(() => props.file?.name);
const hasErrors = computed(() => Object.keys(props.errors || {}).length > 0);
const errorFile = computed(() => props.errors?.file);
const fileInputClass = computed(() => ({
    'border-red-300 bg-red-50/20': errorFile.value,
    'border-gray-300 hover:border-indigo-400 hover:bg-indigo-50/20': !errorFile.value
}));

const onFileChange = (event) => {
    emit('file-change', event);
};

const close = () => {
    emit('close');
};

const upload = () => {
    emit('upload');
};
</script>
