<template>
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i class="fas fa-folder-open text-indigo-500"></i>
            Документы руководителя
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div v-for="doc in managerDocumentsList" :key="doc.type"
                class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700">{{ getDocumentTitle(doc.type) }}</span>
                    <a v-if="doc.updated_document" :href="`/storage/${doc.updated_document.path}`" target="_blank"
                        class="text-indigo-500 hover:text-indigo-600">
                        <i class="fas fa-download"></i>
                    </a>
                </div>

                <!-- Образец -->
                <div v-if="doc.sample_document" class="mb-2">
                    <div class="flex items-center justify-between bg-blue-50 rounded p-1.5">
                        <span class="text-xs text-gray-600">Образец</span>
                        <a :href="`/storage/${doc.sample_document.path}`" target="_blank" class="text-blue-500 text-xs">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>

                <!-- Загруженный документ -->
                <div v-if="doc.updated_document" class="mt-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 truncate max-w-[120px]">{{ doc.updated_document.name
                            }}</span>
                        <Status :status="doc.status" size="sm" />
                    </div>
                    <button v-if="doc.status === 'rejected'" @click="$emit('upload-document', doc.sample_document.type, doc)"
                        class="w-full mt-2 px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-xs hover:bg-indigo-100 transition">
                        <i class="fas fa-sync-alt mr-1"></i> Заменить
                    </button>
                </div>


                <!-- Нет загруженного документа -->
                <div v-else @click="$emit('upload-document', doc.sample_document.type, doc)"
                    class="mt-2 p-2 bg-gray-100 rounded text-center text-xs cursor-pointer hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <i class="fas fa-upload mr-1"></i> Загрузить
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import Status from '../other/StatusBadge.vue';

const props = defineProps({
    education_manager_documents: {
        type: Object,
        default: () => ({ data: [] })
    }
});

const emit = defineEmits(['upload-document']);

const managerDocumentsList = computed(() => {
    if (props.education_manager_documents?.data) {
        return props.education_manager_documents.data;
    }
    return [];
});

const getDocumentTitle = (type) => {
    const titles = {
        'manager_application': 'Заявка на участие',
        'manager_consent': 'Согласие на обработку ПД',
        'manager_participant_order': 'Приказ от учебного заведения'
    };
    return titles[type] || type;
};
</script>
