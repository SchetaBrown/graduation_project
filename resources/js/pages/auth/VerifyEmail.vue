<script setup>
import { useForm, router } from '@inertiajs/vue3';
import AppLayout from '../../layouts/AppLayout.vue';

const props = defineProps({
    status: {
        type: String,
        default: null
    }
});

const form = useForm({});

const resendVerification = () => {
    form.post(route('verification.send'));
};

const logout = () => {
    router.delete(route('login.destroy'));
};
</script>

<template>
    <AppLayout title="Верификация email">

        <div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
            <div class="max-w-md w-full bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                <div class="mx-auto w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-envelope text-indigo-600 text-2xl"></i>
                </div>

                <h2 class="text-2xl font-semibold text-gray-900 mb-2">Подтверждение email</h2>
                <p class="text-gray-500 text-sm mb-6">
                    На ваш email адрес было отправлено письмо со ссылкой для подтверждения.
                    Пожалуйста, проверьте свою почту.
                </p>

                <div v-if="status" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <p class="text-sm text-green-700">{{ status }}</p>
                    </div>
                </div>

                <div v-if="$page.props.flash?.message" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <p class="text-sm text-green-700">{{ $page.props.flash.message }}</p>
                    </div>
                </div>

                <form @submit.prevent="resendVerification" class="space-y-4">
                    <button type="submit" :disabled="form.processing"
                        class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition shadow-sm disabled:opacity-50 cursor-pointer">
                        <i v-if="form.processing" class="fas fa-spinner fa-spin mr-2"></i>
                        {{ form.processing ? 'Отправка...' : 'Отправить письмо' }}
                    </button>
                </form>

                <form @submit.prevent="logout" class="mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 transition cursor-pointer">
                        Выйти из аккаунта
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
