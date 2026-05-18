<script setup>
defineProps({
    type: {
        type: String,
        default: 'button'
    },
    variant: {
        type: String,
        default: 'primary'
    },
    loading: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['click']);

const variantClasses = {
    primary: 'bg-gradient-to-r from-indigo-600 to-indigo-700 text-white hover:from-indigo-700 hover:to-indigo-800 shadow-md',
    secondary: 'bg-gray-100 text-gray-700 hover:bg-gray-200',
    outline: 'border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-50'
};
</script>

<template>
    <button :type="type" :disabled="disabled || loading" @click="emit('click')" :class="[
        variantClasses[variant],
        'w-full py-2.5 rounded-xl font-semibold transition disabled:opacity-50 disabled:cursor-not-allowed'
    ]">
        <i v-if="loading" class="fas fa-spinner fa-spin mr-2"></i>
        <i v-else-if="variant === 'primary' && !loading" class="fas fa-sign-in-alt mr-2"></i>
        <slot />
    </button>
</template>
