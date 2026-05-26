<template>
    <div class="flex gap-3 mb-3 pb-2 border-b border-gray-100">
        <button
            @click="$emit('approve')"
            class="flex-1 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm font-medium flex items-center justify-center gap-2">
            <i class="fas fa-check"></i> Принять заявку
        </button>
        <button
            @click="$emit('reject')"
            class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-medium flex items-center justify-center gap-2">
            <i class="fas fa-times"></i> Отклонить заявку
        </button>
    </div>
</template>

<script setup>
defineProps({
    status: String
});

defineEmits(['approve', 'reject']);
</script>
