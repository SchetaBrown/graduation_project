<template>
    <div class="w-full">
        <label v-if="label" :for="id" class="block text-sm font-medium text-gray-700 mb-1">
            {{ label }}
        </label>
        <select :id="id" :value="modelValue" @change="$emit('update:modelValue', $event.target.value)"
            :class="['w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500 transition', selectClass]">
            <option v-for="option in options" :key="option.value" :value="option.value">
                {{ option.label }}
            </option>
        </select>
        <p v-if="error" class="mt-1 text-sm text-red-600">{{ error }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: [String, Number],
    label: String,
    id: String,
    options: {
        type: Array,
        default: () => []
    },
    error: String
});

defineEmits(['update:modelValue']);

const selectClass = computed(() => ({
    'border-gray-300': !props.error,
    'border-red-500': props.error
}));
</script>
