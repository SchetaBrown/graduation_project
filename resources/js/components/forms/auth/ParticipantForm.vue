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

            <!-- Дата рождения -->
            <BaseInput v-model="form.birth_date" type="date" label="Дата рождения" :required="true"
                :error="form.errors.birth_date" name="birth_date" />

            <!-- Курс -->
            <div class="w-full">
                <BaseSelect v-model="form.course" label="Курс обучения" placeholder="Выберите курс"
                    :options="courseOptions" :required="true" :error="form.errors.course" name="course" />
            </div>

            <!-- Учебное заведение -->
            <div class="md:col-span-2">
                <BaseList v-model="form.education_school_id" :options="schools" option-label="full_name"
                    option-value="id" label="Учебное заведение" placeholder="Выберите учебное заведение"
                    :required="true" :error="form.errors.education_school_id" name="education_school_id"
                    @update:model-value="form.education_direction_id = null" />
            </div>

            <!-- Направление подготовки -->
            <div class="md:col-span-2">
                <BaseList v-model="form.education_direction_id" :options="filteredDirections" option-label="name"
                    option-value="id" label="Направление подготовки" placeholder="Выберите направление" :required="true"
                    :error="form.errors.education_direction_id" :disabled="!form.education_school_id"
                    name="education_direction_id" />
                <p v-if="form.education_school_id && filteredDirections.length === 0"
                    class="text-xs text-amber-600 mt-1">
                    Для выбранного учебного заведения нет направлений
                </p>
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
import { ref, computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import BaseInput from '../../inputs/BaseInput.vue';
import BaseSelect from '../../selects/BaseSelect.vue';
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
    birth_date: '',
    course: '',
    education_school_id: null,
    education_direction_id: null,
    role: 'participant'
});

const courseOptions = [
    { value: '1', label: '1 курс' },
    { value: '2', label: '2 курс' },
    { value: '3', label: '3 курс' },
    { value: '4', label: '4 курс' }
];

const filteredDirections = computed(() => {
    if (!form.education_school_id) return [];
    const selectedSchool = props.schools.find(school => school.id === form.education_school_id);
    return selectedSchool?.directions || [];
});

const submit = () => {
    form.post(route('register.store-participant'));
};
</script>
