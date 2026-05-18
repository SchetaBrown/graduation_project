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
    'register_open': { color: 'green', text: 'Регистрация открыта', icon: 'fas fa-door-open' },
    'approved': { color: 'green', text: 'Одобрено', icon: 'fas fa-check-circle' },
    'verified': { color: 'green', text: 'Подтверждено', icon: 'fas fa-check-circle' },
    'confirmed': { color: 'green', text: 'Подтверждено', icon: 'fas fa-check-circle' },
    'active': { color: 'green', text: 'Активно', icon: 'fas fa-check-circle' },
    'in_contest': { color: 'green', text: 'В конкурсе', icon: 'fas fa-check-circle' },

    // Красные
    'register_closed': { color: 'red', text: 'Регистрация закрыта', icon: 'fas fa-ban' },
    'rejected': { color: 'red', text: 'Отклонено', icon: 'fas fa-times-circle' },
    'cancelled': { color: 'red', text: 'Отменено', icon: 'fas fa-times-circle' },

    // Синие
    'pending_education_manager': { color: 'blue', text: 'На рассмотрении у руководителя', icon: 'fas fa-clock' },
    'pending_olympiad_manager': { color: 'blue', text: 'На рассмотрении у ответственного', icon: 'fas fa-clock' },
    'pending': { color: 'blue', text: 'На рассмотрении', icon: 'fas fa-clock' },
    'uploaded': { color: 'blue', text: 'Загружено', icon: 'fas fa-upload' },
    'arrived': { color: 'blue', text: 'Прибыл', icon: 'fas fa-location-dot' },
    'departed': { color: 'blue', text: 'Отбыл', icon: 'fas fa-location-dot' },
    'processing': { color: 'blue', text: 'В обработке', icon: 'fas fa-spinner' },

    // Желтые
    'will_be_available': { color: 'yellow', text: 'Скоро будет доступно', icon: 'fas fa-hourglass-half' },

    // Серые
    'completed': { color: 'gray', text: 'Завершено', icon: 'fas fa-check-double' },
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
