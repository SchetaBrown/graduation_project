<script setup>
import { ref, computed } from 'vue';
import { router, useForm, Link } from '@inertiajs/vue3';
import AppLayout from '../../layouts/AppLayout.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    role: {
        type: String,
        required: true
    }
});

// Определяем роль пользователя
const roleSlug = computed(() => {
    return props.role || props.role || 'user';
});

const userData = computed(() => {
    // Если данные внутри data
    if (props.user?.data) {
        const data = props.user.data;

        if (roleSlug.value === 'participant') {
            return {
                surname: data.user.surname,
                name: data.user.name,
                patronymic: data.user.patronymic,
                email: data.user.email,
                phone: data.user.phone,
                school: data.school,
                direction: data.direction,
                role: data.user.role.name,
            };
        } else if (roleSlug.value === 'education_manager') {
            console.log(data)
            return {
                surname: data.user.surname,
                name: data.user.name,
                patronymic: data.user.patronymic,
                email: data.user.email,
                phone: data.user.phone,
                school: data.user.school,
                role: data.user.role.name,
            };
        } else {
            return {
                surname: data.surname,
                name: data.name,
                patronymic: data.patronymic,
                email: data.email,
                phone: data.phone,
                role: data.role?.name,
            };
        }
    }

    return props.user?.data.user || props.user.data;
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: ''
});

const showPasswordForm = ref(false);

const updatePassword = () => {
    passwordForm.patch(route('profile.update-password'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            showPasswordForm.value = false;
        }
    });
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-4xl">
            <!-- Хлебные крошки -->
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <Link :href="route('index')" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home mr-1"></i>
                    Главная
                </Link>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">Профиль</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Левая колонка - аватар -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                        <div
                            class="w-24 h-24 mx-auto bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg">
                            <i class="fas fa-user text-white text-3xl"></i>
                        </div>

                        <h2 class="text-xl font-bold text-gray-900">
                            {{ userData.surname }} {{ userData.name }} {{ userData.patronymic }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">{{ user.role?.name || 'Пользователь' }}</p>
                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                            <span class="px-2 py-1 bg-indigo-50 text-indigo-600 text-xs rounded-full">
                                <i class="fas fa-envelope mr-1"></i> {{ userData.email }}
                            </span>
                            <span v-if="userData.phone && userData.phone !== userData.email"
                                class="px-2 py-1 bg-gray-50 text-gray-600 text-xs rounded-full">
                                <i class="fas fa-phone mr-1"></i> {{ userData.phone }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Правая колонка -->
                <div class="lg:col-span-2">
                    <!-- Личная информация -->
                    <div class="bg-white rounded-xl border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-info-circle text-indigo-500"></i>
                                Личная информация
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400">Фамилия</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.surname || '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Имя</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.name || '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Отчество</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.patronymic || '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Email</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.email || '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Телефон</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.phone && userData.phone !==
                                        userData.email ? userData.phone : '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Роль</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.role || '—' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="roleSlug === 'participant' && userData.school"
                        class="bg-white rounded-xl border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-graduation-cap text-indigo-500"></i>
                                Образование
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400">Учебное заведение</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.school?.name || '—' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Направление подготовки</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.direction?.name || '—' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Код направления</p>
                                    <p class="text-sm font-medium text-gray-800">{{ userData.direction?.code || '—' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Информация для руководителя -->
                    <div v-if="roleSlug === 'education_manager' && user.data?.school"
                        class="bg-white rounded-xl border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-building text-indigo-500"></i>
                                Место работы
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400">Учебное заведение</p>
                                    <p class="text-sm font-medium text-gray-800">{{ user.data?.school?.name || '—' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">ИНН организации</p>
                                    <p class="text-sm font-medium text-gray-800">{{ user.data?.school?.inn || '—' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Изменение пароля -->
                    <div class="bg-white rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-key text-indigo-500"></i>
                                Безопасность
                            </h3>
                            <button @click="showPasswordForm = !showPasswordForm"
                                class="text-sm text-indigo-500 hover:text-indigo-600 font-medium">
                                {{ showPasswordForm ? 'Отмена' : 'Изменить пароль' }}
                            </button>
                        </div>

                        <div v-if="showPasswordForm" class="p-6">
                            <div class="space-y-4">
                                <div v-if="Object.keys(passwordForm.errors).length > 0"
                                    class="bg-red-50 border border-red-200 rounded-lg p-3">
                                    <p v-for="(error, key) in passwordForm.errors" :key="key"
                                        class="text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ error }}
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Текущий пароль <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" v-model="passwordForm.current_password"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                                        :class="{ 'border-red-500': passwordForm.errors.current_password }">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Новый пароль <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" v-model="passwordForm.password"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                                        :class="{ 'border-red-500': passwordForm.errors.password }">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Подтверждение пароля <span class="text-red-500">*</span>
                                    </label>
                                    <input type="password" v-model="passwordForm.password_confirmation"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                                        :class="{ 'border-red-500': passwordForm.errors.password_confirmation }">
                                </div>

                                <div class="flex gap-3 justify-end pt-2">
                                    <button @click="showPasswordForm = false"
                                        class="px-4 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium">
                                        Отмена
                                    </button>
                                    <button @click="updatePassword" :disabled="passwordForm.processing"
                                        class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-sm disabled:opacity-50">
                                        <i v-if="passwordForm.processing" class="fas fa-spinner fa-spin mr-1"></i>
                                        {{ passwordForm.processing ? 'Сохранение...' : 'Сохранить пароль' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-else class="p-6 text-center text-gray-400 text-sm">
                            <i class="fas fa-lock mr-1"></i>
                            Пароль можно изменить в любой момент
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
