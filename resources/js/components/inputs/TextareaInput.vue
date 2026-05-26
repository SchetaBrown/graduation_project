<template>
    <div class="mb-4">
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <div class="relative">
            <i v-if="icon" :class="[icon, 'absolute left-4 top-4 text-gray-400 text-base']"></i>

            <textarea
                :value="modelValue"
                :placeholder="placeholder"
                :rows="rows"
                :disabled="disabled"
                @input="updateValue"
                @blur="$emit('blur')"
                :class="[
                    'w-full border rounded-xl py-2.5 text-gray-800 placeholder:text-gray-400 outline-none transition-all duration-200 resize-none',
                    icon ? 'pl-11' : 'px-4',
                    error
                        ? 'border-red-500 bg-red-50 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                        : 'border-gray-200 bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 hover:border-gray-300',
                    disabled ? 'bg-gray-100 cursor-not-allowed' : ''
                ]"
            ></textarea>
        </div>

        <p v-if="error" class="text-red-500 text-xs mt-1.5">{{ error }}</p>
        <p v-if="helper" class="text-gray-400 text-xs mt-1.5">{{ helper }}</p>
        <p v-if="showCount && maxLength" class="text-gray-400 text-xs mt-1.5 text-right">
            {{ currentLength }}/{{ maxLength }}
        </p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: ''
    },
    label: {
        type: String,
        default: ''
    },
    placeholder: {
        type: String,
        default: ''
    },
    rows: {
        type: [String, Number],
        default: 4
    },
    icon: {
        type: String,
        default: null
    },
    error: {
        type: String,
        default: null
    },
    helper: {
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
    },
    maxLength: {
        type: Number,
        default: null
    },
    showCount: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue', 'blur']);

const currentLength = computed(() => {
    return props.modelValue?.length || 0;
});

const updateValue = (event) => {
    let value = event.target.value;
    if (props.maxLength && value.length > props.maxLength) {
        value = value.slice(0, props.maxLength);
    }
    emit('update:modelValue', value);
};
</script>
