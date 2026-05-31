<template>
    <div
        class="group bg-white rounded-2xl border border-gray-100 hover:border-indigo-200 hover:shadow-lg transition-all duration-300 overflow-hidden">
        <div class="h-1 w-full" :class="statusGradient" />

        <div class="p-6">
            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user text-indigo-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ application.participant.full_name || 'Участник' }}
                        </h3>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400 ml-10">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-calendar-alt text-xs"></i>
                            {{ application.created_at }}
                        </span>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <Status :status="application.status" :show-icon="true" />
                    <Status :status="application.contest_status" :show-icon="true" />
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-500 mb-2 flex items-center gap-1">
                    <i class="fas fa-file-alt"></i> Документы участника:
                </p>
                <div class="flex flex-wrap gap-4">
                    <div v-for="doc in participantDocuments" :key="doc.sample_document?.type"
                        class="flex-1 min-w-[280px] bg-gray-50 rounded-lg p-3 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">{{
                                getDocumentTitle(doc.sample_document?.type) }}</span>
                            <a v-if="doc.updated_document" :href="`/storage/${doc.updated_document.path}`"
                                target="_blank" class="text-indigo-500 hover:text-indigo-600">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>

                        <!-- Образец -->
                        <div v-if="doc.sample_document" class="mb-2">
                            <div class="flex items-center justify-between bg-blue-50 rounded p-1.5">
                                <span class="text-xs text-gray-600">Образец</span>
                                <a :href="`/storage/${doc.sample_document.path}`" target="_blank"
                                    class="text-blue-500 text-xs">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Загруженный документ -->
                        <div v-if="doc.updated_document" class="mt-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 truncate max-w-[200px]">{{ doc.updated_document.name
                                    }}</span>
                                <Status :status="doc.status" size="sm" />
                            </div>
                            <!-- Кнопка замены (если статус rejected) -->
                            <button v-if="doc.status === 'rejected' && canEdit"
                                @click="handleUploadDocument(doc.sample_document?.type)"
                                class="w-full mt-2 px-2 py-1 bg-indigo-50 text-indigo-600 rounded text-xs hover:bg-indigo-100 transition">
                                <i class="fas fa-sync-alt mr-1"></i> Заменить
                            </button>
                        </div>

                        <!-- Нет загруженного документа -->
                        <div v-else @click="handleUploadDocument(doc.sample_document?.type)" :class="[
                            'mt-2 p-2 bg-gray-100 rounded text-center text-xs transition',
                            canEdit ? 'cursor-pointer hover:bg-indigo-50 hover:text-indigo-600' : 'cursor-not-allowed opacity-50'
                        ]">
                            <i class="fas fa-upload mr-1"></i> Загрузить
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100">
                <div class="flex gap-3 mb-3">
                    <SecondaryButton :is-active="application.contest_status === 'in_contest'"
                        active-class="bg-blue-600 text-white border-blue-600 hover:bg-blue-700"
                        @click="handleUpdateContest('in_contest')" class="flex-1">
                        В конкурсе
                    </SecondaryButton>
                    <SecondaryButton :is-active="application.contest_status === 'out_of_contest'"
                        active-class="bg-blue-600 text-white border-blue-600 hover:bg-blue-700"
                        @click="handleUpdateContest('out_of_contest')" class="flex-1">
                        Вне конкурса
                    </SecondaryButton>
                </div>

                <div class="flex gap-3">
                    <PrimaryButton size="sm" class="bg-green-600 hover:bg-green-700 flex-1 justify-center"
                        @click="handleApprove">
                        <i class="fas fa-check mr-1"></i> Принять
                    </PrimaryButton>
                    <DangerButton size="sm" class="flex-1 justify-center" @click="handleReject">
                        <i class="fas fa-times mr-1"></i> Отклонить
                    </DangerButton>
                </div>

                <div v-if="application.status === 'approved'" class="text-center text-sm text-green-600">
                    <i class="fas fa-check-circle mr-1"></i> Заявка одобрена
                </div>
                <div v-if="application.status === 'rejected'" class="text-center text-sm text-red-600">
                    <i class="fas fa-times-circle mr-1"></i> Заявка отклонена
                </div>

                <!-- Блокировка олимпиады -->
                <div v-if="isOlympiadClosed" class="text-center text-sm text-orange-500 mt-3">
                    <i class="fas fa-lock mr-1"></i> Олимпиада закрыта, действия недоступны
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import Status from '@/components/other/StatusBadge.vue';
import PrimaryButton from '@/components/buttons/PrimaryButton.vue';
import DangerButton from '@/components/buttons/DangerButton.vue';
import SecondaryButton from '@/components/buttons/SecondaryButton.vue';

const props = defineProps({
    application: Object,
    selected: Boolean,
    olympiadStatus: {
        type: String,
        default: 'active'
    }
});

const emit = defineEmits(['toggle-select', 'update-contest', 'approve', 'reject', 'upload-document']);

// Проверяем, закрыта ли олимпиада
const isOlympiadClosed = computed(() => {
    return props.olympiadStatus === 'completed' || props.olympiadStatus === 'register_closed';
});

const statusGradient = computed(() => {
    const status = props.application.status;
    if (status === 'pending_education_manager') return 'bg-gradient-to-r from-yellow-400 to-orange-400';
    if (status === 'approved') return 'bg-gradient-to-r from-green-400 to-emerald-400';
    if (status === 'rejected') return 'bg-gradient-to-r from-red-400 to-rose-400';
    return '';
});

const participantDocuments = computed(() => {
    return props.application.documents || [];
});

const getDocumentTitle = (type) => {
    const titles = {
        'participant_application': 'Заявление на участие',
        'participant_consent': 'Согласие на обработку ПД'
    };
    return titles[type] || type;
};

const canEdit = computed(() => {
    return props.application.status === 'pending_education_manager';
});

const canShowContestButtons = computed(() => {
    return props.application.status === 'pending_education_manager' ||
        props.application.status === 'pending_olympiad_manager';
});

const canShowStatusButtons = computed(() => {
    return props.application.status === 'pending_education_manager' &&
        props.application.contest_status !== 'out_of_contest';
});

// Обработчики с проверкой блокировки олимпиады
const handleUploadDocument = (documentType) => {
    if (isOlympiadClosed.value) return;
    if (canEdit.value) {
        emit('upload-document', documentType);
    }
};

const handleUpdateContest = (contestStatus) => {
    if (isOlympiadClosed.value) return;
    emit('update-contest', contestStatus);
};

const handleApprove = () => {
    if (isOlympiadClosed.value) return;
    emit('approve');
};

const handleReject = () => {
    if (isOlympiadClosed.value) return;
    emit('reject');
};
</script>
