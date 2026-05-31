<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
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
    },
    disabled: {
        type: Boolean,
        default: false
    },
    name: {
        type: String,
        default: ''
    },
    dataCy: {
        type: String,
        default: ''
    }
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const searchQuery = ref('');
const selectRef = ref(null);
const displayValue = ref('');
const localError = ref(props.error);

watch(() => props.error, (newError) => {
    localError.value = newError;
});

const updateDisplayValue = () => {
    const selected = props.options.find(opt => opt[props.optionValue] === props.modelValue);
    displayValue.value = selected ? selected[props.optionLabel] : '';
};

watch(() => props.modelValue, updateDisplayValue);
watch(() => props.options, updateDisplayValue, { deep: true });

onMounted(() => {
    updateDisplayValue();
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleKeydown);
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
    if (props.disabled) return;
    emit('update:modelValue', value);
    // Сбрасываем ошибку при выборе значения
    if (localError.value) {
        localError.value = null;
    }
    isOpen.value = false;
    searchQuery.value = '';
};

const toggleDropdown = () => {
    if (props.disabled) return;
    isOpen.value = !isOpen.value;
    if (isOpen.value && props.searchable) {
        setTimeout(() => {
            const input = selectRef.value?.querySelector('.search-input input');
            input?.focus();
        }, 100);
    }
};

const handleClickOutside = (event) => {
    if (selectRef.value && !selectRef.value.contains(event.target)) {
        isOpen.value = false;
        searchQuery.value = '';
    }
};

const handleKeydown = (event) => {
    if (event.key === 'Enter' && !isOpen.value && !props.disabled) {
        toggleDropdown();
    } else if (event.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
        searchQuery.value = '';
    }
};
</script>

<template>
    <div ref="selectRef" class="relative w-full" :data-cy="dataCy" :data-cy-name="name">
        <!-- Лейбл -->
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <!-- Контейнер для кнопки и стрелки -->
        <div class="relative">
            <!-- Кнопка выбора -->
            <button type="button" @click="toggleDropdown" :disabled="disabled" :class="[
                'w-full border rounded-xl py-2.5 px-4 text-left outline-none transition-all duration-200',
                localError
                    ? 'border-red-500 bg-red-50 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                    : 'border-gray-200 bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 hover:border-gray-300',
                disabled ? 'bg-gray-100 cursor-not-allowed opacity-50' : 'cursor-pointer'
            ]">
                <span :class="[
                    'block truncate',
                    displayValue ? 'text-gray-800' : 'text-gray-400'
                ]">
                    {{ displayValue || placeholder }}
                </span>
            </button>

            <!-- Стрелка -->
            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 transition-transform duration-200"
                    :class="{ 'rotate-180': isOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <!-- Выпадающий список -->
        <div v-if="isOpen && !disabled"
            class="absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden"
            :data-cy="dataCy ? `${dataCy}-dropdown` : ''">

            <div v-if="searchable" class="p-2 border-b border-gray-100 search-input">
                <BaseInput v-model="searchQuery" type="text" placeholder="Поиск..." icon="fas fa-search" @click.stop />
            </div>

            <div class="max-h-60 overflow-y-auto">
                <div v-for="option in filteredOptions" :key="option[optionValue]"
                    @click="selectOption(option[optionValue])"
                    class="px-4 py-2 hover:bg-indigo-50 cursor-pointer transition text-sm"
                    :class="{ 'bg-indigo-50 text-indigo-600': option[optionValue] === modelValue }"
                    :data-cy-option="option[optionValue]">
                    {{ option[optionLabel] }}
                </div>
                <div v-if="filteredOptions.length === 0" class="px-4 py-3 text-center text-gray-500 text-sm">
                    Ничего не найдено
                </div>
            </div>
        </div>

        <!-- Ошибка -->
        <p v-if="localError" class="text-red-500 text-xs mt-1.5">{{ localError }}</p>
    </div>
</template>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}
</style>
