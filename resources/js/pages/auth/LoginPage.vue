<script setup>
import AppLayout from '../../layouts/AppLayout.vue';
import LoginForm from '../../components/forms/auth/LoginForm.vue';
</script>

<template>
    <AppLayout>
        <div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
            <div class="max-w-md w-full">
                <!-- Карточка с формой -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8">
                    <!-- Логотип / Заголовок внутри карточки -->
                    <div class="text-center mb-8">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl mb-4 shadow-lg">
                            <i class="fas fa-bolt text-white text-2xl"></i>
                        </div>
                        <h1
                            class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-indigo-800 bg-clip-text text-transparent">
                            Добро пожаловать!
                        </h1>
                        <p class="text-gray-500 mt-2 text-sm">
                            Войдите, чтобы продолжить
                        </p>
                    </div>

                    <!-- Форма -->
                    <LoginForm />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
