<template>
    <div class="w-full">
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <div class="relative">
            <i v-if="icon" :class="[icon, 'absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base']"></i>

            <select :id="id" :value="modelValue" @change="updateValue" :disabled="disabled" :class="[
                'w-full border rounded-xl py-2.5 text-gray-800 outline-none transition-all duration-200 appearance-none cursor-pointer',
                icon ? 'pl-11' : 'px-4',
                disabled ? 'bg-gray-100 cursor-not-allowed opacity-50' : 'bg-white hover:border-gray-300',
                showError ? 'border-red-500 bg-red-50' : 'border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100'
            ]">
                <option v-if="placeholder" value="" class="text-gray-400">{{ placeholder }}</option>
                <option v-for="option in options" :key="option.value" :value="option.value">
                    {{ option.label }}
                </option>
            </select>

            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 transition-transform duration-200"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <p v-if="error" class="text-red-500 text-xs mt-1.5">{{ error }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    label: {
        type: String,
        default: ''
    },
    id: {
        type: String,
        default: ''
    },
    options: {
        type: Array,
        default: () => []
    },
    placeholder: {
        type: String,
        default: ''
    },
    icon: {
        type: String,
        default: null
    },
    error: {
        type: String,
        default: null
    },
    required: {
        type: Boolean,
        default: false
    },
    disabled: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue']);

const showError = computed(() => props.error);

const updateValue = (event) => {
    const newValue = event.target.value;
    emit('update:modelValue', newValue);
};
</script>
