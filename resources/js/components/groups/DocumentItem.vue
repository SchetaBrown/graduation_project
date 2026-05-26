<template>
    <div class="bg-white rounded-lg p-4 border border-gray-200">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
                <i :class="[document.type === 'consent' ? 'fas fa-file-pdf text-red-500' : 'fas fa-file-alt text-blue-500', 'text-lg']"></i>
                <span class="text-sm font-medium">{{ getTitle(document.type) }}</span>
            </div>
            <a :href="`/storage/${document.path}`" target="_blank" class="text-indigo-500 hover:text-indigo-600">
                <i class="fas fa-download"></i>
            </a>
        </div>
        <div class="flex items-center justify-between mt-2">
            <Status :status="document.status" />
            <div class="flex gap-2">
                <button @click="$emit('approve')" class="px-3 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600">
                    Принять
                </button>
                <button @click="$emit('reject')" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600">
                    Отклонить
                </button>
            </div>
        </div>
        <div v-if="document.reject_reason" class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
            <i class="fas fa-info-circle"></i> {{ document.reject_reason }}
        </div>
    </div>
</template>

<script setup>
import Status from '@/components/other/StatusBadge.vue';

defineProps({
    document: Object,
    getTitle: Function
});

defineEmits(['approve', 'reject']);
</script>
