<template>
    <span :class="['px-2.5 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5', colorClass]">
        <i v-if="icon" :class="icon" class="text-xs"></i>
        {{ text }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true
    },
    showIcon: {
        type: Boolean,
        default: false
    }
});

const statusConfig = {
    // Зеленые
    'register_open': { color: 'green', text: 'Регистрация открыта', },
    'approved': { color: 'green', text: 'Одобрено', },
    'verified': { color: 'green', text: 'Подтверждено', },
    'confirmed': { color: 'green', text: 'Подтверждено', },
    'active': { color: 'green', text: 'Активно', },
    'in_contest': { color: 'green', text: 'В конкурсе', },

    // Красные
    'register_closed': { color: 'red', text: 'Регистрация закрыта', },
    'rejected': { color: 'red', text: 'Отклонено', },
    'cancelled': { color: 'red', text: 'Отменено', },

    // Синие
    'pending_education_manager': { color: 'blue', text: 'На рассмотрении у руководителя', },
    'pending_olympiad_manager': { color: 'blue', text: 'На рассмотрении у ответственного', },
    'pending': { color: 'blue', text: 'На рассмотрении', },
    'uploaded': { color: 'blue', text: 'Загружено', },
    'arrived': { color: 'blue', text: 'Прибыл', },
    'departed': { color: 'blue', text: 'Отбыл', },
    'processing': { color: 'blue', text: 'В обработке' },

    // Желтые
    'will_be_available': { color: 'yellow', text: 'Скоро будет доступно' },

    // Серые
    'completed': { color: 'gray', text: 'Завершено' },
    'draft': { color: 'gray', text: 'Черновик', icon: 'fas fa-pen' },
    'out_of_contest': { color: 'gray', text: 'Вне конкурса' },
};

const colorClasses = {
    green: 'bg-green-100 text-green-700',
    red: 'bg-red-100 text-red-700',
    blue: 'bg-blue-100 text-blue-700',
    yellow: 'bg-yellow-100 text-yellow-700',
    gray: 'bg-gray-100 text-gray-600'
};

const config = computed(() => {
    return statusConfig[props.status] || { color: 'gray', text: props.status, icon: null };
});

const colorClass = computed(() => colorClasses[config.value.color]);
const text = computed(() => config.value.text);
const icon = computed(() => props.showIcon ? config.value.icon : null);
</script>
