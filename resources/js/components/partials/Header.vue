<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted } from 'vue';

const page = usePage();
const isAuthenticated = computed(() => !!page.props.is_auth?.user_info);
const user = computed(() => page.props.is_auth?.user_info.data);

const isDropdownOpen = ref(false);
const dropdownRef = ref(null);

const toggleDropdown = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
};

const closeDropdown = () => {
    isDropdownOpen.value = false;
};

const logout = () => {
    router.delete(route('login.destroy'));
};

const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        closeDropdown();
    }
};

const handleEscapeKey = (event) => {
    if (event.key === 'Escape' && isDropdownOpen.value) {
        closeDropdown();
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleEscapeKey);
});
</script>

<template>
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <Link href="/" class="flex items-center gap-2 group">
                <div
                    class="bg-indigo-600 rounded-lg p-2 shadow-md group-hover:bg-indigo-700 transition w-10 h-10 flex items-center justify-center">
                    <i class="fas fa-bolt text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold text-indigo-600">EventHub</span>
                </Link>

                <nav class="hidden md:flex items-center space-x-4">
                    <template v-if="!isAuthenticated">
                        <Link href="#"
                            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition shadow-sm font-medium h-10 inline-flex items-center">
                        Регистрация
                        </Link>

                        <Link :href="route('login.create')"
                            class="border-2 border-indigo-600 text-indigo-600 px-5 py-2 rounded-lg hover:bg-indigo-50 transition font-medium h-10 inline-flex items-center">
                        Войти
                        </Link>
                    </template>

                    <template v-else>
                        <div ref="dropdownRef" class="relative">
                            <button @click="toggleDropdown"
                                class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-indigo-600"></i>
                                </div>
                                <span class="text-gray-700 font-medium">
                                    {{ user?.name }} {{ user?.surname }}
                                </span>
                                <i class="fas fa-chevron-down text-gray-400 text-xs"
                                    :class="{ 'rotate-180': isDropdownOpen }"></i>
                            </button>

                            <div v-if="isDropdownOpen"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                                <Link :href="route('profile.index')"
                                    class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                <i class="fas fa-user mr-2 w-5"></i> Профиль
                                </Link>
                                <Link v-if="user.role.slug === 'participant'" :href="route('participant.olympiad-applications.show')"
                                    class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                <i class="fas fa-file-alt mr-2 w-5"></i> Мои заявки
                                </Link>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form @submit.prevent="logout">
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <i class="fas fa-sign-out-alt mr-2 w-5"></i>
                                        Выйти
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
                </nav>
            </div>
        </div>
    </header>
</template>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}
</style>
