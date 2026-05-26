<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../../../layouts/AppLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';
import ApplicationsFilter from '../../../../components/forms/filters/application/ApplicationsFilter.vue';
import BulkActionsBar from '../../../../components/bulk-actions/BulkActionsBar.vue';
import ApplicationCard from '../../../../components/cards/application/ApplicationParticipantCard.vue';
import HotelModal from '../../../../components/modals/HotelModal.vue';
import RejectModal from '../../../../components/modals/application/RejectModal.vue';
import ConfirmModal from '../../../../components/modals/ConfirmModal.vue';
import EmptyState from '../../../../components/empty-states/EmptyState.vue';
import PrimaryButton from '../../../../components/buttons/PrimaryButton.vue';
import DangerButton from '../../../../components/buttons/DangerButton.vue';
import SecondaryButton from '../../../../components/buttons/SecondaryButton.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    statuses: {
        type: Object,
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

const selectedApplications = ref([]);
const showHotelModal = ref(false);
const showRejectModal = ref(false);
const showConfirmModal = ref(false);
const selectedApplication = ref(null);
const rejectCallback = ref(null);
const confirmCallback = ref(null);
const confirmConfig = ref({
    title: 'Подтверждение',
    message: 'Вы уверены?',
    type: 'warning'
});

const hotelForm = useForm({
    needs_hotel: false,
    check_in: '',
    check_out: ''
});

const selectAll = computed({
    get: () => selectedApplications.value.length === props.applications.data.length && props.applications.data.length > 0,
    set: (value) => {
        if (value) {
            selectedApplications.value = props.applications.data.map(app => app.id);
        } else {
            selectedApplications.value = [];
        }
    }
});

const openConfirmModal = (config, callback) => {
    confirmConfig.value = { ...confirmConfig.value, ...config };
    confirmCallback.value = callback;
    showConfirmModal.value = true;
};

const handleConfirm = () => {
    if (confirmCallback.value) {
        confirmCallback.value();
    }
};

const openHotelModal = (application) => {
    selectedApplication.value = application;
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
        group: selectedApplication.value.group?.id
    }), {
        preserveScroll: true,
        onSuccess: () => {
            showHotelModal.value = false;
            hotelForm.reset();
        }
    });
};

const openRejectModal = (application, callback) => {
    selectedApplication.value = application;
    rejectCallback.value = callback;
    showRejectModal.value = true;
};

const handleReject = (reason) => {
    if (rejectCallback.value) {
        rejectCallback.value(selectedApplication.value, reason);
    }
};

const bulkUpdateStatus = (status) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    if (status === 'rejected') {
        openRejectModal(null, (data, reason) => {
            processBulkUpdate('rejected', reason);
        });
    } else {
        openConfirmModal({
            title: 'Массовое принятие заявок',
            message: `Вы уверены, что хотите принять ${selectedApplications.value.length} заявок?`,
            type: 'success',
            confirmText: 'Принять'
        }, () => {
            processBulkUpdate('pending_olympiad_manager');
        });
    }
};

const processBulkUpdate = (status, rejectReasonText = null) => {
    const formData = {
        application_ids: selectedApplications.value,
        status: status
    };

    if (status === 'rejected' && rejectReasonText) {
        formData.education_manager_reject_reason = rejectReasonText;
    }

    const bulkForm = useForm(formData);
    bulkForm.patch(route('olympiad.applications.education-manager.update-bulk', { olympiad: props.olympiad.slug }), {
        preserveScroll: true,
        onSuccess: () => {
            selectedApplications.value = [];
        }
    });
};

const bulkUpdateContestType = (contestType) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    const typeText = contestType === 'in_contest' ? 'в конкурсе' : 'вне конкурса';
    openConfirmModal({
        title: 'Изменение статуса участия',
        message: `Вы уверены, что хотите перевести ${selectedApplications.value.length} заявок в статус "${typeText}"?`,
        type: 'warning',
        confirmText: 'Изменить'
    }, () => {

        const formData = {
            application_ids: selectedApplications.value,
            contest_status: contestType
        };

        const bulkForm = useForm(formData);
        bulkForm.patch(route('olympiad.applications.education-manager.update-bulk', { olympiad: props.olympiad.slug }), {
            preserveScroll: true,
            onSuccess: () => {
                selectedApplications.value = [];
            }
        });
    });
};

const updateApplicationStatus = (application, status, rejectReason = null) => {

    if (application.contest_status === 'out_of_contest') {
        alert('Заявки вне конкурса не могут быть приняты или отклонены');
        return;
    }

    if (status === 'pending_olympiad_manager') {
        openConfirmModal({
            title: 'Подтверждение принятия',
            message: `Вы уверены, что хотите принять заявку "${application.participant?.user?.surname} ${application.participant?.user?.name}"?`,
            type: 'success',
            confirmText: 'Принять'
        }, () => {
            executeUpdateStatus(application, 'pending_olympiad_manager', null);
        });
    }
    else if (status === 'rejected') {
        if (rejectReason) {
            executeUpdateStatus(application, 'rejected', rejectReason);
        } else {
            openRejectModal(application, (app, reason) => {
                updateApplicationStatus(app, 'rejected', reason);
            });
        }
    }
};

const executeUpdateStatus = (application, status, rejectReason = null) => {
    let formData = {
        contest_status: application.contest_status,
        education_manager_approved: status === 'pending_olympiad_manager'
    };

    if (status === 'rejected' && rejectReason) {
        formData.education_manager_reject_reason = rejectReason;
    }

    const form = useForm(formData);

    form.put(route('olympiad.applications.education-manager.update', {
        olympiad: props.olympiad.slug,
        application: application.id
    }), {
        preserveScroll: true
    });
};

const updateContestType = (application, contestType) => {
    const typeText = contestType === 'in_contest' ? 'в конкурсе' : 'вне конкурса';
    openConfirmModal({
        title: 'Изменение статуса участия',
        message: `Вы уверены, что хотите перевести заявку "${application.participant?.user?.surname} ${application.participant?.user?.name}" в статус "${typeText}"?`,
        type: 'warning',
        confirmText: 'Изменить'
    }, () => {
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
    });
};

const canChangeStatus = (application) => {
    return application.contest_status !== 'out_of_contest';
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Заявки участников</h1>
                <p class="text-gray-500">Олимпиада: {{ olympiad.name }}</p>
            </div>

            <ApplicationsFilter :olympiad-slug="olympiad.slug" :filters="filters" />

            <BulkActionsBar v-if="selectedApplications.length > 0" :count="selectedApplications.length"
                @update-contest="bulkUpdateContestType" @bulk-approve="bulkUpdateStatus('pending_olympiad_manager')"
                @bulk-reject="bulkUpdateStatus('rejected')" />

            <div v-if="applications?.data?.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <ApplicationCard v-for="application in applications.data" :key="application.id"
                    :application="application" :selected="selectedApplications.includes(application.id)" @toggle-select="selectedApplications.includes(application.id)
                        ? selectedApplications = selectedApplications.filter(id => id !== application.id)
                        : selectedApplications.push(application.id)" @hotel-click="openHotelModal(application)">

                    <template #documents>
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

                        <div v-if="application.olympiad_application_documents?.length > 0"
                            class="mt-4 pt-3 border-t border-gray-100">
                            <p class="text-xs font-medium text-gray-500 mb-2 flex items-center gap-1">
                                <i class="fas fa-user"></i>
                                Документы участника:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <a v-for="doc in application.olympiad_application_documents" :key="doc.id"
                                    :href="`/storage/${doc.document.path}`" target="_blank"
                                    class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg hover:bg-indigo-50 transition text-sm">
                                    <i class="fas fa-file-pdf text-red-500"></i>
                                    {{ doc.document.type === 'participant_application' ? 'Заявка на участие' : 'Согласие на обработку ПД' }}
                                </a>
                            </div>
                        </div>
                    </template>

                    <template #actions>
                        <div class="grid grid-cols-2 gap-2">
                            <SecondaryButton :is-active="application.contest_status === 'in_contest'"
                                active-class="bg-blue-600 text-white border-blue-600 hover:bg-blue-700"
                                @click="updateContestType(application, 'in_contest')" class="w-full">
                                В конкурсе
                            </SecondaryButton>
                            <SecondaryButton :is-active="application.contest_status === 'out_of_contest'"
                                active-class="bg-blue-600 text-white border-blue-600 hover:bg-blue-700"
                                @click="updateContestType(application, 'out_of_contest')" class="w-full">
                                Вне конкурса
                            </SecondaryButton>
                        </div>
                        <div v-if="canChangeStatus(application)" class="grid grid-cols-2 gap-2">
                            <PrimaryButton size="sm" class="bg-green-600 hover:bg-green-700 w-full justify-center"
                                @click="updateApplicationStatus(application, 'pending_olympiad_manager')">
                                <i class="fas fa-check mr-1"></i>
                                Принять
                            </PrimaryButton>
                            <DangerButton size="sm" class="w-full justify-center"
                                @click="openRejectModal(application, (app, reason) => updateApplicationStatus(app, 'rejected', reason))">
                                <i class="fas fa-times mr-1"></i>
                                Отклонить
                            </DangerButton>
                        </div>
                    </template>
                </ApplicationCard>
            </div>

            <EmptyState v-else icon="fas fa-file-alt" title="Заявки не найдены"
                description="Попробуйте изменить параметры фильтрации" />

            <Pagination :links="applications.links" />
        </div>

        <HotelModal :show="showHotelModal"
            :participant-name="`${selectedApplication?.participant?.user?.surname || ''} ${selectedApplication?.participant?.user?.name || ''}`.trim()"
            :initial-data="{
                needs_hotel: hotelForm.needs_hotel,
                check_in: hotelForm.check_in,
                check_out: hotelForm.check_out
            }" :processing="hotelForm.processing" @close="showHotelModal = false" @save="saveHotelInfo" />

        <RejectModal :show="showRejectModal" @close="showRejectModal = false" @confirm="handleReject" />

        <ConfirmModal :show="showConfirmModal" :title="confirmConfig.title" :message="confirmConfig.message"
            :type="confirmConfig.type" :confirm-text="confirmConfig.confirmText" @close="showConfirmModal = false"
            @confirm="handleConfirm" />
    </AppLayout>
</template>
