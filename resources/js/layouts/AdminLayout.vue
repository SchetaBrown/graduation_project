<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Мобильная шапка -->
        <div class="lg:hidden fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-bolt text-indigo-500 text-lg"></i>
                    <span class="font-medium text-gray-800">Админ-панель</span>
                </div>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg hover:bg-gray-50 transition">
                    <i :class="mobileMenuOpen ? 'fas fa-times' : 'fas fa-bars'" class="text-gray-500 text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Мобильное меню -->
        <div v-show="mobileMenuOpen"
            class="lg:hidden fixed top-12 left-0 right-0 z-40 bg-white border-b border-gray-100 shadow-sm">
            <nav class="flex flex-col py-2">
                <Link v-for="item in navItems" :key="item.name" :href="route(item.route)"
                    class="text-left px-4 py-3 text-sm text-gray-600 hover:bg-gray-50 hover:text-indigo-600 transition"
                    :class="{ 'text-indigo-600 bg-gray-50': isActive(item.route) }">
                    {{ item.name }}
                </Link>
            </nav>
        </div>

        <!-- Десктопный сайдбар -->
        <aside class="hidden lg:block fixed left-0 top-0 bottom-0 w-56 bg-white border-r border-gray-100 z-30">
            <div class="flex flex-col h-full">
                <!-- Логотип -->
                <Link :href="route('admin.index')"
                    class="px-6 py-6 border-b border-gray-100 block hover:bg-gray-50 transition">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-bolt text-indigo-500 text-xl"></i>
                        <span class="font-semibold text-gray-800">Админ-панель</span>
                    </div>
                </Link>

                <!-- Навигация -->
                <nav class="flex-1 px-4 py-6">
                    <div class="space-y-2">
                        <Link v-for="item in navItems" :key="item.name" :href="route(item.route)"
                            class="block w-full text-left px-4 py-2.5 text-sm rounded-lg transition-all duration-200"
                            :class="isActive(item.route)
                                ? 'bg-gray-100 text-indigo-600 font-medium'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'">
                            {{ item.name }}
                        </Link>
                    </div>
                </nav>

                <!-- Нижняя часть -->
                <div class="p-4 border-t border-gray-100 mt-auto">
                    <Link :href="route('index')"
                        class="block w-full text-left px-4 py-2.5 text-sm rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all duration-200">
                        На главную
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Основной контент -->
        <main class="lg:ml-56 pt-14 lg:pt-0">
            <div class="p-6 lg:p-8">
                <slot />
            </div>
        </main>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';

const props = defineProps({
    currentRoute: {
        type: String,
        default: ''
    }
});

const mobileMenuOpen = ref(false);

const navItems = [
    { name: 'Панель управления', route: 'admin.index' },
    { name: 'Пользователи', route: 'admin.users.index' },
    { name: 'Олимпиады', route: 'admin.olympiads.index' },
    { name: 'Учебные заведения', route: 'admin.education-schools.index' },
];

const isActive = (routeName) => {
    return route().current(routeName);
};

const navigate = (routeName) => {
    mobileMenuOpen.value = false;
    if (route().current(routeName)) return;
    router.get(route(routeName));
};
</script>
