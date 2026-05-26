<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../../../layouts/AppLayout.vue';
import GroupCard from '../../../../components/groups/GroupCard.vue';
import RejectModal from '../../../../components/modals/application/RejectModal.vue';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    groups: {
        type: Array,
        default: () => []
    }
});

const showRejectModal = ref(false);
const rejectContext = ref({
    type: null,
    data: null,
    callback: null
});

const expandedGroups = ref([]);
const expandedParticipants = ref([]);

const getDocumentTitle = (type) => {
    const titles = {
        'participant_application': 'Заявление на участие',
        'participant_consent': 'Согласие на обработку персональных данных',
        'manager_application': 'Заявка руководителя',
        'manager_consent': 'Согласие руководителя на обработку ПД'
    };
    return titles[type] || type || 'Документ';
};

const openRejectModal = (type, data, callback) => {
    rejectContext.value = { type, data, callback };
    showRejectModal.value = true;
};

const handleRejectConfirm = (reason) => {
    if (rejectContext.value.callback) {
        rejectContext.value.callback(rejectContext.value.data, reason);
    }
    showRejectModal.value = false;
};

const toggleGroup = (groupId) => {
    const index = expandedGroups.value.indexOf(groupId);
    if (index === -1) expandedGroups.value.push(groupId);
    else expandedGroups.value.splice(index, 1);
};

const toggleParticipant = (participantId) => {
    const index = expandedParticipants.value.indexOf(participantId);
    if (index === -1) expandedParticipants.value.push(participantId);
    else expandedParticipants.value.splice(index, 1);
};

// Обновление статуса группы
const updateGroupStatus = (group, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('group', group, (data, reason) => {
            updateGroupStatus(data, 'rejected', reason);
        });
        return;
    }

    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad-manager.groups.update', { group: group.id }), { preserveScroll: true });
};

// Массовое обновление
const bulkUpdateGroupStatus = (group, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('bulk', group, (data, reason) => {
            bulkUpdateGroupStatus(data, 'rejected', reason);
        });
        return;
    }

    const formData = { group: group.id, status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.applications.olympiad-manager.updateBulk', {
        olympiad: props.olympiad.slug,
        group: group.id
    }), { preserveScroll: true });
};

// Обновление статуса документа руководителя
const updateManagerDocumentStatus = (group, document, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('document', { group, document }, (data, reason) => {
            updateManagerDocumentStatus(data.group, data.document, 'rejected', reason);
        });
        return;
    }

    const form = useForm({
        document_id: document.id,
        status: status === 'approved' ? 'approved' : 'rejected',
        olympiad_manager_reject_reason: rejectReason,
        type: 'manager'
    });
    form.post(route('olympiad.applications.education-manager.update-document-status', {
        olympiad: props.olympiad.slug,
        group: group.id
    }), { preserveScroll: true });
};

// Обновление статуса документа участника
const updateParticipantDocumentStatus = (participant, document, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('document', { participant, document }, (data, reason) => {
            updateParticipantDocumentStatus(data.participant, data.document, 'rejected', reason);
        });
        return;
    }

    const form = useForm({
        document_id: document.id,
        olympiad_manager_approved: status === 'approved',
        olympiad_manager_reject_reason: rejectReason,
    });
    form.patch(route('olympiad-manager.olympiad-application-documents.update', {
        document: document.id
    }), { preserveScroll: true });
};

// Обновление статуса участника - получаем application напрямую
const updateParticipantStatus = (participant, applicationId, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('participant', { participant, applicationId }, (data, reason) => {
            updateParticipantStatus(data.participant, data.applicationId, 'rejected', reason);
        });
        return;
    }

    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.applications.olympiad-manager.update', {
        olympiad: props.olympiad.slug,
        application: applicationId
    }), { preserveScroll: true });
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Управление группами</h1>
                <p class="text-gray-500">Олимпиада: {{ olympiad.name }}</p>
            </div>

            <div v-if="groups && groups.length > 0" class="space-y-4">
                <GroupCard v-for="group in groups" :key="group.id" :group="group"
                    :expanded="expandedGroups.includes(group.id)" :expanded-participants="expandedParticipants"
                    :get-document-title="getDocumentTitle" :olympiad-id="olympiad.id" @toggle="toggleGroup(group.id)"
                    @bulk-approve="bulkUpdateGroupStatus(group, 'approved')"
                    @bulk-reject="bulkUpdateGroupStatus(group, 'rejected')"
                    @approve-manager-doc="(doc) => updateManagerDocumentStatus(group, doc, 'approved')"
                    @reject-manager-doc="(doc) => updateManagerDocumentStatus(group, doc, 'rejected')"
                    @toggle-participant="toggleParticipant"
                    @approve-participant="(participant, application) => updateParticipantStatus(participant, application, 'approved')"
                    @reject-participant="(participant, application) => updateParticipantStatus(participant, application, 'rejected')"
                    @approve-participant-doc="(participant, doc) => updateParticipantDocumentStatus(participant, doc, 'approved')"
                    @reject-participant-doc="(participant, doc) => updateParticipantDocumentStatus(participant, doc, 'rejected')" />
            </div>

            <div v-else class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                <i class="fas fa-users text-4xl text-gray-300 mb-3 block"></i>
                <p class="text-gray-500">Группы не найдены</p>
            </div>
        </div>

        <RejectModal :show="showRejectModal"
            :title="rejectContext.type === 'group' ? 'Отклонение группы' : rejectContext.type === 'participant' ? 'Отклонение заявки участника' : 'Отклонение документа'"
            :subtitle="rejectContext.type === 'bulk' ? 'Отклонение всех заявок группы' : 'Укажите причину отклонения'"
            @close="showRejectModal = false" @confirm="handleRejectConfirm" />
    </AppLayout>
</template>
