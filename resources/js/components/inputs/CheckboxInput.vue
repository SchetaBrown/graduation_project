<template>
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" :checked="modelValue" @change="$emit('update:modelValue', $event.target.checked)"
            class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer" />
        <span v-if="label" class="text-sm text-gray-700">{{ label }}</span>
    </label>
</template>

<script setup>
defineProps({
    modelValue: Boolean,
    label: String
});

defineEmits(['update:modelValue']);
</script>
