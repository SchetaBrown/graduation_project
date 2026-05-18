<script setup>
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../../../layouts/AppLayout.vue';
import Status from '../../../../components/other/StatusBadge.vue';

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

const expandedGroups = ref([]);
const expandedParticipants = ref([]);

const toggleGroup = (groupId) => {
    const index = expandedGroups.value.indexOf(groupId);
    if (index === -1) {
        expandedGroups.value.push(groupId);
    } else {
        expandedGroups.value.splice(index, 1);
    }
};

const isExpanded = (groupId) => {
    return expandedGroups.value.includes(groupId);
};

const toggleParticipant = (participantId) => {
    const index = expandedParticipants.value.indexOf(participantId);
    if (index === -1) {
        expandedParticipants.value.push(participantId);
    } else {
        expandedParticipants.value.splice(index, 1);
    }
};

const isParticipantExpanded = (participantId) => {
    return expandedParticipants.value.includes(participantId);
};

// Обновление статуса группы
const updateGroupStatus = (group, status) => {
    const action = status === 'approved' ? 'принять' : 'отклонить';
    let rejectReason = null;

    if (status === 'rejected') {
        rejectReason = prompt('Укажите причину отклонения заявки группы:');
        if (!rejectReason) {
            alert('Необходимо указать причину отклонения');
            return;
        }
    }

    const confirmMsg = rejectReason
        ? `Вы уверены, что хотите ${action} группу "${group.manager?.user?.surname} ${group.manager?.user?.name}" по причине: "${rejectReason}"?`
        : `Вы уверены, что хотите ${action} группу "${group.manager?.user?.surname} ${group.manager?.user?.name}"?`;

    if (confirm(confirmMsg)) {
        const formData = {
            status,
        };
        if (rejectReason) {
            formData.education_manager_reject_reason = rejectReason;
        }

        const form = useForm(formData);
        form.patch(route('olympiad-manager.groups.update', {
            group: group
        }), {
            preserveScroll: true
        });
    }
};

// Обновление статуса документа руководителя
const updateManagerDocumentStatus = (group, document, status) => {
    const action = status === 'approved' ? 'одобрить' : 'отклонить';
    let rejectReason = null;

    if (status === 'rejected') {
        rejectReason = prompt(`Укажите причину отклонения документа "${document.name}":`);
        if (!rejectReason) {
            alert('Необходимо указать причину отклонения');
            return;
        }
    }

    const confirmMsg = rejectReason
        ? `Вы уверены, что хотите ${action} документ "${document.name}" по причине: "${rejectReason}"?`
        : `Вы уверены, что хотите ${action} документ "${document.name}"?`;

    if (confirm(confirmMsg)) {
        const form = useForm({
            document_id: document.id,
            status: status === 'approved' ? 'approved' : 'rejected',
            reject_reason: rejectReason,
            type: 'manager'
        });
        form.post(route('olympiad.applications.education-manager.update-document-status', {
            olympiad: props.olympiad.slug,
            group: group.id
        }), {
            preserveScroll: true
        });
    }
};

// Обновление статуса документа участника
const updateParticipantDocumentStatus = (participant, document, status) => {
    console.log(document)
    const action = status === 'approved' ? 'одобрить' : 'отклонить';
    let rejectReason = null;

    if (status === 'rejected') {
        rejectReason = prompt(`Укажите причину отклонения документа "${document.document.name}":`);
        if (!rejectReason) {
            alert('Необходимо указать причину отклонения');
            return;
        }
    }

    const form = useForm({
        document_id: document.id,
        olympiad_manager_status: status === 'approved' ? 'approved' : 'rejected',
        olympiad_manager_reject_reason: rejectReason,
    });
    form.patch(route('olympiad-manager.olympiad-application-documents.update', {
        document
    }), {
        preserveScroll: true
    });
};

const updateParticipantStatus = (participant, status) => {
    const action = status === 'approved' ? 'принять' : 'отклонить';
    let rejectReason = null;

    if (status === 'rejected') {
        rejectReason = prompt(`Укажите причину отклонения заявки участника "${participant.user?.surname} ${participant.user?.name}":`);
        if (!rejectReason) {
            alert('Необходимо указать причину отклонения');
            return;
        }
    }

    const confirmMsg = rejectReason
        ? `Вы уверены, что хотите ${action} участника "${participant.user?.surname} ${participant.user?.name}" по причине: "${rejectReason}"?`
        : `Вы уверены, что хотите ${action} участника "${participant.user?.surname} ${participant.user?.name}"?`;

    if (confirm(confirmMsg)) {
        const formData = {
            participant_id: participant.id,
            education_manager_approved: status === 'approved'
        };
        if (rejectReason) {
            formData.education_manager_reject_reason = rejectReason;
        }

        const form = useForm(formData);
        form.put(route('olympiad.applications.education-manager.update-participant-status', {
            olympiad: props.olympiad.slug,
            group: participant.pivot?.olympiad_group_id
        }), {
            preserveScroll: true
        });
    }
};

const getStatusColor = (status) => {
    const colors = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'approved': 'bg-green-100 text-green-800',
        'rejected': 'bg-red-100 text-red-800',
        'uploaded': 'bg-blue-100 text-blue-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status) => {
    const texts = {
        'pending': 'На рассмотрении',
        'approved': 'Одобрено',
        'rejected': 'Отклонено',
        'uploaded': 'Загружено'
    };
    return texts[status] || status;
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
                <div v-for="group in groups" :key="group.id"
                    class="bg-white rounded-xl border border-gray-200 overflow-hidden">

                    <!-- Заголовок группы -->
                    <div @click="toggleGroup(group.id)"
                        class="p-5 bg-gradient-to-r from-gray-50 to-white cursor-pointer hover:bg-gray-50 transition flex flex-wrap justify-between items-center gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-chevron-right text-gray-400 transition-transform"
                                    :class="{ 'rotate-90': isExpanded(group.id) }"></i>
                                <h2 class="text-lg font-semibold text-gray-800">
                                    {{ group.manager?.user?.surname }} {{ group.manager?.user?.name }} {{
                                        group.manager?.user?.patronymic }}
                                </h2>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-gray-500 mt-1 ml-6">
                                <span class="flex items-center gap-1"><i class="fas fa-envelope"></i>{{
                                    group.manager?.user?.email }}</span>
                                <span class="flex items-center gap-1"><i class="fas fa-users"></i>Участников: {{
                                    group.participants?.length || 0 }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <Status :status="group.status" />
                            <div class="flex gap-2" @click.stop>
                                <button @click="updateGroupStatus(group, 'confirmed')"
                                    class="px-3 py-1.5 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm">
                                    <i class="fas fa-check mr-1"></i>Принять
                                </button>
                                <button @click="updateGroupStatus(group, 'cancelled')"
                                    class="px-3 py-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm">
                                    <i class="fas fa-times mr-1"></i>Отклонить
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="isExpanded(group.id)" class="border-t border-gray-100 p-5 bg-gray-50/30">
                        <div class="mb-6">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-folder-open text-indigo-500"></i>
                                Документы руководителя
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div v-if="group.consent_document"
                                    class="bg-white rounded-lg p-3 border border-gray-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-pdf text-red-500"></i>
                                            <span class="text-sm font-medium">Согласие на обработку ПД</span>
                                        </div>
                                        <a :href="`/storage/${group.consent_document.path}`" target="_blank"
                                            class="text-indigo-500 hover:text-indigo-600">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <Status :status="group.consent_document.status" />
                                    </div>
                                </div>

                                <!-- Заявка руководителя -->
                                <div v-if="group.application_document"
                                    class="bg-white rounded-lg p-3 border border-gray-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-alt text-blue-500"></i>
                                            <span class="text-sm font-medium">Заявка на участие</span>
                                        </div>
                                        <a :href="`/storage/${group.application_document.path}`" target="_blank"
                                            class="text-indigo-500 hover:text-indigo-600">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <Status :status="group.application_document.status" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Участники -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                <i class="fas fa-user-graduate text-indigo-500"></i>
                                Участники
                            </h3>
                            <div class="space-y-3">
                                <div v-for="participant in group.participants" :key="participant.id"
                                    class="bg-white rounded-lg border border-gray-200 overflow-hidden">

                                    <!-- Заголовок участника -->
                                    <div @click="toggleParticipant(participant.id)"
                                        class="p-3 cursor-pointer hover:bg-gray-50 transition flex flex-wrap justify-between items-center gap-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-chevron-right text-gray-400 text-xs transition-transform"
                                                :class="{ 'rotate-90': isParticipantExpanded(participant.id) }"></i>
                                            <p class="font-medium text-gray-800">
                                                {{ participant.user?.surname }} {{ participant.user?.name }} {{
                                                    participant.user?.patronymic }}
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <Status :status="participant.applications?.[0]?.status" />
                                        </div>
                                    </div>

                                    <div v-if="isParticipantExpanded(participant.id)"
                                        class="border-t border-gray-100 p-3 bg-gray-50/30">
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            <span class="flex items-center gap-1 text-xs text-gray-500"><i
                                                    class="fas fa-envelope"></i>{{ participant.user?.email }}</span>
                                            <span class="flex items-center gap-1 text-xs text-gray-500"><i
                                                    class="fas fa-graduation-cap"></i>{{
                                                        participant.education_direction?.name }}</span>
                                        </div>

                                        <div v-if="participant.applications?.[0]?.olympiad_application_documents?.length > 0"
                                            class="space-y-2">
                                            <p class="text-xs font-medium text-gray-500">Документы:</p>
                                            <div class="flex flex-wrap gap-2">
                                                <div v-for="doc in participant.applications[0].olympiad_application_documents"
                                                    :key="doc.id"
                                                    class="bg-white rounded-lg p-2 border border-gray-200 min-w-[200px]">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <div class="flex items-center gap-1">
                                                            <i class="fas fa-file-pdf text-red-500 text-sm"></i>
                                                            <span class="text-xs">{{ doc.document?.name }}</span>
                                                        </div>
                                                        <a :href="`/storage/${doc.document?.path}`" target="_blank"
                                                            class="text-indigo-500 text-xs">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    </div>
                                                    <Status :status="doc.olympiad_manager_status" />
                                                    <div class="flex justify-end gap-1 mt-1">
                                                        <button
                                                            @click="updateParticipantDocumentStatus(participant, doc, 'approved')"
                                                            class="px-2 py-0.5 bg-green-500 text-white rounded text-xs hover:bg-green-600">
                                                            Принять
                                                        </button>
                                                        <button
                                                            @click="updateParticipantDocumentStatus(participant, doc, 'rejected')"
                                                            class="px-2 py-0.5 bg-red-500 text-white rounded text-xs hover:bg-red-600">
                                                            Отклонить
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-2 mt-3 pt-2 border-t border-gray-100">
                                            <button
                                                v-if="participant.applications?.[0]?.status === 'pending_olympiad_manager'"
                                                @click="updateParticipantStatus(participant, 'approved')"
                                                class="px-3 py-1 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm">
                                                <i class="fas fa-check mr-1"></i>Принять заявку
                                            </button>
                                            <button
                                                v-if="participant.applications?.[0]?.status === 'pending_olympiad_manager'"
                                                @click="updateParticipantStatus(participant, 'rejected')"
                                                class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm">
                                                <i class="fas fa-times mr-1"></i>Отклонить заявку
                                            </button>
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
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.rotate-90 {
    transform: rotate(90deg);
}
</style>
