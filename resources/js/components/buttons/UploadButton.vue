<template>
    <button @click="$emit('click')"
        class="text-xs text-indigo-500 hover:text-indigo-700 font-medium flex items-center gap-1 transition">
        <i class="fas fa-upload"></i>
        <slot>Загрузить</slot>
    </button>
</template>

<script setup>
defineEmits(['click']);
</script>
