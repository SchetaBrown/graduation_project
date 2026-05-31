<template>
    <form @submit.prevent="submit" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Фамилия -->
            <BaseInput v-model="form.surname" label="Фамилия" placeholder="Введите фамилию" :required="true"
                :error="form.errors.surname" name="surname" />

            <!-- Имя -->
            <BaseInput v-model="form.name" label="Имя" placeholder="Введите имя" :required="true"
                :error="form.errors.name" name="name" />

            <!-- Отчество -->
            <BaseInput v-model="form.patronymic" label="Отчество" placeholder="Введите отчество"
                :error="form.errors.patronymic" name="patronymic" />

            <!-- Телефон -->
            <PhoneInput v-model="form.phone" label="Телефон" :required="true" :error="form.errors.phone" name="phone" />

            <!-- Email -->
            <BaseInput v-model="form.email" type="email" label="Email" placeholder="example@mail.com" :required="true"
                :error="form.errors.email" name="email" />

            <!-- Пароль -->
            <BaseInput v-model="form.password" type="password" label="Пароль" placeholder="Введите пароль"
                :required="true" :error="form.errors.password" name="password" />

            <!-- Подтверждение пароля -->
            <BaseInput v-model="form.password_confirmation" type="password" label="Подтверждение пароля"
                placeholder="Повторите пароль" :required="true" :error="form.errors.password"
                name="password_confirmation" />

            <!-- Учебное заведение -->
            <div class="md:col-span-2">
                <BaseList v-model="form.education_school_id" :options="schools" option-label="full_name" option-value="id"
                    label="Учебное заведение (место работы)" placeholder="Выберите учебное заведение" :required="true"
                    :error="form.errors.education_school_id" name="education_school_id" />
            </div>
        </div>

        <!-- Кнопка регистрации -->
        <button type="submit" :disabled="form.processing"
            class="w-full py-2.5 mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition shadow-sm disabled:opacity-50">
            <i v-if="form.processing" class="fas fa-spinner fa-spin mr-2"></i>
            {{ form.processing ? 'Регистрация...' : 'Зарегистрироваться' }}
        </button>

        <!-- Ссылка на авторизацию -->
        <p class="text-center text-sm text-gray-500 mt-4">
            Уже есть аккаунт?
            <Link :href="route('login.create')" class="text-indigo-600 hover:text-indigo-700 font-medium transition">
                Войти
            </Link>
        </p>
    </form>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import BaseInput from '../../inputs/BaseInput.vue';
import BaseList from '../../selects/BaseList.vue';
import PhoneInput from '../../inputs/PhoneInput.vue';

const props = defineProps({
    schools: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    surname: '',
    name: '',
    patronymic: '',
    phone: '',
    email: '',
    password: '',
    password_confirmation: '',
    education_school_id: null,
    role: 'education_manager'
});

const submit = () => {
    form.post(route('register.store-manager'));
};
</script>
