<template>
    <button :type="type" :disabled="disabled" @click="$emit('click')"
        :class="['bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed', sizeClass, className]">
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
    size: {
        type: String,
        default: 'md'
    },
    disabled: Boolean,
    className: String
});

defineEmits(['click']);

const sizeClass = computed(() => {
    const sizes = {
        sm: 'px-3 py-1.5 text-sm',
        md: 'px-4 py-2 text-sm',
        lg: 'px-5 py-2.5 text-base'
    };
    return sizes[props.size] || sizes.md;
});
</script>
