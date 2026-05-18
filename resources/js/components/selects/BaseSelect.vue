<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import BaseInput from '../inputs/BaseInput.vue';

const props = defineProps({
    modelValue: {
        type: [String, Number, null],
        default: null
    },
    options: {
        type: Array,
        default: () => []
    },
    optionLabel: {
        type: String,
        default: 'name'
    },
    optionValue: {
        type: String,
        default: 'id'
    },
    placeholder: {
        type: String,
        default: 'Выберите из списка'
    },
    label: {
        type: String,
        default: ''
    },
    error: {
        type: String,
        default: null
    },
    searchable: {
        type: Boolean,
        default: true
    },
    required: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue']);
const isOpen = ref(false);
const searchQuery = ref('');
const selectRef = ref(null);

const displayValue = ref('');

const updateDisplayValue = () => {
    const selected = props.options.find(opt => opt[props.optionValue] === props.modelValue);
    displayValue.value = selected ? selected[props.optionLabel] : '';
};

import { watch } from 'vue';
watch(() => props.modelValue, () => updateDisplayValue());
watch(() => props.options, () => updateDisplayValue(), { deep: true });

// Инициализируем при монтировании
onMounted(() => {
    updateDisplayValue();
});

const filteredOptions = computed(() => {
    if (!props.searchable || !searchQuery.value) {
        return props.options;
    }
    return props.options.filter(option =>
        option[props.optionLabel].toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});

const selectOption = (value) => {
    emit('update:modelValue', value);
    isOpen.value = false;
    searchQuery.value = '';
};

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value && props.searchable) {
        setTimeout(() => {
            const input = selectRef.value?.querySelector('input');
            input?.focus();
        }, 100);
    }
};

// Закрытие при клике вне
const handleClickOutside = (event) => {
    if (selectRef.value && !selectRef.value.contains(event.target)) {
        isOpen.value = false;
        searchQuery.value = '';
    }
};

// Обработка клавиш
const handleKeydown = (event) => {
    if (event.key === 'Enter' && !isOpen.value) {
        toggleDropdown();
    } else if (event.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
        searchQuery.value = '';
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <div ref="selectRef" class="relative">
        <!-- Используем BaseInput с displayValue -->
        <BaseInput v-model="displayValue" :label="label" :placeholder="placeholder" :error="error" :required="required"
            readonly @click="toggleDropdown" @keydown.enter="toggleDropdown" class="cursor-pointer" />

        <!-- Кастомная стрелка поверх иконки -->
        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
            <i :class="[
                'fas fa-chevron-down text-gray-400 text-xs transition',
                isOpen && 'rotate-180'
            ]"></i>
        </div>

        <!-- Выпадающий список -->
        <div v-if="isOpen"
            class="absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
            <!-- Поиск -->
            <div v-if="searchable" class="p-2 border-b border-gray-100">
                <BaseInput v-model="searchQuery" type="text" placeholder="Поиск..." icon="fas fa-search" @click.stop />
            </div>

            <!-- Опции -->
            <div class="max-h-60 overflow-y-auto">
                <div v-for="option in filteredOptions" :key="option[optionValue]"
                    @click="selectOption(option[optionValue])"
                    class="px-4 py-2 hover:bg-indigo-50 cursor-pointer transition text-sm"
                    :class="{ 'bg-indigo-50 text-indigo-600': option[optionValue] === modelValue }">
                    {{ option[optionLabel] }}
                </div>
                <div v-if="filteredOptions.length === 0" class="px-4 py-3 text-center text-gray-500 text-sm">
                    Ничего не найдено
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}

/* Убираем курсор text у инпута, так как он readonly */
:deep(input) {
    cursor: pointer;
}
</style>
