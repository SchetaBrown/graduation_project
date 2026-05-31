<!-- resources/js/inputs/BaseInput.vue -->
<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: { type: [String, Number], default: '' },
    label: { type: String, default: '' },
    type: { type: String, default: 'text' },
    placeholder: { type: String, default: '' },
    icon: { type: String, default: null },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
    name: { type: String, default: '' },
    dataCy: { type: String, default: '' }
});

const emit = defineEmits(['update:modelValue']);
const localError = ref(props.error);

watch(() => props.error, (newError) => { localError.value = newError; });

const updateValue = (event) => {
    emit('update:modelValue', event.target.value);
    if (localError.value) localError.value = null;
};
</script>

<template>
    <div>
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <div class="relative">
            <i v-if="icon" :class="[icon, 'absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base']"></i>

            <!-- 👇 ДОБАВЛЯЕМ :name и :data-cy -->
            <input :type="type" :value="modelValue" :placeholder="placeholder" @input="updateValue" :name="name"
                :data-cy="dataCy" :class="[
                    'w-full border rounded-xl py-2.5 text-gray-800 placeholder:text-gray-400 outline-none transition-all duration-200',
                    icon ? 'pl-11' : 'px-4',
                    localError
                        ? 'border-red-500 bg-red-50 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                        : 'border-gray-200 bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 hover:border-gray-300'
                ]">
        </div>

        <p v-if="localError" class="text-red-500 text-xs mt-1.5">{{ localError }}</p>
    </div>
</template>
