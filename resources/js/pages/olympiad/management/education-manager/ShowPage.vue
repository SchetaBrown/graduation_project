<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../../../layouts/AppLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';
import ApplicationsFilter from '../../../../components/forms/filters/application/ApplicationsFilter.vue';
import BulkActionsBar from '../../../../components/bulk-actions/BulkActionsBar.vue';
import ApplicationParticipantCard from '../../../../components/cards/application/ApplicationParticipantCard.vue';
import UploadManagerDocumentModal from '../../../../components/modals/education-manager/UploadManagerDocumentModal.vue';
import RejectModal from '../../../../components/modals/application/RejectModal.vue';
import ConfirmModal from '../../../../components/modals/ConfirmModal.vue';
import EmptyState from '../../../../components/empty-states/EmptyState.vue';
import EducationManagerDocuments from '../../../../components/sections/EducationManagerDocuments.vue';
import EducationManagerHotel from '../../../../components/forms/hotel/EducationManagerHotel.vue';
import PrimaryButton from '../../../../components/buttons/PrimaryButton.vue';
import DangerButton from '../../../../components/buttons/DangerButton.vue';
import SecondaryButton from '../../../../components/buttons/SecondaryButton.vue';

const props = defineProps({
    olympiad: Object,
    statuses: Object,
    applications: Object,
    filters: Object,
    group: Object,
    education_manager_documents: Object
});

const selectedApplications = ref([]);
const showManagerDocModal = ref(false);
const showRejectModal = ref(false);
const showConfirmModal = ref(false);
const selectedApplication = ref(null);
const selectedDocument = ref(null);
const rejectCallback = ref(null);
const confirmCallback = ref(null);
const confirmConfig = ref({
    title: 'Подтверждение',
    message: 'Вы уверены?',
    type: 'warning'
});

const hotelForm = useForm({
    needs_hotel: props.group?.needs_hotel || false,
    participant_count: props.group?.participants_count || 1,
    check_in: props.group?.check_in || '',
    check_out: props.group?.check_out || ''
});

const managerDocForm = useForm({
    file: null,
    type: null,
    group_id: props.group?.id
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

const canBulkChangeStatus = computed(() => {
    if (selectedApplications.value.length === 0) return false;
    const hasProcessed = props.applications.data.some(app =>
        selectedApplications.value.includes(app.id) && app.status !== 'pending_education_manager'
    );
    return !hasProcessed;
});

const handleUploadDocument = (application, documentType) => {
    openUploadDocumentModal(application, documentType);
};

const handleUpdateContest = (application, contestStatus) => {
    updateContestStatus(application, contestStatus);
};

const handleApprove = (application) => {
    updateApplicationStatus(application, 'pending_olympiad_manager');
};

const handleReject = (application) => {
    openRejectModalForApplication(application, (app, reason) => {
        updateApplicationStatus(app, 'rejected', reason);
    });
};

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

const saveHotelInfo = (formData) => {
    const form = useForm({
        needs_hotel: formData.needs_hotel,
        participant_count: formData.participant_count,
        check_in: formData.check_in,
        check_out: formData.check_out
    });

    form.patch(route('olympiad.applications.education-manager.update-hotel', {
        olympiad: props.olympiad.slug,
        group: props.group?.id
    }), {
        preserveScroll: true,
        onSuccess: () => {
            hotelForm.needs_hotel = formData.needs_hotel;
            hotelForm.participant_count = formData.participant_count;
            hotelForm.check_in = formData.check_in;
            hotelForm.check_out = formData.check_out;
        }
    });
};

const openManagerDocModal = (documentType, document = null) => {
    let mappedType = documentType;

    const validTypes = ['manager_consent', 'manager_application', 'manager_participant_order'];

    if (!validTypes.includes(mappedType)) {
        console.error('Неверный тип документа:', mappedType);
        return;
    }

    managerDocForm.type = mappedType;
    managerDocForm.file = null;
    managerDocForm.clearErrors();
    selectedDocument.value = document;
    showManagerDocModal.value = true;
};

const onManagerFileChange = (event) => {
    if (event.target.files.length > 0) {
        managerDocForm.file = event.target.files[0];
        managerDocForm.clearErrors('file');
    }
};

const uploadManagerDocument = () => {
    if (!managerDocForm.file) {
        managerDocForm.setError('file', 'Выберите файл для загрузки');
        return;
    }

    const formData = new FormData();
    formData.append('file', managerDocForm.file);
    formData.append('type', managerDocForm.type);
    formData.append('group_id', props.group?.id);
    formData.append('_method', 'PATCH');

    const url = selectedDocument.value
        ? route('olympiad.applications.education-manager.update-document', {
            olympiad: props.olympiad.slug,
            document: selectedDocument.value
        })
        : route('olympiad.applications.education-manager.update-document', {
            olympiad: props.olympiad.slug,
            document: selectedDocument.value
        });

    managerDocForm.patch(url, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            showManagerDocModal.value = false;
            managerDocForm.reset();
            selectedDocument.value = null;
        }
    });
};

const updateContestStatus = (application, contestStatus) => {
    openConfirmModal({
        title: 'Изменение статуса участия',
        message: `Вы уверены, что хотите перевести заявку в статус "${contestStatus === 'in_contest' ? 'В конкурсе' : 'Вне конкурса'}"?`,
        type: 'warning',
        confirmText: 'Изменить'
    }, () => {
        const form = useForm({ contest_status: contestStatus });
        form.patch(route('olympiad.applications.education-manager.update-contest-status', {
            olympiad: props.olympiad.slug,
            application: application.id
        }), { preserveScroll: true });
    });
};

const bulkUpdateContestStatus = (contestStatus) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    const typeText = contestStatus === 'in_contest' ? 'в конкурсе' : 'вне конкурса';
    openConfirmModal({
        title: 'Массовое изменение статуса участия',
        message: `Вы уверены, что хотите перевести ${selectedApplications.value.length} заявок в статус "${typeText}"?`,
        type: 'warning',
        confirmText: 'Изменить'
    }, () => {
        const form = useForm({
            application_ids: selectedApplications.value,
            contest_status: contestStatus
        });
        form.patch(route('olympiad.applications.education-manager.update-bulk-contest-status', {
            olympiad: props.olympiad.slug
        }), {
            preserveScroll: true,
            onSuccess: () => { selectedApplications.value = []; }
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
            message: `Вы уверены, что хотите принять заявку?`,
            type: 'success',
            confirmText: 'Принять'
        }, () => {
            executeUpdateStatus(application, 'pending_olympiad_manager', null);
        });
    } else if (status === 'rejected') {
        if (rejectReason) {
            executeUpdateStatus(application, 'rejected', rejectReason);
        } else {
            openRejectModalForApplication(application, (app, reason) => {
                updateApplicationStatus(app, 'rejected', reason);
            });
        }
    }
};

const executeUpdateStatus = (application, status, rejectReason = null) => {
    const formData = { status, contest_status: application.contest_status };
    if (status === 'rejected' && rejectReason) {
        formData.education_manager_reject_reason = rejectReason;
    }

    const form = useForm(formData);
    form.put(route('olympiad.applications.education-manager.update', {
        olympiad: props.olympiad.slug,
        application: application.id
    }), { preserveScroll: true });
};

const bulkUpdateStatus = (status) => {
    if (selectedApplications.value.length === 0) {
        alert('Выберите хотя бы одну заявку');
        return;
    }

    if (!canBulkChangeStatus.value) {
        alert('Среди выбранных заявок есть уже обработанные. Массовое действие недоступно');
        return;
    }

    if (status === 'rejected') {
        openRejectModalForBulk((reason) => {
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
    bulkForm.patch(route('olympiad.applications.education-manager.update-bulk', {
        olympiad: props.olympiad.slug
    }), {
        preserveScroll: true,
        onSuccess: () => { selectedApplications.value = []; }
    });
};

const openRejectModalForApplication = (application, callback) => {
    selectedApplication.value = application;
    rejectCallback.value = callback;
    showRejectModal.value = true;
};

const openRejectModalForBulk = (callback) => {
    selectedApplication.value = null;
    rejectCallback.value = callback;
    showRejectModal.value = true;
};

const canChangeStatus = (application) => {
    return application.contest_status !== 'out_of_contest' && application.status === 'pending_education_manager';
};

const canShowContestButtons = (application) => {
    return application.status !== 'pending_olympiad_manager' && application.status !== 'rejected';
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

            <!-- Документы руководителя -->
            <EducationManagerDocuments :education_manager_documents="education_manager_documents"
                @upload-document="openManagerDocModal" />

            <!-- Общежитие -->
            <EducationManagerHotel :hotel-form="hotelForm" :processing="hotelForm.processing" @save="saveHotelInfo" />

            <!-- Массовые действия -->
            <div class="flex gap-2 mb-4">
                <BulkActionsBar v-if="selectedApplications.length > 0" :count="selectedApplications.length"
                    @update-contest="bulkUpdateContestStatus" :bulk-approve-disabled="!canBulkChangeStatus"
                    :bulk-reject-disabled="!canBulkChangeStatus"
                    @bulk-approve="bulkUpdateStatus('pending_olympiad_manager')"
                    @bulk-reject="bulkUpdateStatus('rejected')" />
            </div>

            <!-- Заявки участников (карточки на всю ширину) -->
            <div v-if="applications?.data?.length > 0" class="space-y-5">
                <ApplicationParticipantCard v-for="application in applications.data" :key="application.id"
                    :application="application" :selected="selectedApplications.includes(application.id)" @toggle-select="selectedApplications.includes(application.id)
                        ? selectedApplications = selectedApplications.filter(id => id !== application.id)
                        : selectedApplications.push(application.id)"
                    @update-contest="(contestStatus) => handleUpdateContest(application, contestStatus)"
                    @approve="() => handleApprove(application)" @reject="() => handleReject(application)"
                    @upload-document="(documentType) => handleUploadDocument(application, documentType)" />
            </div>

            <EmptyState v-else icon="fas fa-file-alt" title="Заявки не найдены"
                description="Попробуйте изменить параметры фильтрации" />

            <Pagination :links="applications.links" />
        </div>

        <UploadManagerDocumentModal :show="showManagerDocModal"
            :title="managerDocForm.type === 'manager_application' ? 'Загрузка заявки руководителя' : managerDocForm.type === 'manager_consent' ? 'Загрузка согласия руководителя' : 'Загрузка приказа'"
            :file="managerDocForm.file"
            :errors="managerDocForm.errors" :processing="managerDocForm.processing" @close="showManagerDocModal = false"
            @file-change="onManagerFileChange" @upload="uploadManagerDocument" />

        <RejectModal :show="showRejectModal" @close="showRejectModal = false" @confirm="handleReject" />

        <ConfirmModal :show="showConfirmModal" :title="confirmConfig.title" :message="confirmConfig.message"
            :type="confirmConfig.type" :confirm-text="confirmConfig.confirmText" @close="showConfirmModal = false"
            @confirm="handleConfirm" />
    </AppLayout>
</template>
