<template>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition">
        <div class="p-5">
            <div class="flex justify-between items-start gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-newspaper text-indigo-500 text-sm"></i>
                        <span class="text-xs text-gray-400">{{ formattedDate }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ news.title }}</h3>
                    <p class="text-gray-600 text-sm">{{ news.description }}</p>
                </div>
                <div class="flex gap-2">
                    <button @click="$emit('edit', news)"
                        class="p-2 text-gray-400 hover:text-indigo-600 transition rounded-lg hover:bg-gray-100">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button @click="$emit('delete', news)"
                        class="p-2 text-gray-400 hover:text-red-600 transition rounded-lg hover:bg-gray-100">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    news: Object
});

defineEmits(['edit', 'delete']);

const formattedDate = computed(() => {
    if (!props.news?.created_at) return '';
    return new Date(props.news.created_at).toLocaleDateString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
});
</script>
