<script setup>
import { ref, computed } from 'vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '../../layouts/AppLayout.vue';
import ApplicationCard from '../../components/cards/application/ApplicationCard.vue';
import ApplicationDocuments from '../../components/sections/application/ApplicationDocuments.vue';
import UploadDocumentModal from '../../components/modals/application/UploadDocumentModal.vue';

const props = defineProps({
    applications: {
        type: Object,
        default: () => ({ data: [], links: [], total: 0 })
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const showUploadModal = ref(false);
const selectedApplication = ref(null);
const selectedDocumentType = ref(null);
const searchTimeout = ref(null);

// Фильтры
const statusFilter = ref(props.filters.status || '');
const yearFilter = ref(props.filters.year || '');

// Доступные статусы для фильтрации
const statusOptions = [
    { value: '', label: 'Все статусы' },
    { value: 'pending_education_manager', label: 'На проверке у руководителя' },
    { value: 'pending_olympiad_manager', label: 'На проверке у организатора' },
    { value: 'approved', label: 'Одобрено' },
    { value: 'rejected', label: 'Отклонено' },
    { value: 'out_of_contest', label: 'Вне конкурса' }
];

// Годы для фильтрации (от 2020 до текущего + следующий)
const currentYear = new Date().getFullYear();
const yearOptions = computed(() => {
    const years = [{ value: '', label: 'Все годы' }];
    for (let year = currentYear + 1; year >= 2020; year--) {
        years.push({ value: year.toString(), label: year.toString() });
    }
    return years;
});

const uploadForm = useForm({
    file: null,
    application_id: null,
    document_type: null
});

const openUploadModal = (application, documentType) => {
    selectedApplication.value = application;
    selectedDocumentType.value = documentType;
    uploadForm.application_id = application.id;
    uploadForm.document_type = documentType;
    uploadForm.file = null;
    uploadForm.clearErrors();
    showUploadModal.value = true;
};

const onFileChange = (event) => {
    if (event.target.files.length > 0) {
        uploadForm.file = event.target.files[0];
        uploadForm.clearErrors('file');
    }
};

const uploadDocuments = () => {
    if (!uploadForm.file) {
        uploadForm.setError('file', 'Выберите файл для загрузки');
        return;
    }

    const formData = new FormData();
    formData.append('file', uploadForm.file);
    formData.append('_method', 'PATCH');
    formData.append('document_type', uploadForm.document_type);

    uploadForm.post(route('participant.olympiad-applications.update', { application: selectedApplication.value.id }), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            showUploadModal.value = false;
            uploadForm.reset();
            selectedDocumentType.value = null;
        }
    });
};

const deleteDocument = (application, documentId, documentType) => {
    if (confirm('Удалить документ?')) {
        const form = useForm({ document_id: documentId, document_type: documentType });
        form.delete(route('participant.olympiad-applications.destroy', {
            application: application.id,
            document_id: documentId,
            document_type: documentType
        }), {
            preserveScroll: true
        });
    }
};

const closeModal = () => {
    showUploadModal.value = false;
    uploadForm.reset();
    selectedApplication.value = null;
    selectedDocumentType.value = null;
};

// Применение фильтров
const applyFilters = () => {
    const params = {};
    if (statusFilter.value) params.status = statusFilter.value;
    if (yearFilter.value) params.year = yearFilter.value;

    router.get(route('participant.olympiad-applications.show'), params, {
        preserveState: true,
        preserveScroll: true
    });
};

const resetFilters = () => {
    statusFilter.value = '';
    yearFilter.value = '';
    applyFilters();
};
</script>

<template>
    <AppLayout :title="'Мои заявки'">
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <div class="mb-8">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                    Мои заявки
                </h1>
                <p class="text-gray-500 mt-2">Управление заявками на участие в олимпиадах</p>
            </div>

            <!-- Фильтры -->
            <div class="bg-white rounded-xl border border-gray-100 p-4 mb-6">
                <div class="flex flex-wrap gap-3 items-end">
                    <div class="w-64">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Статус заявки</label>
                        <select v-model="statusFilter" @change="applyFilters"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                            <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}
                            </option>
                        </select>
                    </div>
                    <div class="w-32">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Год</label>
                        <select v-model="yearFilter" @change="applyFilters"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                            <option v-for="opt in yearOptions" :key="opt.value" :value="opt.value">{{ opt.label }}
                            </option>
                        </select>
                    </div>
                    <button @click="resetFilters"
                        class="px-4 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-undo-alt mr-1"></i>
                        Сбросить
                    </button>
                </div>
            </div>

            <!-- Список заявок -->
            <div v-if="applications?.data?.length > 0" class="space-y-5">
                <ApplicationCard v-for="application in applications.data" :key="application.id"
                    :application="application">
                    <template #default="{ application }">
                        <ApplicationDocuments :application="application"
                            :open-upload-modal="(type) => openUploadModal(application, type)"
                            :delete-document="(docId, docType) => deleteDocument(application, docId, docType)" />
                    </template>
                </ApplicationCard>
            </div>

            <div v-else class="bg-white rounded-2xl border border-gray-100 py-16 text-center shadow-sm">
                <div
                    class="w-20 h-20 mx-auto bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-alt text-3xl text-gray-300"></i>
                </div>
                <p class="text-gray-500 text-lg">У вас пока нет заявок</p>
                <p class="text-gray-400 text-sm mt-1">Подайте заявку на участие в олимпиаде</p>
                <Link :href="route('olympiads.index')"
                    class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition font-medium">
                    Перейти к олимпиадам
                    <i class="fas fa-arrow-right text-sm"></i>
                </Link>
            </div>

            <!-- Пагинация -->
            <div v-if="applications?.links?.length > 3" class="mt-6">
                <Pagination :links="applications.links" />
            </div>
        </div>

        <UploadDocumentModal :show="showUploadModal"
            :title="selectedDocumentType === 'participant_application' ? 'Заявление на участие' : 'Согласие на обработку данных'"
            :olympiad-name="selectedApplication?.olympiad?.name" :file="uploadForm.file" :errors="uploadForm.errors"
            :processing="uploadForm.processing" @close="closeModal" @file-change="onFileChange"
            @upload="uploadDocuments" />
    </AppLayout>
</template>
