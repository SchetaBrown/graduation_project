<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
            <div class="bg-white rounded-xl max-w-md w-full mx-4 shadow-2xl">
                <div class="p-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div :class="['w-10 h-10 rounded-xl flex items-center justify-center', iconClass]">
                            <i :class="[icon, 'text-lg']"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ title }}</h3>
                            <p class="text-sm text-gray-500">{{ message }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 flex gap-3 justify-end">
                    <button @click="close"
                        class="px-4 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium">
                        {{ cancelText }}
                    </button>
                    <button @click="confirm"
                        :class="['px-4 py-2 text-sm rounded-lg transition font-medium shadow-sm', confirmClass]">
                        {{ confirmText }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    show: Boolean,
    title: {
        type: String,
        default: 'Подтверждение'
    },
    message: {
        type: String,
        default: 'Вы уверены, что хотите продолжить?'
    },
    type: {
        type: String,
        default: 'info'
    },
    confirmText: {
        type: String,
        default: 'Продолжить'
    },
    cancelText: {
        type: String,
        default: 'Отмена'
    }
});

const emit = defineEmits(['close', 'confirm']);

const iconMap = {
    info: { icon: 'fas fa-info-circle', class: 'bg-blue-100 text-blue-600' },
    warning: { icon: 'fas fa-exclamation-triangle', class: 'bg-yellow-100 text-yellow-600' },
    danger: { icon: 'fas fa-times-circle', class: 'bg-red-100 text-red-600' },
    success: { icon: 'fas fa-check-circle', class: 'bg-green-100 text-green-600' }
};

const confirmClassMap = {
    info: 'bg-blue-600 text-white hover:bg-blue-700',
    warning: 'bg-yellow-600 text-white hover:bg-yellow-700',
    danger: 'bg-red-600 text-white hover:bg-red-700',
    success: 'bg-green-600 text-white hover:bg-green-700'
};

const iconClass = computed(() => iconMap[props.type]?.class || iconMap.info.class);
const icon = computed(() => iconMap[props.type]?.icon || iconMap.info.icon);
const confirmClass = computed(() => confirmClassMap[props.type] || confirmClassMap.info);

const close = () => {
    emit('close');
};

const confirm = () => {
    emit('confirm');
    emit('close');
};
</script>
