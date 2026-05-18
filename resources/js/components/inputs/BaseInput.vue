<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number],
        default: ''
    },
    label: {
        type: String,
        default: ''
    },
    type: {
        type: String,
        default: 'text'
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
    }
});

const emit = defineEmits(['update:modelValue']);

const localError = ref(props.error);

watch(() => props.error, (newError) => {
    localError.value = newError;
});

const updateValue = (event) => {
    const newValue = event.target.value;
    emit('update:modelValue', newValue);

    // Если есть ошибка - очищаем её при вводе
    if (localError.value) {
        localError.value = null;
    }
};
</script>

<template>
    <div class="mb-4">
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <div class="relative">
            <i v-if="icon" :class="[icon, 'absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base']"></i>

            <input :type="type" :value="modelValue" :placeholder="placeholder" @input="updateValue" :class="[
                'w-full border rounded-xl py-2.5 text-gray-800 placeholder:text-gray-400 outline-none transition-all duration-200',
                icon ? 'pl-11' : 'px-4',
                localError
                    ? 'border-red-500 bg-red-50 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                    : 'border-gray-200 bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 hover:border-gray-300'
            ]">
        </div>

        <p v-if="localError" class="text-red-500 text-xs mt-1.5">
            {{ localError }}
        </p>
    </div>
</template>
