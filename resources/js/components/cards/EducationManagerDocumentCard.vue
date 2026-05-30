<template>
    <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700">{{ title }}</span>
            <a v-if="document?.document" :href="`/storage/${document.document.path}`" target="_blank"
                class="text-indigo-500 hover:text-indigo-600">
                <i class="fas fa-download"></i>
            </a>
        </div>

        <div v-if="document?.document" class="text-xs text-gray-500 mb-2 truncate">
            {{ document.document.name || 'Документ загружен' }}
        </div>
        <div v-else class="text-xs text-gray-400 mb-2">
            Документ не загружен
        </div>

        <div class="flex items-center justify-between mt-2">
            <Status v-if="document?.status" :status="document.status" />
        </div>

        <button @click="$emit('upload')" :disabled="!canEdit"
            class="w-full mt-2 px-2 py-1 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-xs font-medium disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="fas fa-upload mr-1"></i>
            {{ document?.document ? 'Заменить' : 'Загрузить' }}
        </button>

        <div v-if="document?.olympiad_manager_reviewed_at" class="mt-2 text-xs text-gray-400">
            Проверено: {{ formatDate(document.olympiad_manager_reviewed_at) }}
        </div>

        <div v-if="document?.olympiad_manager_reject_reason" class="mt-2 p-1.5 bg-red-50 rounded text-xs text-red-600">
            {{ document.olympiad_manager_reject_reason }}
        </div>
    </div>
</template>

<script setup>
import Status from '../other/StatusBadge.vue';

const props = defineProps({
    title: String,
    document: Object,
    canEdit: {
        type: Boolean,
        default: true
    }
});

defineEmits(['upload', 'status-change']);

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>
