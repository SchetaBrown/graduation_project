<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
            <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ title }}</h3>
                        <p class="text-sm text-gray-500">{{ subtitle }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Причина отклонения</label>
                        <textarea v-model="reason" rows="4"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none resize-none"
                            placeholder="Введите причину отклонения..."></textarea>
                        <p class="text-xs text-gray-400 mt-1">Участник получит уведомление с указанной причиной</p>
                    </div>
                </div>

                <div class="flex gap-3 justify-end mt-6">
                    <button @click="close"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium text-sm">
                        Отмена
                    </button>
                    <button @click="confirm" :disabled="!reason.trim()"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        Отклонить
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    show: Boolean,
    title: {
        type: String,
        default: 'Отклонение'
    },
    subtitle: {
        type: String,
        default: 'Укажите причину отклонения'
    }
});

const emit = defineEmits(['close', 'confirm']);

const reason = ref('');

watch(() => props.show, (newVal) => {
    if (!newVal) {
        reason.value = '';
    }
});

const close = () => {
    emit('close');
};

const confirm = () => {
    if (reason.value.trim()) {
        emit('confirm', reason.value);
        close();
    }
};
</script>
