<template>
    <div v-if="documents?.length > 0" class="space-y-2">
        <p class="text-xs font-medium text-gray-500">Документы:</p>
        <div class="flex flex-wrap gap-3">
            <div v-for="doc in documents" :key="doc.id"
                class="bg-white rounded-lg p-3 border border-gray-200 min-w-[240px] flex-1">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2 flex-1">
                        <i class="fas fa-file-pdf text-red-500"></i>
                        <span class="text-sm font-medium truncate">{{ getTitle(doc.document?.type) }}</span>
                    </div>
                    <a :href="`/storage/${doc.document?.path}`" target="_blank"
                        class="text-indigo-500 hover:text-indigo-600 ml-2">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                <Status :status="doc.olympiad_manager_status" />
                <div class="flex justify-end gap-2 mt-2">
                    <button @click="$emit('approve-doc', doc)"
                        class="flex-1 px-3 py-1.5 bg-green-500 text-white rounded text-sm hover:bg-green-600">
                        Принять
                    </button>
                    <button @click="$emit('reject-doc', doc)"
                        class="flex-1 px-3 py-1.5 bg-red-500 text-white rounded text-sm hover:bg-red-600">
                        Отклонить
                    </button>
                </div>
                <div v-if="doc.olympiad_manager_reject_reason" class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                    <i class="fas fa-info-circle"></i> {{ doc.olympiad_manager_reject_reason }}
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import Status from '@/components/other/StatusBadge.vue';

defineProps({
    documents: Array,
    getTitle: Function
});

defineEmits(['approve-doc', 'reject-doc']);
</script>
