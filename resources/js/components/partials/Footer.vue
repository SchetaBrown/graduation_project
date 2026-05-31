<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const isAuthenticated = computed(() => page.props.is_auth);

const user = computed(() => page.props.is_auth?.user_info.data);
</script>

<template>
    <footer class="hidden md:block bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-gray-500 text-sm">©2026 Платформа для олимпиад. Все права защищены.</p>
        </div>
    </footer>

    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50">
        <div class="flex justify-around items-center h-16">
            <Link href="/" class="flex flex-col items-center text-gray-600 hover:text-indigo-600 transition">
            <i class="fas fa-home text-xl"></i>
            <span class="text-xs mt-1">Главная</span>
            </Link>

            <Link v-if="user?.role?.slug === 'participant'" href="#"
                class="flex flex-col items-center text-gray-600 hover:text-indigo-600 transition">
            <i class="fas fa-trophy text-xl"></i>
            <span class="text-xs mt-1">Мои заявки</span>
            </Link>

            <Link v-if="isAuthenticated" :href="route('profile.index')"
                class="flex flex-col items-center text-gray-600 hover:text-indigo-600 transition">
            <i class="fas fa-user text-xl"></i>
            <span class="text-xs mt-1">Профиль</span>
            </Link>
            <Link v-else href="#" class="flex flex-col items-center text-gray-600 hover:text-indigo-600 transition">
            <i class="fas fa-sign-in-alt text-xl"></i>
            <span class="text-xs mt-1">Вход</span>
            </Link>
        </div>
    </nav>

    <div class="md:hidden h-16"></div>
</template>
