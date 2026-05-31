<template>
    <div class="mt-5 pt-4 border-t border-gray-100">
        <!-- Этапы проверки -->
        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-2 mb-3">
                <i class="fas fa-clipboard-list text-gray-400 text-sm"></i>
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Этапы проверки</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="text-sm">
                    <div class="font-medium text-gray-700 mb-2">Проверка руководителя</div>
                    <div v-if="application.education_manager_review?.reviewed_at" class="space-y-1">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-gray-500">Рассмотрена:</span>
                            <span class="text-gray-700">{{ formatDate(application.education_manager_review?.reviewed_at)
                                }}</span>
                        </div>
                        <div v-if="application.education_manager_review?.reject_reason"
                            class="flex items-start gap-2 text-xs">
                            <span class="text-gray-500">Причина отклонения:</span>
                            <span class="text-red-600">{{ application.education_manager_review?.reject_reason }}</span>
                        </div>
                        <div v-else-if="application.education_manager_review?.approved" class="text-xs text-green-600">
                            Одобрено
                        </div>
                    </div>
                    <div v-else class="text-xs text-gray-400">
                        Ожидает проверки
                    </div>
                </div>

                <div class="text-sm">
                    <div class="font-medium text-gray-700 mb-2">Проверка ответственного</div>
                    <div v-if="application.olympiad_manager_review?.reviewed_at" class="space-y-1">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-gray-500">Рассмотрена:</span>
                            <span class="text-gray-700">{{ formatDate(application.olympiad_manager_review?.reviewed_at)
                                }}</span>
                        </div>
                        <div v-if="application.olympiad_manager_review?.reject_reason"
                            class="flex items-start gap-2 text-xs">
                            <span class="text-gray-500">Причина отклонения:</span>
                            <span class="text-red-600">{{ application.olympiad_manager_review?.reject_reason }}</span>
                        </div>
                        <div v-else-if="application.olympiad_manager_review?.approved" class="text-xs text-green-600">
                            Одобрено
                        </div>
                    </div>
                    <div v-else class="text-xs text-gray-400">
                        Ожидает проверки
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-4">
            <DocumentBlock title="Заявление на участие" type="participant_application"
                :sample-document="sampleApplicationDocument"
                :uploaded-document="getUploadedDocumentByType('participant_application')"
                :default-name="'Заявление_на_участие'" :is-rejected="isRejected"
                :document-status="getDocumentStatus('participant_application')"
                @upload="() => openUploadModal('participant_application')"
                @delete="(docId) => deleteDocument(docId, 'participant_application')" />

            <DocumentBlock title="Согласие на обработку" type="participant_consent"
                :sample-document="sampleConsentDocument"
                :uploaded-document="getUploadedDocumentByType('participant_consent')"
                :default-name="'Согласие_на_обработку'" :is-rejected="isRejected"
                :document-status="getDocumentStatus('participant_consent')"
                @upload="() => openUploadModal('participant_consent')"
                @delete="(docId) => deleteDocument(docId, 'participant_consent')" />
        </div>
    </div>
</template>

<script setup>
import DocumentBlock from './DocumentBlock.vue';
import { computed } from 'vue';

const props = defineProps({
    application: Object,
    openUploadModal: Function,
    deleteDocument: Function
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleString('ru-RU');
};

const isRejected = computed(() => {
    return props.application?.status === 'rejected';
});

const sampleApplicationDocument = computed(() => {
    return props.application.documents?.find(doc => doc.sample_document?.type === 'participant_application')?.sample_document;
});

const sampleConsentDocument = computed(() => {
    return props.application.documents?.find(doc => doc.sample_document?.type === 'participant_consent')?.sample_document;
});

const getUploadedDocumentByType = (type) => {
    const doc = props.application.documents?.find(d => d.sample_document?.type === type);
    if (doc?.updated_document) return doc.updated_document;
    return null;
};

// Получаем статус документа из application.documents
const getDocumentStatus = (type) => {
    const doc = props.application.documents?.find(d => d.sample_document?.type === type);
    return doc?.status || null;
};
</script>
