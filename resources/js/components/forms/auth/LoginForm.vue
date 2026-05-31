<script setup>
import { useForm } from '@inertiajs/vue3';
import Input from '../../inputs/BaseInput.vue';
import Button from '../../buttons/BaseButton.vue';

const form = useForm({ email: '', password: '' });
const submit = () => form.post(route('login.store'));
</script>

<template>
    <form @submit.prevent="submit" class="space-y-5" data-cy="login-form">
        <Input v-model="form.email" label="Email" type="email" placeholder="Введите email" icon="fas fa-user"
            :error="form.errors.email" required name="email" data-cy="input-email" />

        <Input v-model="form.password" label="Пароль" type="password" placeholder="Введите пароль" icon="fas fa-lock"
            :error="form.errors.password" required name="password" data-cy="input-password" />

        <Button type="submit" variant="primary" :loading="form.processing" data-cy="button-submit">
            {{ form.processing ? 'Вход...' : 'Войти' }}
        </Button>

        <div class="text-center pt-2">
            <p class="text-sm text-gray-600">
                Нет аккаунта?
                <Link :href="route('register.create')"
                    class="text-indigo-600 hover:text-indigo-700 font-medium transition">
                    Зарегистрироваться
                </Link>
            </p>
        </div>
    </form>
</template>
