<template>
    <div class="mt-5 pt-4 border-t border-gray-100">
        <div class="mb-4 p-3 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-2 mb-3">
                <i class="fas fa-clipboard-list text-gray-400 text-sm"></i>
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Этапы проверки</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="text-sm">
                    <div class="font-medium text-gray-700 mb-2">Проверка руководителя</div>
                    <div v-if="application.education_manager_reviewed_at" class="space-y-1">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-gray-500">Рассмотрена:</span>
                            <span class="text-gray-700">{{ application.education_manager_reviewed_at }}</span>
                        </div>
                        <div v-if="application.education_manager_reject_reason" class="flex items-start gap-2 text-xs">
                            <span class="text-gray-500">Причина отклонения:</span>
                            <span class="text-red-600">{{ application.education_manager_reject_reason }}</span>
                        </div>
                    </div>
                    <div v-else class="text-xs text-gray-400">
                        Ожидает проверки
                    </div>
                </div>

                <div class="text-sm">
                    <div class="font-medium text-gray-700 mb-2">Проверка ответственного</div>
                    <div v-if="application.olympiad_manager_reviewed_at" class="space-y-1">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-gray-500">Рассмотрена:</span>
                            <span class="text-gray-700">{{ application.olympiad_manager_reviewed_at }}</span>
                        </div>
                        <div v-if="application.olympiad_manager_reject_reason" class="flex items-start gap-2 text-xs">
                            <span class="text-gray-500">Причина отклонения:</span>
                            <span class="text-red-600">{{ application.olympiad_manager_reject_reason }}</span>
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
                :document="getDocumentByType('participant_application')" :default-name="'Заявление_на_участие'"
                :is-rejected="!isRejected" @upload="() => openUploadModal('participant_application')"
                @delete="(docId) => deleteDocument(docId, 'participant_application')" />

            <DocumentBlock title="Согласие на обработку" type="participant_consent"
                :document="getDocumentByType('participant_consent')" :default-name="'Согласие_на_обработку'"
                :is-rejected="!isRejected" @upload="() => openUploadModal('participant_consent')"
                @delete="(docId) => deleteDocument(docId, 'participant_consent')" />
        </div>
    </div>
</template>

<script setup>
import DocumentBlock from './DocumentBlock.vue';
import { computed } from 'vue';

const props = defineProps({
    application: Object,
    getDocumentByType: Function,
    openUploadModal: Function,
    deleteDocument: Function
});

const isRejected = computed(() => {
    return props.application?.status === 'rejected';
});
</script>
