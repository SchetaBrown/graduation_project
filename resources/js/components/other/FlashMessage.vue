<script setup>
import { useFlashMessage } from '../../composables/useFlashMessage.js';
import { computed } from 'vue';

const { message, type, hideFlash } = useFlashMessage();

const iconClass = computed(() => {
    switch (type.value) {
        case 'success':
            return 'fas fa-check-circle';
        case 'error':
            return 'fas fa-xmark-circle';
        case 'warning':
            return 'fas fa-circle-exclamation';
        case 'info':
        default:
            return 'fas fa-circle-info';
    }
});

const bgClass = computed(() => {
    switch (type.value) {
        case 'success':
            return 'bg-white border-l-4 border-l-green-500 shadow-lg';
        case 'error':
            return 'bg-white border-l-4 border-l-red-500 shadow-lg';
        case 'warning':
            return 'bg-white border-l-4 border-l-yellow-500 shadow-lg';
        case 'info':
        default:
            return 'bg-white border-l-4 border-l-blue-500 shadow-lg';
    }
});

const textClass = computed(() => {
    switch (type.value) {
        case 'success':
            return 'text-green-700';
        case 'error':
            return 'text-red-700';
        case 'warning':
            return 'text-yellow-700';
        case 'info':
        default:
            return 'text-blue-700';
    }
});

const iconColorClass = computed(() => {
    switch (type.value) {
        case 'success':
            return 'text-green-500';
        case 'error':
            return 'text-red-500';
        case 'warning':
            return 'text-yellow-500';
        case 'info':
        default:
            return 'text-blue-500';
    }
});
</script>

<template>
    <div v-if="message" class="fixed top-24 right-6 z-50 animate-slide-in-right">
        <div :class="[bgClass, 'rounded-lg py-3 pl-4 pr-3 min-w-[320px] max-w-md']">
            <div class="flex items-center gap-3">
                <i :class="[iconClass, iconColorClass, 'text-xl']"></i>
                <p :class="[textClass, 'text-sm font-medium flex-1']">{{ message }}</p>
                <button @click="hideFlash" class="text-gray-400 hover:text-gray-600 transition ml-2">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }

    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in-right {
    animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
</style>
