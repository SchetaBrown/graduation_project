<script setup>
defineProps({
    types: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-users text-indigo-600 text-xl"></i>
            <h2 class="text-xl font-semibold text-gray-900">Типы участия</h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <span v-for="type in types" :key="type.id"
                class="bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg text-sm">
                {{ type.name }}
            </span>
            <span v-if="!types.length" class="text-gray-500 text-sm">Не указаны</span>
        </div>
    </div>
</template>
