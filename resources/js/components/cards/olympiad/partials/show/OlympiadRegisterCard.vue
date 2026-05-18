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

const isRegistrationOpen = computed(() => {
    return props.status === 'register_open';
});

const isDateExpired = computed(() => {
    const now = new Date();
    const regEnd = new Date(props.regEnd);
    return now >= regEnd;
});

// Заблокирована ли кнопка
const isButtonDisabled = computed(() => {
    // Если есть статус заявки и он не rejected - блокируем
    if (props.applicationStatus && props.applicationStatus !== 'rejected') {
        return true;
    }

    // Если регистрация не открыта или дата истекла - блокируем
    if (!isRegistrationOpen.value || isDateExpired.value) {
        return true;
    }

    return false;
});

// Текст для заблокированной кнопки
const disabledText = computed(() => {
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
                {{ !isDateExpired && isRegistrationOpen ? 'Регистрация до ' + formatDate(regEnd) : 'Регистрация закрыта'
                }}
            </p>

            <Link v-if="!isButtonDisabled" :href="route('olympiads.orders.create', { olympiad: slug })"
                class="block w-full bg-white text-indigo-700 px-4 py-3 rounded-lg hover:bg-gray-100 transition font-semibold">
                <i class="fas fa-pen-alt mr-2"></i>
                Подать заявку
            </Link>

            <div v-else
                class="w-full bg-white/20 backdrop-blur-sm text-white px-4 py-3 rounded-lg text-center font-semibold cursor-not-allowed">
                <i class="fas fa-lock mr-2"></i>
                {{ disabledText }}
            </div>
        </div>
    </div>
</template>
