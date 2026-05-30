<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true
    },
    regEnd: {
        type: String,
        required: true
    },
    slug: {
        type: String,
        required: true
    },
    applicationStatus: {
        type: String,
        default: null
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

const isCompleted = computed(() => {
    return props.status === 'completed';
});

const isRegistrationOpen = computed(() => {
    return props.status === 'register_open';
});

const isDateExpired = computed(() => {
    const now = new Date();
    const regEnd = new Date(props.regEnd);
    return now >= regEnd;
});

// Основная логика: сначала проверяем completed
const showResultsButton = computed(() => {
    return isCompleted.value;
});

const isButtonDisabled = computed(() => {
    // Если олимпиада завершена, кнопка результатов всегда активна
    if (isCompleted.value) {
        return false;
    }

    if (props.applicationStatus && props.applicationStatus !== 'rejected') {
        return true;
    }

    if (!isRegistrationOpen.value || isDateExpired.value) {
        return true;
    }

    return false;
});

const buttonText = computed(() => {
    // Приоритет: результаты
    if (isCompleted.value) {
        return 'Результаты';
    }

    // Стандартная логика для кнопки подачи заявки
    if (!isButtonDisabled.value) {
        return 'Подать заявку';
    }

    return null; // для disabled кнопки текст берется из disabledText
});

const buttonIcon = computed(() => {
    if (isCompleted.value) {
        return 'fas fa-trophy';
    }
    return 'fas fa-pen-alt';
});

const buttonRoute = computed(() => {
    if (isCompleted.value) {
        return route('olympiads.result.index', { olympiad: props.slug });
    }
    return route('olympiads.orders.create', { olympiad: props.slug });
});

const disabledText = computed(() => {
    // Если completed, disabled кнопки нет, но на всякий случай
    if (isCompleted.value) {
        return '';
    }

    if (props.applicationStatus && props.applicationStatus !== 'rejected') {
        const statusMap = {
            'pending': 'Заявка на рассмотрении',
            'approved': 'Заявка одобрена',
            'processing': 'Заявка обрабатывается'
        };
        return statusMap[props.applicationStatus] || 'Заявка уже подана';
    }

    if (!isRegistrationOpen.value) {
        return 'Регистрация закрыта';
    }

    if (isDateExpired.value) {
        return 'Регистрация завершена';
    }

    return 'Закрыто';
});
</script>

<template>
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-center">
            <i class="fas fa-medal text-3xl mb-3 opacity-80"></i>
            <h3 class="text-xl font-bold mb-2">Участвуй!</h3>
            <p class="text-white/80 text-sm mb-4">
                <template v-if="isCompleted">
                    Олимпиада завершена
                </template>
                <template v-else>
                    {{ !isDateExpired && isRegistrationOpen ? 'Регистрация до ' + formatDate(regEnd) : 'Регистрация закрыта' }}
                </template>
            </p>

            <!-- Кнопка для результатов (приоритет) -->
            <Link
                v-if="showResultsButton"
                :href="buttonRoute"
                class="block w-full bg-white hover:bg-white text-indigo-900 px-4 py-3 rounded-lg transition font-semibold"
            >
                <i :class="buttonIcon + ' mr-2'"></i>
                {{ buttonText }}
            </Link>

            <Link
                v-else-if="!isButtonDisabled"
                :href="buttonRoute"
                class="block w-full bg-white text-indigo-700 px-4 py-3 rounded-lg hover:bg-gray-100 transition font-semibold"
            >
                <i :class="buttonIcon + ' mr-2'"></i>
                {{ buttonText }}
            </Link>

            <div
                v-else
                class="w-full bg-white/20 backdrop-blur-sm text-white px-4 py-3 rounded-lg text-center font-semibold cursor-not-allowed"
            >
                <i class="fas fa-lock mr-2"></i>
                {{ disabledText }}
            </div>
        </div>
    </div>
</template>
