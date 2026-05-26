<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import OlympiadAppicationLayout from '../../../../layouts/OlympiadApplicationLayout.vue';
import Status from '../../../../components/other/StatusBadge.vue';
import RejectModal from '../../../../components/modals/application/RejectModal.vue';

const props = defineProps({
    olympiad: Object,
    groups: {
        type: Object,
        default: () => ({ data: [] })
    }
});

const showRejectModal = ref(false);
const rejectContext = ref({
    type: null,
    data: null,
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
        'manager_application': 'Заявка руководителя',
        'manager_consent': 'Согласие руководителя на обработку ПД'
    };
    return titles[type] || 'Документ';
};

// Массовое обновление всех заявок в группе
const bulkUpdateGroup = (group, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('bulk', group, (data, reason) => {
            bulkUpdateGroup(data, 'rejected', reason);
        });
        return;
    }

    const formData = { group_id: group.id, status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update-bulk', {
        olympiad: props.olympiad.slug,
        group
    }), { preserveScroll: true });
};

// Обновление статуса заявки
const updateApplicationStatus = (application, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('application', application, (data, reason) => {
            updateApplicationStatus(data, 'rejected', reason);
        });
        return;
    }

    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    form.patch(route('olympiad.olympiad-manager.applications.update', {
        olympiad: props.olympiad.slug,
        application: application.id
    }), { preserveScroll: true });
};

const updateDocumentStatus = (document, status, rejectReason = null) => {
    if (status === 'rejected' && !rejectReason) {
        openRejectModal('document', document, (data, reason) => {
            updateDocumentStatus(data, 'rejected', reason);
        });
        return;
    }

    const formData = { status };
    if (rejectReason) formData.olympiad_manager_reject_reason = rejectReason;

    const form = useForm(formData);
    console.log(document.id)
    form.patch(route('olympiad.olympiad-manager.applications.update-document', {
        olympiad: props.olympiad.slug,
        documentId: document.id
    }), { preserveScroll: true });
};

const getPendingCount = (group) => {
    if (!group.applications || group.applications.length === 0) return 0;
    return group.applications.filter(app => app.status === 'pending_olympiad_manager').length;
};
</script>

<template>
    <OlympiadAppicationLayout :olympiad="olympiad">
        <div v-if="groups?.data?.length > 0" class="space-y-6">
            <div v-for="group in groups.data" :key="group.id"
                class="bg-white rounded-xl border border-gray-200 overflow-hidden">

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
                            <button @click="bulkUpdateGroup(group, 'approved')"
                                class="px-3 py-1.5 bg-green-500 text-white rounded-md text-sm hover:bg-green-600 transition">
                                <i class="fas fa-check mr-1"></i>Принять всех
                            </button>
                            <button @click="bulkUpdateGroup(group, 'rejected')"
                                class="px-3 py-1.5 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 transition">
                                <i class="fas fa-times mr-1"></i>Отклонить всех
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="expandedGroups.includes(group.id)" class="p-5 bg-gray-50/30 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-folder-open text-indigo-500"></i>
                        Документы руководителя
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-if="group.education_manager_documents?.consent"
                            class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                                    <span class="text-sm font-medium">Согласие на обработку ПД</span>
                                </div>
                                <a :href="`/storage/${group.education_manager_documents.consent.path}`" target="_blank"
                                    class="text-indigo-500 hover:text-indigo-600">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            <div v-if="group.education_manager_documents.consent.olympiad_manager_reject_reason"
                                class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                                <i class="fas fa-info-circle"></i> {{
                                    group.education_manager_documents.consent.olympiad_manager_reject_reason }}
                            </div>
                        </div>

                        <div v-if="group.education_manager_documents?.application"
                            class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-file-alt text-blue-500 text-lg"></i>
                                    <span class="text-sm font-medium">Заявка на участие</span>
                                </div>
                                <a :href="`/storage/${group.education_manager_documents.application.path}`"
                                    target="_blank" class="text-indigo-500 hover:text-indigo-600">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            <div v-if="group.education_manager_documents.application.olympiad_manager_reject_reason"
                                class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                                <i class="fas fa-info-circle"></i> {{
                                    group.education_manager_documents.application.olympiad_manager_reject_reason }}
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="expandedGroups.includes(group.id)" class="p-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-user-graduate text-indigo-500"></i>
                        Заявки участников ({{ group.applications?.length || 0 }})
                    </h3>
                    <div class="space-y-3">
                        <div v-for="application in group.applications" :key="application.id"
                            class="bg-white rounded-lg border border-gray-200 overflow-hidden">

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
                                        </div>
                                    </div>
                                </div>
                                <Status :status="application.status" />
                            </div>

                            <div v-if="expandedApplications.includes(application.id)"
                                class="border-t border-gray-100 p-3 bg-gray-50/30">

                                <div class="flex gap-3 mb-3 pb-2 border-b border-gray-100">
                                    <button
                                        @click="updateApplicationStatus(application, 'approved')"
                                        class="flex-1 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm font-medium flex items-center justify-center gap-2">
                                        <i class="fas fa-check"></i> Принять заявку
                                    </button>
                                    <button
                                        @click="updateApplicationStatus(application, 'rejected')"
                                        class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-medium flex items-center justify-center gap-2">
                                        <i class="fas fa-times"></i> Отклонить заявку
                                    </button>
                                </div>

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
                                            <div class="flex justify-end gap-2 mt-2">
                                                <button @click="updateDocumentStatus(doc, 'approved')"
                                                    class="flex-1 px-3 py-1.5 bg-green-500 text-white rounded text-sm hover:bg-green-600">
                                                    Принять
                                                </button>
                                                <button @click="updateDocumentStatus(doc, 'rejected')"
                                                    class="flex-1 px-3 py-1.5 bg-red-500 text-white rounded text-sm hover:bg-red-600">
                                                    Отклонить
                                                </button>
                                            </div>
                                            <div v-if="doc.olympiad_manager_reject_reason"
                                                class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                                                <i class="fas fa-info-circle"></i> {{ doc.olympiad_manager_reject_reason
                                                }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
            :title="rejectContext.type === 'bulk' ? 'Отклонение всех заявок' : 'Отклонение заявки'"
            subtitle="Укажите причину отклонения" @close="showRejectModal = false" @confirm="handleRejectConfirm" />
    </OlympiadAppicationLayout>
</template>

<style scoped>
.rotate-90 {
    transform: rotate(90deg);
}
</style>
