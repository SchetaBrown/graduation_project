<template>
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-folder-open text-indigo-500"></i>
                Документы руководителя
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <DocumentCard v-for="docType in documentTypes" :key="docType.type" :title="docType.title"
                :document="managerDocuments[docType.type]" :can-edit="canEditDocument(docType.type)"
                :is-status-final="isStatusFinal(managerDocuments[docType.type]?.status)"
                @upload="() => $emit('upload-document', docType.type, managerDocuments[docType.type])"
                @status-change="(document, status) => $emit('update-document-status', document, status)" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import DocumentCard from '../cards/EducationManagerDocumentCard.vue';

const props = defineProps({
    education_manager_documents: {
        type: Object,
        default: () => ({ data: [] })
    },
    canEdit: {
        type: Boolean,
        default: true
    }
});

const emit = defineEmits(['upload-document', 'update-document-status']);

const documentTypes = [
    { type: 'manager_application', title: 'Заявка на участие' },
    { type: 'manager_consent', title: 'Согласие на обработку ПД' },
    { type: 'manager_participant_order', title: 'Приказ от учебного заведения' }
];

const managerDocuments = computed(() => {
    const docs = {};
    if (props.education_manager_documents?.data) {
        props.education_manager_documents.data.forEach(doc => {
            docs[doc.document?.type] = doc;
        });
    }
    return docs;
});

const canEditDocument = (type) => {
    return true;
};

const isStatusFinal = (status) => {
    return status === 'approved' || status === 'rejected';
};
</script>
