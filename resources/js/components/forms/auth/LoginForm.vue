<script setup>
import { useForm } from '@inertiajs/vue3';
import Input from '../../inputs/BaseInput.vue';
import Button from '../../buttons/BaseButton.vue';
import { watch } from 'vue';

const form = useForm({
    email: '',
    password: '',
});

const submit = () => {
    form.post(route('login.store'));
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-5">
        <Input v-model="form.email" label="Email" type="email" placeholder="Введите email" icon="fas fa-user"
            :error="form.errors.email" required />

        <Input v-model="form.password" label="Пароль" type="password" placeholder="Введите пароль" icon="fas fa-lock"
            :error="form.errors.password" required />

        <Button type="submit" variant="primary" :loading="form.processing">
            {{ form.processing ? 'Вход...' : 'Войти' }}
        </Button>

        <div class="text-center pt-2">
            <p class="text-sm text-gray-600">
                Нет аккаунта?
                <Link class="text-indigo-600 hover:text-indigo-700 font-medium transition">
                Зарегистрироваться
                </Link>
            </p>
        </div>
    </form>
</template>
