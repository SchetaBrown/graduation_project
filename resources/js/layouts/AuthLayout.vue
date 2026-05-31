<template>
    <AppLayout title="Регистрация в системе">
        <div class="min-h-screen bg-gray-50">
            <div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl w-full bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <div class="text-center mb-8">
                        <div class="flex justify-center items-center gap-2 group">
                            <div
                                class="bg-indigo-600 rounded-lg p-2 shadow-md group-hover:bg-indigo-700 transition w-10 h-10 flex items-center justify-center">
                                <i class="fas fa-bolt text-white text-lg"></i>
                            </div>
                        </div>
                        <h2 class="mt-4 text-2xl font-semibold text-indigo-600">Регистрация</h2>
                        <p class="mt-1 text-sm text-gray-500">Создайте аккаунт для участия в олимпиадах</p>
                    </div>

                    <div class="flex gap-2 p-1 bg-gray-100 rounded-lg mb-8">
                        <button type="button" @click="activeRole = 'participant'"
                            class="flex-1 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 cursor-pointer"
                            :class="activeRole === 'participant'
                                ? 'bg-white text-indigo-600 shadow-sm'
                                : 'text-gray-500 hover:text-gray-700'">
                            <i class="fas fa-user-graduate mr-2"></i>
                            Участник
                        </button>
                        <button type="button" @click="activeRole = 'manager'"
                            class="flex-1 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 cursor-pointer"
                            :class="activeRole === 'manager'
                                ? 'bg-white text-indigo-600 shadow-sm'
                                : 'text-gray-500 hover:text-gray-700'">
                            <i class="fas fa-chalkboard-user mr-2"></i>
                            Руководитель
                        </button>
                    </div>

                    <ParticipantForm :schools="schools" v-if="activeRole === 'participant'" />
                    <ManagerForm :schools="schools" v-else-if="activeRole === 'manager'" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import ParticipantForm from '../components/forms/auth/ParticipantForm.vue';
import ManagerForm from '../components/forms/auth/ManagerForm.vue';
import AppLayout from './AppLayout.vue';
const props = defineProps(['schools']);

const activeRole = ref('participant');
</script>
