<script setup>
import AppLayout from '../../../layouts/AppLayout.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Button from '../../../components/buttons/BaseButton.vue';
import List from '../../../components/selects/BaseList.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    education_managers: {
        type: Array,
        default: () => []
    },
    participant: {
        type: Object,
        default: () => []
    }
});

const form = useForm({
    education_manager_id: null,
    agree_to_terms: false,
    participant_id: props.participant.id
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const submit = () => {
    form.post(route('olympiads.orders.store', props.olympiad.slug), {
        onSuccess: () => { },
        onError: (errors) => {
            console.error(errors);
        }
    });
};

const page = usePage();

const user = computed(() => {
    return props.participant.user;
});
</script>

<template>
    <AppLayout title="Запись на олимпиаду">
        <div class="max-w-4xl mx-auto py-10 px-4">
            <!-- Заголовок -->
            <div class="mb-8">
                <div class="inline-block bg-indigo-50 px-3 py-1 rounded-full text-xs font-medium text-indigo-600 mb-3">
                    Олимпиада
                </div>
                <h1 class="text-2xl font-bold text-gray-900">{{ olympiad.name }}</h1>
                <p class="text-gray-500 text-sm mt-1">Заполните форму для участия</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Левая колонка - форма -->
                <div class="lg:col-span-2 space-y-4">
                    <!-- Данные участника -->
                    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-xs font-semibold text-indigo-600">1</span>
                            </div>
                            <h2 class="font-medium text-gray-800">Личные данные</h2>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm mb-4 pb-4 border-b border-gray-100">
                            <div>
                                <p class="text-gray-400 text-xs">Фамилия</p>
                                <p class="text-gray-800 mt-0.5">{{ user.surname }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Имя</p>
                                <p class="text-gray-800 mt-0.5">{{ user.name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Отчество</p>
                                <p class="text-gray-800 mt-0.5">{{ user.patronymic || '—' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Дата рождения</p>
                                <p class="text-gray-800 mt-0.5">{{ formatDate(participant?.birth_date) || '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Телефон</p>
                                <p class="text-gray-800 mt-0.5">{{ user.phone }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Email</p>
                                <p class="text-gray-800 mt-0.5">{{ user.email }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-400 text-xs">Учебное заведение</p>
                                <p class="text-gray-800 mt-0.5 font-medium">{{
                                    participant?.education_school?.short_name
                                    || '—' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Направление</p>
                                <p class="text-gray-800 mt-0.5">{{ participant?.education_direction?.name || '—' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Курс</p>
                                <p class="text-gray-800 mt-0.5">{{ participant?.course || '—' }} курс</p>
                            </div>
                        </div>
                    </div>

                    <!-- Руководитель -->
                    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-xs font-semibold text-indigo-600">2</span>
                            </div>
                            <h2 class="font-medium text-gray-800">Руководитель</h2>
                        </div>
                        <List v-model="form.education_manager_id" :options="education_managers" option-label="full_name"
                            option-value="id" placeholder="Выберите руководителя"
                            :error="form.errors.education_manager_id" name="education_manager_id"
                            data-cy="select-manager" />
                        <p class="text-xs text-gray-400 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Если руководителя нет в списке — обратитесь к администратору
                        </p>
                    </div>

                    <!-- Согласие -->
                    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-xs font-semibold text-indigo-600">3</span>
                            </div>
                            <h2 class="font-medium text-gray-800">Подтверждение</h2>
                        </div>
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" v-model="form.agree_to_terms" name="consent_to_processing"
                                data-cy="input-consent" class="mt-0.5 w-4 h-4 text-indigo-600 rounded border-gray-300">
                            <span class="text-sm text-gray-600">
                                Согласен с <a href="#" class="text-indigo-600 hover:underline">условиями участия</a> и
                                подтверждаю достоверность данных
                            </span>
                        </label>
                        <p v-if="form.errors.agree_to_terms" class="text-red-500 text-xs mt-2">{{
                            form.errors.agree_to_terms }}</p>
                    </div>

                    <!-- Кнопки -->
                    <div class="flex justify-end gap-3 pt-2">
                        <Link :href="route('olympiads.show', olympiad.slug)"
                            class="px-5 py-2 text-sm text-gray-500 hover:text-gray-700 transition">
                        Отмена
                        </Link>
                        <Button @click="submit" type="submit" variant="primary" :loading="form.processing"
                            :disabled="!form.agree_to_terms || !form.education_manager_id">
                            {{ form.processing ? 'Отправка...' : 'Отправить заявку' }}
                        </Button>
                    </div>
                </div>

                <!-- Правая колонка -->
                <div class="space-y-4">
                    <!-- Об олимпиаде -->
                    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                        <div class="flex items-center gap-2 mb-3">
                            <i class="fas fa-trophy text-indigo-500 text-sm"></i>
                            <h3 class="font-medium text-gray-800 text-sm">Об олимпиаде</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-gray-400 text-xs">Направление</p>
                                <p class="text-gray-700">{{ olympiad.direction?.name || '—' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Регистрация до</p>
                                <p class="text-amber-600 font-medium">{{ formatDate(olympiad.reg_end) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Дата проведения</p>
                                <p class="text-gray-700">{{ formatDate(olympiad.start_date) }} — {{
                                    formatDate(olympiad.end_date) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Документы -->
                    <div class="bg-gradient-to-br from-indigo-50/50 to-white rounded-xl border border-indigo-100 p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-file-alt text-indigo-500 text-sm"></i>
                            </div>
                            <h3 class="font-medium text-gray-800">Будут сформированы</h3>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3 p-2 rounded-lg bg-white/80">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-500 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700">Согласие на обработку ПД</span>
                            </div>
                            <div class="flex items-center gap-3 p-2 rounded-lg bg-white/80">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-500 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700">Заявка на участие</span>
                            </div>
                            <div class="flex items-center gap-3 p-2 rounded-lg bg-white/80">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-500 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700">Заявление от руководителя</span>
                            </div>
                        </div>
                    </div>

                    <!-- Совет -->
                    <div class="bg-gray-50/50 rounded-xl border border-gray-100 p-4">
                        <div class="flex gap-2">
                            <i class="fas fa-shield-alt text-indigo-400 text-sm"></i>
                            <p class="text-xs text-gray-500">
                                Все данные защищены и не будут переданы третьим лицам
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
