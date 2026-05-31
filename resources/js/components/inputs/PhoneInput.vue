<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, default: '' },
    placeholder: { type: String, default: '+7 (___) ___-__-__' },
    icon: { type: String, default: 'fas fa-phone' },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
    name: { type: String, default: 'phone' },
    dataCy: { type: String, default: '' }
});

const emit = defineEmits(['update:modelValue']);
const localError = ref(props.error);
const inputRef = ref(null);

watch(() => props.error, (newError) => { localError.value = newError; });

// Применение маски для телефона
const applyPhoneMask = (value) => {
    // Удаляем все нецифровые символы
    let digits = value.replace(/\D/g, '');

    // Если первая цифра 8, заменяем на 7
    if (digits.length > 0 && digits[0] === '8') {
        digits = '7' + digits.slice(1);
    }

    // Ограничиваем 11 цифрами
    const limitedDigits = digits.slice(0, 11);

    if (limitedDigits.length === 0) return '';

    let result = '+7';

    if (limitedDigits.length >= 2) {
        result += ` (${limitedDigits.slice(1, 2)}`;
    }
    if (limitedDigits.length >= 3) {
        result += limitedDigits.slice(2, 3);
    }
    if (limitedDigits.length >= 4) {
        result += limitedDigits.slice(3, 4);
    }
    if (limitedDigits.length >= 5) {
        result += `) ${limitedDigits.slice(4, 5)}`;
    }
    if (limitedDigits.length >= 6) {
        result += limitedDigits.slice(5, 6);
    }
    if (limitedDigits.length >= 7) {
        result += limitedDigits.slice(6, 7);
    }
    if (limitedDigits.length >= 8) {
        result += `-${limitedDigits.slice(7, 8)}`;
    }
    if (limitedDigits.length >= 9) {
        result += limitedDigits.slice(8, 9);
    }
    if (limitedDigits.length >= 10) {
        result += `-${limitedDigits.slice(9, 10)}`;
    }
    if (limitedDigits.length >= 11) {
        result += limitedDigits.slice(10, 11);
    }

    return result;
};

// Валидация длины (должно быть 11 цифр)
const isValidLength = (value) => {
    const digits = value.replace(/\D/g, '');
    return digits.length === 11;
};

const onInput = (event) => {
    let value = event.target.value;
    const formatted = applyPhoneMask(value);
    emit('update:modelValue', formatted);

    // Проверяем длину для ошибки
    if (formatted && !isValidLength(formatted)) {
        // Не показываем ошибку сразу, только при сабмите
    }

    if (localError.value) localError.value = null;
};

const focus = () => {
    inputRef.value?.focus();
};

defineExpose({ focus });
</script>

<template>
    <div>
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ label }}
            <span v-if="required" class="text-red-500 ml-0.5">*</span>
        </label>

        <div class="relative">
            <i v-if="icon" :class="[icon, 'absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base']"></i>

            <input ref="inputRef" :value="modelValue" type="tel" :placeholder="placeholder" :name="name"
                :data-cy="dataCy" @input="onInput" maxlength="18" :class="[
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
