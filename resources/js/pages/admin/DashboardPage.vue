<script setup>
import AdminLayout from '../../layouts/AdminLayout.vue';
</script>

<template>
    <AdminLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Панель управления</h1>
            <p class="text-gray-500 mt-1">Добро пожаловать в административную панель</p>
        </div>

        <!-- Карточки статистики -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Пользователи</p>
                        <p class="text-2xl font-bold text-gray-900">156</p>
                    </div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-indigo-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Олимпиады</p>
                        <p class="text-2xl font-bold text-gray-900">12</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-trophy text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Участники</p>
                        <p class="text-2xl font-bold text-gray-900">1 234</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-graduate text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Заявки</p>
                        <p class="text-2xl font-bold text-gray-900">89</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Таблица последних заявок -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Последние заявки</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Участник</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Олимпиада</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Статус</th>
                            <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Дата</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="i in 5" :key="i" class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 text-sm text-gray-700">Иванов Иван</td>
                            <td class="px-5 py-3 text-sm text-gray-600">Веб-хакатон 2026</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full">На
                                    рассмотрении</span>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-400">27.05.2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
