<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import OlympiadAppicationLayout from '../../../../layouts/OlympiadApplicationLayout.vue';
import Status from '../../../../components/other/StatusBadge.vue';
import RejectModal from '../../../../components/modals/application/RejectModal.vue';
import ConfirmModal from '../../../../components/modals/ConfirmModal.vue';

const props = defineProps({
    olympiad: Object,
    groups: {
        type: Object,
        default: () => ({ data: [] })
    }
});

// Проверка, можно ли редактировать (регистрация открыта)
const canEdit = computed(() => {
    return props.olympiad?.status === 'register_open';
});

const showRejectModal = ref(false);
const showConfirmModal = ref(false);
const rejectContext = ref({
    type: null,
    data: null,
    callback: null
});
const confirmContext = ref({
    title: 'Подтверждение',
    message: 'Вы уверены?',
    callback: null
});

const expandedGroups = ref([]);
const expandedApplications = ref([]);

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

const openConfirmModal = (title, message, callback) => {
    confirmContext.value = { title, message, callback };
    showConfirmModal.value = true;
};

const handleConfirm = () => {
    if (confirmContext.value.callback) {
        confirmContext.value.callback();
    }
    showConfirmModal.value = false;
};

const toggleGroup = (groupId) => {
    const index = expandedGroups.value.indexOf(groupId);
    if (index === -1) expandedGroups.value.push(groupId);
    else expandedGroups.value.splice(index, 1);
};

const toggleApplication = (appId) => {
    const index = expandedApplications.value.indexOf(appId);
    if (index === -1) expandedApplications.value.push(appId);
    else expandedApplications.value.splice(index, 1);
};

const getDocumentTitle = (type) => {
    const titles = {
        'participant_application': 'Заявление на участие',
        'participant_consent': 'Согласие на обработку ПД',
        'manager_application': 'Заявка на участие',
        'manager_consent': 'Согласие на обработку ПД',
        'manager_participant_order': 'Приказ от учебного заведения'
    };
    return titles[type] || 'Документ';
};

const getManagerDocumentTitle = (type) => {
    const titles = {
        'manager_application': 'Заявка на участие',
        'manager_consent': 'Согласие на обработку ПД',
        'manager_participant_order': 'Приказ от учебного заведения'
    };
    return titles[type] || type;
};

// Обновление статуса документа руководителя
const updateManagerDocumentStatus = (document, status) => {
    if (!canEdit.value) {
        alert('Редактирование недоступно');
        return;
    }

    if (status === 'rejected') {
        openRejectModal('document', document, (doc, reason) => {
            executeManagerDocumentUpdate(doc, 'rejected', reason);
        });
    } else {
        openConfirmModal(
            'Подтверждение',
            'Вы уверены, что хотите принять этот документ?',
            () => executeManagerDocumentUpdate(document, 'approved', null)
        );
    }
};

const executeManagerDocumentUpdate = (document, status, rejectReason = null) => {
    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update-manager-document', {
        olympiad: props.olympiad.slug,
        document: document.id
    }), { preserveScroll: true });
};

const bulkUpdateGroup = (group, status) => {
    if (!canEdit.value) {
        alert('Редактирование недоступно');
        return;
    }

    if (status === 'rejected') {
        openRejectModal('bulk', group, (data, reason) => {
            executeBulkGroupUpdate(data, 'rejected', reason);
        });
    } else {
        openConfirmModal(
            'Подтверждение',
            `Вы уверены, что хотите принять все заявки в группе "${group.education_manager?.full_name}"?`,
            () => executeBulkGroupUpdate(group, 'approved', null)
        );
    }
};

const executeBulkGroupUpdate = (group, status, rejectReason = null) => {
    const formData = { group_id: group.id, status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update-bulk', {
        olympiad: props.olympiad.slug,
        group: group.id
    }), { preserveScroll: true });
};

// Обновление статуса заявки
const updateApplicationStatus = (application, status) => {
    if (!canEdit.value) {
        alert('Редактирование недоступно');
        return;
    }

    if (status === 'rejected') {
        openRejectModal('application', application, (app, reason) => {
            executeApplicationUpdate(app, 'rejected', reason);
        });
    } else {
        openConfirmModal(
            'Подтверждение',
            `Вы уверены, что хотите принять заявку "${application.participant_full_name}"?`,
            () => executeApplicationUpdate(application, 'approved', null)
        );
    }
};

const executeApplicationUpdate = (application, status, rejectReason = null) => {
    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update', {
        olympiad: props.olympiad.slug,
        application: application.id
    }), { preserveScroll: true });
};

// Обновление статуса документа участника
const updateParticipantDocumentStatus = (document, status) => {
    if (!canEdit.value) {
        alert('Редактирование недоступно');
        return;
    }

    if (status === 'rejected') {
        openRejectModal('document', document, (doc, reason) => {
            executeParticipantDocumentUpdate(doc, 'rejected', reason);
        });
    } else {
        openConfirmModal(
            'Подтверждение',
            'Вы уверены, что хотите принять этот документ?',
            () => executeParticipantDocumentUpdate(document, 'approved', null)
        );
    }
};

const executeParticipantDocumentUpdate = (document, status, rejectReason = null) => {
    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update-document', {
        olympiad: props.olympiad.slug,
        documentId: document.id
    }), { preserveScroll: true });
};

const getPendingCount = (group) => {
    if (!group.applications || group.applications.length === 0) return 0;
    return group.applications.filter(app => app.status === 'pending_olympiad_manager').length;
};

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <OlympiadAppicationLayout :olympiad="olympiad">
        <!-- Баннер о блокировке -->
        <div v-if="!canEdit" class="mb-6 p-3 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center gap-2">
                <i class="fas fa-lock text-red-500"></i>
                <span class="text-sm text-red-700">Редактирование недоступно, так как регистрация на олимпиаду закрыта
                    или олимпиада завершена.</span>
            </div>
        </div>

        <div v-if="groups?.data?.length > 0" class="space-y-6">
            <div v-for="group in groups.data" :key="group.id"
                class="bg-white rounded-xl border border-gray-200 overflow-hidden">

                <!-- Заголовок группы -->
                <div class="p-5 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <div class="flex flex-wrap justify-between items-center gap-4">
                        <div @click="toggleGroup(group.id)" class="flex-1 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-chevron-right text-gray-400 transition-transform text-sm"
                                    :class="{ 'rotate-90': expandedGroups.includes(group.id) }"></i>
                                <h2 class="text-lg font-semibold text-gray-800">
                                    {{ group.education_manager?.full_name || 'Руководитель' }}
                                </h2>
                                <span v-if="getPendingCount(group) > 0"
                                    class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">
                                    {{ getPendingCount(group) }} новых
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mt-1 ml-6">
                                <span class="flex items-center gap-1"><i class="fas fa-envelope"></i>{{
                                    group.education_manager?.email || '—' }}</span>
                                <span class="flex items-center gap-1"><i class="fas fa-phone"></i>{{
                                    group.education_manager?.phone || '—' }}</span>
                                <span class="flex items-center gap-1"><i class="fas fa-users"></i>Участников: {{
                                    group.applications?.length || 0 }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Status :status="group.status" />
                            <button @click="bulkUpdateGroup(group, 'approved')" :disabled="!canEdit"
                                class="px-3 py-1.5 bg-green-500 text-white rounded-md text-sm hover:bg-green-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-check mr-1"></i>Принять всех
                            </button>
                            <button @click="bulkUpdateGroup(group, 'rejected')" :disabled="!canEdit"
                                class="px-3 py-1.5 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-times mr-1"></i>Отклонить всех
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Документы руководителя (3 документа) -->
                <div v-if="expandedGroups.includes(group.id)" class="p-5 bg-gray-50/30 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-folder-open text-indigo-500"></i>
                        Документы руководителя
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div v-for="doc in group.education_manager_documents" :key="doc.id"
                            class="bg-white rounded-lg p-3 border border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">{{
                                    getManagerDocumentTitle(doc.document?.type) }}</span>
                                <a :href="`/storage/${doc.document?.path}`" target="_blank"
                                    class="text-indigo-500 hover:text-indigo-600">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <Status :status="doc.status" />
                                <div class="flex gap-2">
                                    <button v-if="doc.status !== 'approved'"
                                        @click="updateManagerDocumentStatus(doc, 'approved')"
                                        :disabled="!canEdit || doc.status === 'approved'"
                                        class="min-w-[70px] px-2 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                        Принять
                                    </button>
                                    <button v-if="doc.status !== 'rejected'"
                                        @click="updateManagerDocumentStatus(doc, 'rejected')"
                                        :disabled="!canEdit || doc.status === 'rejected'"
                                        class="min-w-[70px] px-2 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 disabled:opacity-50 disabled:cursor-not-allowed">
                                        Отклонить
                                    </button>
                                </div>
                            </div>
                            <div v-if="doc.olympiad_manager_reviewed_at" class="mt-2 text-xs text-gray-400">
                                Проверено: {{ formatDate(doc.olympiad_manager_reviewed_at) }}
                            </div>
                            <div v-if="doc.olympiad_manager_reject_reason"
                                class="mt-2 p-1.5 bg-red-50 rounded text-xs text-red-600">
                                {{ doc.olympiad_manager_reject_reason }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Общежитие (для всей группы) -->
                <div v-if="expandedGroups.includes(group.id)" class="p-5 bg-gray-50/30 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-hotel text-indigo-500"></i>
                        Общежитие
                    </h3>
                    <div class="bg-white rounded-lg p-3 border border-gray-200">
                        <div v-if="group.needs_hotel" class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-indigo-500 w-4"></i>
                                <span class="text-sm text-gray-600">Участников:</span>
                                <span class="text-sm font-medium text-gray-800">{{ group.participants_count || 1
                                }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar-check text-indigo-500 w-4"></i>
                                <span class="text-sm text-gray-600">Заезд:</span>
                                <span class="text-sm font-medium text-gray-800">{{ group.check_in || '—' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar-times text-indigo-500 w-4"></i>
                                <span class="text-sm text-gray-600">Отъезд:</span>
                                <span class="text-sm font-medium text-gray-800">{{ group.check_out || '—' }}</span>
                            </div>
                        </div>
                        <div v-else class="text-sm text-gray-400 italic">
                            Общежитие не требуется
                        </div>
                    </div>
                </div>

                <!-- Заявки участников -->
                <div v-if="expandedGroups.includes(group.id)" class="p-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-user-graduate text-indigo-500"></i>
                        Заявки участников ({{ group.applications?.length || 0 }})
                    </h3>
                    <div class="space-y-3">
                        <div v-for="application in group.applications" :key="application.id"
                            class="bg-white rounded-lg border border-gray-200 overflow-hidden">

                            <!-- Заголовок заявки -->
                            <div @click="toggleApplication(application.id)"
                                class="p-3 cursor-pointer hover:bg-gray-50 transition flex flex-wrap justify-between items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-chevron-right text-gray-400 text-xs transition-transform"
                                        :class="{ 'rotate-90': expandedApplications.includes(application.id) }"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ application.participant_full_name ||
                                            'Участник' }}</p>
                                        <div class="flex flex-wrap gap-3 text-xs text-gray-400 mt-0.5">
                                            <span><i class="fas fa-graduation-cap mr-1"></i>{{
                                                application.participant_course || '—' }} курс</span>
                                            <span><i class="fas fa-university mr-1"></i>{{
                                                application.participant_education_school?.name || '—' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Status :status="application.status" />
                                    <span v-if="application.olympiad_manager_reviewed_at" class="text-xs text-gray-400">
                                        {{ formatDate(application.olympiad_manager_reviewed_at) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Детали заявки -->
                            <div v-if="expandedApplications.includes(application.id)"
                                class="border-t border-gray-100 p-3 bg-gray-50/30">

                                <!-- Кнопки действий -->
                                <div class="flex gap-3 mb-3 pb-2 border-b border-gray-100">
                                    <button v-if="application.status !== 'approved'"
                                        @click="updateApplicationStatus(application, 'approved')" :disabled="!canEdit"
                                        class="flex-1 min-w-[120px] px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm font-medium flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-check"></i> Принять
                                    </button>
                                    <button v-if="application.status !== 'rejected'"
                                        @click="updateApplicationStatus(application, 'rejected')" :disabled="!canEdit"
                                        class="flex-1 min-w-[120px] px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-medium flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-times"></i> Отклонить
                                    </button>
                                    <span
                                        v-if="application.status === 'approved' && application.olympiad_manager_reviewed_at"
                                        class="text-xs text-green-600 flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Принято {{
                                            formatDate(application.olympiad_manager_reviewed_at) }}
                                    </span>
                                    <span
                                        v-if="application.status === 'rejected' && application.olympiad_manager_reviewed_at"
                                        class="text-xs text-red-600 flex items-center gap-1">
                                        <i class="fas fa-times-circle"></i> Отклонено {{
                                            formatDate(application.olympiad_manager_reviewed_at) }}
                                    </span>
                                </div>

                                <!-- Причина отклонения -->
                                <div v-if="application.olympiad_manager_reject_reason"
                                    class="mb-3 p-2 bg-red-50 rounded text-xs text-red-600">
                                    <i class="fas fa-info-circle mr-1"></i> Причина отклонения: {{
                                        application.olympiad_manager_reject_reason }}
                                </div>

                                <!-- Документы участника -->
                                <div v-if="application.participant_documents?.length > 0" class="space-y-2">
                                    <p class="text-xs font-medium text-gray-500">Документы участника:</p>
                                    <div class="flex flex-wrap gap-3">
                                        <div v-for="doc in application.participant_documents" :key="doc.id"
                                            class="bg-white rounded-lg p-3 border border-gray-200 min-w-60 flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center gap-2 flex-1">
                                                    <i class="fas fa-file-pdf text-red-500"></i>
                                                    <span class="text-sm font-medium truncate">{{
                                                        getDocumentTitle(doc.document?.type) }}</span>
                                                </div>
                                                <a :href="`/storage/${doc.document?.path}`" target="_blank"
                                                    class="text-indigo-500 hover:text-indigo-600 ml-2">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                            <div class="flex items-center justify-between gap-2">
                                                <Status :status="doc.status" />
                                                <div class="flex gap-2">
                                                    <button v-if="doc.status !== 'approved'"
                                                        @click="updateParticipantDocumentStatus(doc, 'approved')"
                                                        :disabled="!canEdit"
                                                        class="min-w-[70px] px-2 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600 disabled:opacity-50">
                                                        Принять
                                                    </button>
                                                    <button v-if="doc.status !== 'rejected'"
                                                        @click="updateParticipantDocumentStatus(doc, 'rejected')"
                                                        :disabled="!canEdit"
                                                        class="min-w-[70px] px-2 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 disabled:opacity-50">
                                                        Отклонить
                                                    </button>
                                                </div>
                                            </div>
                                            <div v-if="doc.olympiad_manager_reject_reason"
                                                class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                                                <i class="fas fa-info-circle"></i> {{ doc.olympiad_manager_reject_reason
                                                }}
                                            </div>
                                            <div v-if="doc.olympiad_manager_reviewed_at"
                                                class="mt-1 text-xs text-gray-400">
                                                Проверено: {{ formatDate(doc.olympiad_manager_reviewed_at) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Квалификационный балл -->
                                <div class="mt-3 pt-2 border-t border-gray-100">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-500">Квалификационный балл:</span>
                                        <span class="text-sm font-medium text-gray-700">{{
                                            application.qualification_score || 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <i class="fas fa-users text-4xl text-gray-300 mb-3 block"></i>
            <p class="text-gray-500">Группы не найдены</p>
            <p class="text-gray-400 text-sm mt-1">Сначала подайте заявку как руководитель</p>
        </div>

        <RejectModal :show="showRejectModal"
            :title="rejectContext.type === 'bulk' ? 'Отклонение всех заявок' : rejectContext.type === 'document' ? 'Отклонение документа' : 'Отклонение заявки'"
            subtitle="Укажите причину отклонения" @close="showRejectModal = false" @confirm="handleRejectConfirm" />

        <ConfirmModal :show="showConfirmModal" :title="confirmContext.title" :message="confirmContext.message"
            type="warning" :confirm-text="'Подтвердить'" @close="showConfirmModal = false" @confirm="handleConfirm" />
    </OlympiadAppicationLayout>
</template>

<style scoped>
.rotate-90 {
    transform: rotate(90deg);
}
</style>
