<!-- components/buttons/SecondaryButton.vue -->
<template>
    <button :type="type" :disabled="disabled" @click="$emit('click')"
        class="px-3 py-1.5 text-sm font-medium rounded-lg transition-all duration-200" :class="[
            isActive
                ? activeClass
                : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 hover:border-gray-400',
            disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'
        ]">
        <slot />
    </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button'
    },
    disabled: Boolean,
    isActive: {
        type: Boolean,
        default: false
    },
    activeClass: {
        type: String,
        default: 'bg-blue-600 text-white border-blue-600 hover:bg-blue-700'
    }
});

defineEmits(['click']);
</script>
