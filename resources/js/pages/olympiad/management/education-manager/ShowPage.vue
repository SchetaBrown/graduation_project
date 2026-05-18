<script setup>
import { ref, computed, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../../../layouts/AppLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';
import Status from '../../../../components/other/StatusBadge.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    applications: {
        type: Object,
        default: () => ({ data: [], links: [], total: 0 })
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const contestFilter = ref(props.filters.contest_type || '');
const searchTimeout = ref(null);

const selectedApplications = ref([]);
const selectAll = ref(false);

// Модальное окно для общежития
const showHotelModal = ref(false);
const selectedGroup = ref(null);
const hotelForm = useForm({
    needs_hotel: false,
    check_in: '',
    check_out: ''
});

const bulkForm = useForm({
    application_ids: [],
    action: null,
    contest_type: null
});

const paginationLinks = computed(() => props.applications?.links || []);

const getDocumentsByType = (documents) => {
    if (!documents || documents.length === 0) return [];
    return documents.map(doc => ({
        id: doc.id,
        name: doc.type === 'pd_consent' ? 'Согласие на обработку ПД' :
            doc.type === 'group_application' ? 'Заявка на участие' :
                doc.type === 'manager_application' ? 'Заявка руководителя' : 'Документ',
        path: doc.path,
        type: doc.type,
        status: doc.status
    }));
};

const applyFilters = () => {
    const params = {};
    if (search.value) params.search = search.value;
    if (statusFilter.value) params.status = statusFilter.value;
    if (contestFilter.value) params.contest_type = contestFilter.value;

    router.get(route('olympiad.applications.education-manager.show', { olympiad: props.olympiad.slug }), params, {
        preserveState: true,
        preserveScroll: true
    });

    selectedApplications.value = [];
    selectAll.value = false;
};

const onSearchInput = () => {
    if (searchTimeout.value) clearTimeout(searchTimeout.value);
    searchTimeout.value = setTimeout(() => applyFilters(), 500);
};

const resetFilters = () => {
    search.value = '';
    statusFilter.value = '';
    contestFilter.value = '';
    applyFilters();
};

const toggleSelectAll = () => {
    if (selectAll.value) {
        selectedApplications.value = props.applications.data.map(app => app.id);
    } else {
        selectedApplications.value = [];
    }
};

const updateSelectAll = () => {
    selectAll.value = selectedApplications.value.length === props.applications.data.length;
};

const openHotelModal = (application) => {
    selectedGroup.value = application;
    hotelForm.needs_hotel = application.group?.needs_hotel || false;
    hotelForm.check_in = application.group?.check_in || '';
    hotelForm.check_out = application.group?.check_out || '';
    showHotelModal.value = true;
};

const saveHotelInfo = () => {
    if (hotelForm.needs_hotel && (!hotelForm.check_in || !hotelForm.check_out)) {
        alert('Укажите дату и время заезда и отъезда');
        return;
    }

    hotelForm.put(route('olympiad.applications.education-manager.update-hotel', {
        olympiad: props.olympiad.slug,
        group: selectedGroup.value.group?.id
    }), {
        preserveScroll: true,
        onSuccess: () => {
            showHotelModal.value = false;
            hotelForm.reset();
        }
    });
};

const bulkUpdateStatus = (status) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    let rejectReasonText = null;
    if (status === 'rejected') {
        rejectReasonText = prompt('Укажите причину отклонения для выбранных заявок:');
        if (!rejectReasonText) {
            alert('Необходимо указать причину отклонения');
            return;
        }
    }

    const action = status === 'approved' ? 'принять' : 'отклонить';
    const confirmMessage = rejectReasonText
        ? `Вы уверены, что хотите ${action} ${selectedApplications.value.length} заявок по причине: "${rejectReasonText}"?`
        : `Вы уверены, что хотите ${action} ${selectedApplications.value.length} заявок?`;

    if (confirm(confirmMessage)) {
        const applicationsData = selectedApplications.value.map(appId => {
            const app = props.applications.data.find(a => a.id === appId);
            return {
                id: appId,
                contest_status: app?.contest_status || 'in_contest'
            };
        });

        const formData = {
            applications: applicationsData,
            education_manager_approved: status === 'approved'
        };

        if (status === 'rejected' && rejectReasonText) {
            formData.education_manager_reject_reason = rejectReasonText;
        }

        const bulkForm = useForm(formData);
        bulkForm.post(route('olympiad.applications.education-manager.bulk-update', { olympiad: props.olympiad.slug }), {
            preserveScroll: true,
            onSuccess: () => {
                selectedApplications.value = [];
                selectAll.value = false;
            }
        });
    }
};

const bulkUpdateContestType = (contestType) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    const typeText = contestType === 'in_contest' ? 'в конкурсе' : 'вне конкурса';
    if (confirm(`Вы уверены, что хотите перевести ${selectedApplications.value.length} заявок в статус "${typeText}"?`)) {
        const applicationsData = selectedApplications.value.map(appId => {
            const app = props.applications.data.find(a => a.id === appId);
            return {
                id: appId,
                contest_status: contestType,
                education_manager_approved: app?.status === 'approved'
            };
        });

        const bulkForm = useForm({ applications: applicationsData });
        bulkForm.post(route('olympiad.applications.education-manager.bulk-update', { olympiad: props.olympiad.slug }), {
            preserveScroll: true,
            onSuccess: () => {
                selectedApplications.value = [];
                selectAll.value = false;
            }
        });
    }
};

const updateApplicationStatus = (application, status) => {
    if (application.contest_status === 'out_of_contest') {
        alert('Заявки вне конкурса не могут быть приняты или отклонены');
        return;
    }

    let confirmMessage = '';
    let formData = {
        contest_status: application.contest_status,
        education_manager_approved: status === 'approved'
    };

    if (status === 'approved') {
        confirmMessage = `Вы уверены, что хотите ПРИНЯТЬ заявку участника "${getFullName(application)}"?`;
    } else {
        const rejectReason = prompt('Укажите причину отклонения заявки:');
        if (!rejectReason) {
            alert('Необходимо указать причину отклонения');
            return;
        }
        formData.education_manager_reject_reason = rejectReason;
        confirmMessage = `Вы уверены, что хотите ОТКЛОНИТЬ заявку "${getFullName(application)}" по причине: "${rejectReason}"?`;
    }

    if (confirm(confirmMessage)) {
        const form = useForm(formData);
        form.put(route('olympiad.applications.education-manager.update', {
            olympiad: props.olympiad.slug,
            application: application.id
        }), {
            preserveScroll: true
        });
    }
};

const updateContestType = (application, contestType) => {
    const form = useForm({
        contest_status: contestType,
        education_manager_approved: contestType === 'in_contest'
    });
    form.put(route('olympiad.applications.education-manager.update', {
        olympiad: props.olympiad.slug,
        application: application.id
    }), {
        preserveScroll: true
    });
};

const getFullName = (application) => {
    const user = application.participant?.user;
    if (!user) return '—';
    return `${user.surname || ''} ${user.name || ''} ${user.patronymic || ''}`.trim() || '—';
};

const canChangeStatus = (application) => {
    return application.contest_status !== 'out_of_contest';
};

watch(selectedApplications, updateSelectAll, { deep: true });
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Заявки участников</h1>
                <p class="text-gray-500">Олимпиада: {{ olympiad.name }}</p>
            </div>

            <!-- Фильтры -->
            <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" v-model="search" @input="onSearchInput"
                            placeholder="Поиск по имени или email..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="w-full md:w-48">
                        <select v-model="statusFilter" @change="applyFilters"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Все статусы</option>
                            <option value="pending_education_manager">На рассмотрении</option>
                            <option value="approved">Принятые</option>
                            <option value="rejected">Отклоненные</option>
                        </select>
                    </div>
                    <div class="w-full md:w-48">
                        <select v-model="contestFilter" @change="applyFilters"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Все типы</option>
                            <option value="in_contest">В конкурсе</option>
                            <option value="out_of_contest">Вне конкурса</option>
                        </select>
                    </div>
                    <button @click="resetFilters"
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Сбросить
                    </button>
                </div>
            </div>

            <!-- Массовые действия -->
            <div v-if="selectedApplications.length > 0"
                class="bg-indigo-50 rounded-xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                <div class="text-sm text-indigo-700">
                    <i class="fas fa-check-circle mr-1"></i>
                    Выбрано заявок: <span class="font-bold">{{ selectedApplications.length }}</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button @click="bulkUpdateContestType('in_contest')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                        В конкурсе
                    </button>
                    <button @click="bulkUpdateContestType('out_of_contest')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                        Вне конкурса
                    </button>
                    <button @click="bulkUpdateStatus('approved')"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                        Принять
                    </button>
                    <button @click="bulkUpdateStatus('rejected')"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                        Отклонить
                    </button>
                </div>
            </div>

            <!-- Карточки -->
            <div v-if="applications && applications.data.length > 0"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <div v-for="application in applications.data" :key="application.id"
                    class="bg-white rounded-xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col h-full relative">

                    <div class="absolute top-3 left-3 z-10">
                        <input type="checkbox" :value="application.id" v-model="selectedApplications"
                            @change="updateSelectAll"
                            class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer">
                    </div>

                    <div class="p-4 border-b border-gray-100 bg-gray-50/50 pl-10">
                        <div class="flex items-center justify-between">
                            <Status :status="application.contest_status" :show-icon="true" />
                            <Status :status="application.status" :show-icon="true" />
                        </div>
                    </div>

                    <div class="p-5 flex-1">
                        <h3 class="text-base font-bold text-gray-900 mb-3 line-clamp-2">
                            {{ getFullName(application) }}
                        </h3>

                        <div class="space-y-2 text-sm">
                            <div class="flex items-start gap-2 text-gray-500">
                                <i class="fas fa-envelope w-3.5 text-gray-400 mt-0.5"></i>
                                <span class="break-all">{{ application.participant?.user?.email || '—' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-500">
                                <i class="fas fa-university w-3.5 text-gray-400"></i>
                                <span>{{ application.participant?.education_school?.short_name || '—' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-500">
                                <i class="fas fa-graduation-cap w-3.5 text-gray-400"></i>
                                <span>{{ application.participant?.education_direction?.name || '—' }}</span>
                            </div>
                        </div>

                        <!-- Документы руководителя группы -->
                        <div v-if="application.group?.consent_document || application.group?.application_document"
                            class="mt-4 pt-3 border-t border-gray-100">
                            <p class="text-xs font-medium text-gray-500 mb-2 flex items-center gap-1">
                                <i class="fas fa-users"></i>
                                Документы руководителя:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <a v-if="application.group?.consent_document"
                                   :href="`/storage/${application.group.consent_document.path}`" target="_blank"
                                   class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg hover:bg-indigo-50 transition text-sm">
                                    <i class="fas fa-file-pdf text-red-500"></i>
                                    Согласие на обработку ПД
                                </a>
                                <a v-if="application.group?.application_document"
                                   :href="`/storage/${application.group.application_document.path}`" target="_blank"
                                   class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg hover:bg-indigo-50 transition text-sm">
                                    <i class="fas fa-file-alt text-blue-500"></i>
                                    Заявка руководителя
                                </a>
                            </div>
                        </div>

                        <!-- Документы участника -->
                        <div v-if="application.participant?.user?.documents && application.participant.user.documents.length > 0"
                            class="mt-4 pt-3 border-t border-gray-100">
                            <p class="text-xs font-medium text-gray-500 mb-2 flex items-center gap-1">
                                <i class="fas fa-user"></i>
                                Документы участника:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <a v-for="doc in application.participant?.user?.documents" :key="doc.id"
                                    :href="`/storage/${doc.path}`" target="_blank"
                                    class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg hover:bg-indigo-50 transition text-sm">
                                    <i class="fas fa-file-pdf text-red-500"></i>
                                    {{ doc.name }}
                                </a>
                            </div>
                        </div>

                        <!-- Кнопка общежития -->
                        <button
                            v-if="application.group"
                            @click="openHotelModal(application)"
                            class="mt-3 text-sm text-indigo-500 hover:text-indigo-600 font-medium flex items-center gap-1">
                            <i class="fas fa-hotel"></i>
                            {{ application.group?.needs_hotel ? 'Изменить данные общежития' : 'Указать потребность в общежитии' }}
                        </button>
                    </div>

                    <div class="p-4 border-t border-gray-100 bg-gray-50/50 space-y-3">
                        <div class="flex gap-2">
                            <button @click="updateContestType(application, 'in_contest')" :class="[
                                'flex-1 px-3 py-1.5 rounded-lg text-sm font-medium transition',
                                application.contest_status === 'in_contest'
                                    ? 'bg-blue-600 text-white'
                                    : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50'
                            ]">
                                В конкурсе
                            </button>
                            <button @click="updateContestType(application, 'out_of_contest')" :class="[
                                'flex-1 px-3 py-1.5 rounded-lg text-sm font-medium transition',
                                application.contest_status === 'out_of_contest'
                                    ? 'bg-purple-600 text-white'
                                    : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50'
                            ]">
                                Вне конкурса
                            </button>
                        </div>

                        <div class="flex gap-2">
                            <template v-if="canChangeStatus(application)">
                                <button @click="updateApplicationStatus(application, 'approved')"
                                    class="flex-1 px-3 py-1.5 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-medium text-sm">
                                    Принять
                                </button>
                                <button @click="updateApplicationStatus(application, 'rejected')"
                                    class="flex-1 px-3 py-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-medium text-sm">
                                    Отклонить
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="bg-white rounded-xl shadow-sm p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-500 text-lg">Заявки не найдены</p>
                <p class="text-gray-400 text-sm mt-2">Попробуйте изменить параметры фильтрации</p>
            </div>

            <Pagination :links="applications.links" />
        </div>

        <!-- Модальное окно для общежития -->
        <div v-if="showHotelModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hotel text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Общежитие</h3>
                        <p class="text-sm text-gray-500">{{ selectedGroup?.participant?.user?.surname }} {{ selectedGroup?.participant?.user?.name }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" v-model="hotelForm.needs_hotel" class="w-5 h-5 text-indigo-600 rounded">
                        <span class="text-gray-700">Нужно общежитие</span>
                    </label>

                    <div v-if="hotelForm.needs_hotel">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время заезда</label>
                            <input type="datetime-local" v-model="hotelForm.check_in"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время отъезда</label>
                            <input type="datetime-local" v-model="hotelForm.check_out"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 justify-end mt-6">
                    <button @click="showHotelModal = false" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Отмена
                    </button>
                    <button @click="saveHotelInfo" :disabled="hotelForm.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50">
                        Сохранить
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
