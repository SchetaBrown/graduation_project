<template>
    <div class="flex-1 min-w-[200px]">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                {{ title }}
            </span>
            <UploadButton v-if="!isRejected && canUpload" @click="$emit('upload')" />
            <span v-else-if="isRejected" class="text-xs text-gray-400">
                <i class="fas fa-lock"></i> Заблокировано
            </span>
        </div>

        <!-- Образцовый документ (всегда доступен) -->
        <div v-if="sampleDocument" class="mb-2">
            <div class="flex items-center justify-between bg-blue-50 rounded-lg p-2 border border-blue-200">
                <div class="flex items-center gap-2">
                    <i class="fas fa-file-pdf text-blue-500"></i>
                    <span class="text-xs text-gray-600">Образец: {{ sampleDocument.name || title }}</span>
                </div>
                <a :href="`/storage/${sampleDocument.path}`" target="_blank" class="text-blue-500 hover:text-blue-600">
                    <i class="fas fa-download"></i>
                </a>
            </div>
        </div>

        <div v-if="uploadedDocument"
            class="group/doc relative bg-gray-50 rounded-lg border border-gray-200 p-2 hover:border-indigo-200 transition">
            <a :href="`/storage/${uploadedDocument.path}`" target="_blank"
                class="flex items-center gap-2 text-sm text-gray-700 hover:text-indigo-600 truncate">
                <i class="fas fa-file-pdf text-red-400"></i>
                <span class="truncate flex-1">{{ uploadedDocument.name || defaultName }}</span>
                <i
                    class="fas fa-external-link-alt text-gray-400 text-xs opacity-0 group-hover/doc:opacity-100 transition"></i>
            </a>
            <button v-if="!isRejected && canDelete" @click="$emit('delete', uploadedDocument.id)"
                class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover/doc:opacity-100 transition hover:bg-red-600"
                title="Удалить">
                ×
            </button>

            <div class="mt-2">
                <Status :status="documentStatus" size="sm" />
            </div>

            <button v-if="documentStatus === 'rejected' && !isRejected" @click="$emit('upload')"
                class="w-full mt-2 px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-xs hover:bg-indigo-100 transition">
                <i class="fas fa-sync-alt mr-1"></i>
                Заменить документ
            </button>
        </div>

        <!-- Состояние когда нет загруженного документа -->
        <div v-else @click="!isRejected && canUpload && $emit('upload')" :class="[
            'bg-gray-50 rounded-lg border border-dashed border-gray-300 p-2 text-center transition',
            !isRejected && canUpload ? 'cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/20' : 'cursor-not-allowed opacity-60'
        ]">
            <i class="fas fa-file-alt text-gray-300 text-lg mb-1 block"></i>
            <p class="text-xs text-gray-400">Не загружено</p>
            <p v-if="!isRejected && canUpload" class="text-xs text-indigo-400 mt-1">Нажмите для загрузки</p>
            <p v-else-if="isRejected" class="text-xs text-red-400 mt-1">Загрузка недоступна</p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import UploadButton from '@/components/buttons/UploadButton.vue';
import Status from '../../other/StatusBadge.vue';

const props = defineProps({
    title: String,
    type: String,
    sampleDocument: Object,
    uploadedDocument: Object,
    defaultName: String,
    isRejected: {
        type: Boolean,
        default: false
    },
    documentStatus: {
        type: String,
        default: null
    }
});

defineEmits(['upload', 'delete']);

// Можно загружать, если статус не одобрен (approved)
const canUpload = computed(() => {
    return props.documentStatus !== 'approved';
});

// Можно удалять, если статус не одобрен
const canDelete = computed(() => {
    return props.documentStatus !== 'approved';
});
</script>
