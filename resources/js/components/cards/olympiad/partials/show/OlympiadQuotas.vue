<script setup>
defineProps({
    inContestLimit: {
        type: Number,
        required: true
    },
    outContestLimit: {
        type: Number,
        required: true
    }
});
</script>

<template>
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-chart-simple text-indigo-600 text-lg"></i>
            <h3 class="font-semibold text-gray-900">Квоты участия</h3>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                <span class="text-gray-600">В конкурсе</span>
                <span class="font-bold text-indigo-600">{{ inContestLimit }} мест</span>
            </div>
            <div class="flex justify-between items-center py-2">
                <span class="text-gray-600">Вне конкурса</span>
                <span class="font-bold text-indigo-600">{{ outContestLimit }} мест</span>
            </div>
        </div>
    </div>
</template>
