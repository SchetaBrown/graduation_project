<template>
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-16 h-16 mx-auto bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
            <i :class="[icon, 'text-3xl text-gray-400']"></i>
        </div>
        <p class="text-gray-500 text-lg">{{ title }}</p>
        <p class="text-gray-400 text-sm mt-2">{{ description }}</p>
        <slot />
    </div>
</template>

<script setup>
defineProps({
    icon: {
        type: String,
        default: 'fas fa-file-alt'
    },
    title: {
        type: String,
        default: 'Данные не найдены'
    },
    description: {
        type: String,
        default: 'Попробуйте изменить параметры фильтрации'
    }
});
</script>
