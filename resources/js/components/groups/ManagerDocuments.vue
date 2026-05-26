<template>
    <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i class="fas fa-folder-open text-indigo-500"></i>
            Документы руководителя
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <DocumentItem
                v-if="group.consent_document"
                :document="group.consent_document"
                :get-title="getDocumentTitle"
            />
            <DocumentItem
                v-if="group.application_document"
                :document="group.application_document"
                :get-title="getDocumentTitle"
            />
        </div>
    </div>
</template>

<script setup>
import DocumentItem from './DocumentItem.vue';

defineProps({
    group: Object,
    getDocumentTitle: Function
});
</script>
