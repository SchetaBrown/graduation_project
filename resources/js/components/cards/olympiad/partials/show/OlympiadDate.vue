<script setup>
defineProps({
    startDate: {
        type: String,
        required: true
    },
    endDate: {
        type: String,
        required: true
    },
    regEnd: {
        type: String,
        required: true
    }
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Старт</p>
                    <p class="font-semibold text-gray-800">{{ formatDate(startDate) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <i class="fas fa-flag-checkered text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Финиш</p>
                    <p class="font-semibold text-gray-800">{{ formatDate(endDate) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Регистрация до</p>
                    <p class="font-semibold text-gray-800">{{ formatDate(regEnd) }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
