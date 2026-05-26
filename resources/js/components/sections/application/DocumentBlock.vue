<template>
    <div class="flex-1 min-w-[200px]">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                {{ title }}
            </span>
            <UploadButton @click="$emit('upload')" />
        </div>

        <div v-if="document"
            class="group/doc relative bg-gray-50 rounded-lg border border-gray-200 p-2 hover:border-indigo-200 transition">
            <a :href="'/storage/' + document.document.path" target="_blank"
                class="flex items-center gap-2 text-sm text-gray-700 hover:text-indigo-600 truncate">
                <i class="fas fa-file-pdf text-red-400"></i>
                <span class="truncate flex-1">{{ defaultName }}</span>
                <i
                    class="fas fa-external-link-alt text-gray-400 text-xs opacity-0 group-hover/doc:opacity-100 transition"></i>
            </a>
            <button @click="$emit('delete', document.document.id)"
                class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover/doc:opacity-100 transition hover:bg-red-600"
                title="Удалить">
                ×
            </button>
            <span v-if="document.status"
                :class="['mt-1 inline-block px-1.5 py-0.5 text-[10px] rounded-full', statusClass]">
                <Status :status="document.status" />
            </span>
        </div>

        <div v-else @click="$emit('upload')"
            class="bg-gray-50 rounded-lg border border-dashed border-gray-300 p-2 text-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/20 transition">
            <i class="fas fa-file-alt text-gray-300 text-lg mb-1 block"></i>
            <p class="text-xs text-gray-400">Не загружено</p>
            <p class="text-xs text-indigo-400 mt-1">Нажмите для загрузки</p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import UploadButton from '@/components/buttons/UploadButton.vue';
import Status from '../../other/StatusBadge.vue'

const props = defineProps({
    title: String,
    type: String,
    document: Object,
    defaultName: String
});

defineEmits(['upload', 'delete']);

const statusMap = {
    'pending': { text: 'На проверке', class: 'bg-yellow-100 text-yellow-700' },
    'approved': { text: 'Одобрен', class: 'bg-green-100 text-green-700' },
    'rejected': { text: 'Отклонен', class: 'bg-red-100 text-red-700' }
};

const statusText = computed(() => {
    if (!props.document?.status) return null;
    return statusMap[props.document.status]?.text || props.document.status;
});

const statusClass = computed(() => {
    if (!props.document?.status) return '';
    return statusMap[props.document.status]?.class || 'bg-gray-100 text-gray-600';
});
</script>
