<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '../../layouts/AppLayout.vue';
import Status from '../../components/other/StatusBadge.vue';

const props = defineProps({
    applications: {
        type: Object,
        default: () => ({ data: [], links: [], total: 0 })
    }
});

const showUploadModal = ref(false);
const selectedApplication = ref(null);
const uploadForm = useForm({
    files: [],
    application_id: null
});

const openUploadModal = (application) => {
    selectedApplication.value = application;
    uploadForm.application_id = application.id;
    uploadForm.files = [];
    showUploadModal.value = true;
};

const onFileChange = (event) => {
    uploadForm.files = Array.from(event.target.files);
};

const uploadDocuments = () => {
    if (uploadForm.files.length === 0) {
        alert('Выберите файлы для загрузки');
        return;
    }

    const formData = new FormData();
    uploadForm.files.forEach(file => {
        formData.append('files[]', file);
    });
    formData.append('_method', 'PATCH');

    uploadForm.post(route('participant.olympiad-applications.update', { application: selectedApplication.value.id }), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            showUploadModal.value = false;
            uploadForm.reset();
        }
    });
};

const deleteDocument = (application, documentId) => {
    const form = useForm({ document_id: documentId });
    form.delete(route('participant.olympiad-applications.destroy', { application: application.id, document_id: documentId }), {
        preserveScroll: true
    });
};

const closeModal = () => {
    showUploadModal.value = false;
    uploadForm.reset();
    selectedApplication.value = null;
};
</script>

<template>
    <AppLayout>
        <div class="container mx-auto px-4 py-8 max-w-7xl">
            <!-- Заголовок -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                    Мои заявки
                </h1>
                <p class="text-gray-500 mt-2">Управление заявками на участие в олимпиадах</p>
            </div>

            <!-- Список заявок -->
            <div v-if="applications?.data?.length > 0" class="space-y-5">
                <div v-for="application in applications.data" :key="application.id"
                    class="group bg-white rounded-2xl border border-gray-100 hover:border-indigo-200 hover:shadow-lg transition-all duration-300 overflow-hidden">

                    <div class="h-1 w-full" :class="{
                        'bg-gradient-to-r from-yellow-400 to-orange-400': application.status === 'pending_education_manager',
                        'bg-gradient-to-r from-green-400 to-emerald-400': application.status === 'approved',
                        'bg-gradient-to-r from-red-400 to-rose-400': application.status === 'rejected'
                    }"></div>

                    <div class="p-6">
                        <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-trophy text-indigo-600 text-sm"></i>
                                    </div>
                                    <h2
                                        class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">
                                        {{ application.olympiad?.name || 'Олимпиада' }}
                                    </h2>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-gray-400 ml-10">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-hashtag text-xs"></i>
                                        Заявка №{{ application.id }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="far fa-calendar-alt text-xs"></i>
                                        {{ application.created_at?.split(' ')[0] || '—' }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <Status :status="application.status" :show-icon="true" />
                                <Status :status="application.contest_status" :show-icon="true" />
                            </div>
                        </div>

                        <!-- Блок документов -->
                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-6 h-6 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-paperclip text-gray-500 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Документы</span>
                                <span class="text-xs text-gray-400">({{
                                    application.olympiad_application_documents?.length || 0 }})</span>
                            </div>

                            <div v-if="application.olympiad_application_documents?.length > 0"
                                class="flex flex-wrap gap-2 ml-8">
                                <div v-for="doc in application.olympiad_application_documents" :key="doc.id"
                                    class="group/doc relative">
                                    <a :href="`/storage/${doc.document.path}`" target="_blank"
                                        class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl hover:bg-indigo-50 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 text-sm text-gray-700">
                                        <i class="fas fa-file-pdf text-red-400"></i>
                                        {{ doc.document.name }}
                                        <i
                                            class="fas fa-external-link-alt text-gray-400 text-xs ml-1 opacity-0 group-hover/doc:opacity-100 transition"></i>
                                    </a>
                                    <button @click="deleteDocument(application, doc.document.id)"
                                        class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover/doc:opacity-100 transition hover:bg-red-600 shadow-md"
                                        title="Удалить документ">
                                        ×
                                    </button>
                                </div>
                            </div>

                            <div v-else class="ml-8 text-sm text-gray-400 italic flex items-center gap-2">
                                <i class="fas fa-inbox text-gray-300"></i>
                                Документы не загружены
                            </div>
                        </div>

                        <button @click="openUploadModal(application)"
                            class="mt-4 ml-8 inline-flex items-center gap-2 text-sm text-indigo-500 hover:text-indigo-700 font-medium transition-colors group/btn">
                            <i
                                class="fas fa-plus-circle text-indigo-400 group-hover/btn:scale-110 transition-transform"></i>
                            Загрузить документы
                        </button>
                    </div>
                </div>
            </div>

            <!-- Пустое состояние -->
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
        </div>

        <!-- Модальное окно -->
        <div v-if="showUploadModal"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 transition-all">
            <div class="bg-white rounded-2xl max-w-md w-full mx-4 shadow-2xl">
                <div class="p-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cloud-upload-alt text-indigo-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Загрузка документов</h3>
                            <p class="text-sm text-gray-500">{{ selectedApplication?.olympiad?.name }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-folder-open mr-1 text-gray-400"></i>
                            Выберите файлы
                        </label>

                        <!-- Большая кнопка выбора файлов -->
                        <label
                            class="flex flex-col items-center justify-center w-full py-8 px-4 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/20 transition-all duration-200 group">
                            <div
                                class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-indigo-100 transition">
                                <i
                                    class="fas fa-cloud-upload-alt text-2xl text-gray-400 group-hover:text-indigo-500 transition"></i>
                            </div>
                            <span class="text-base font-medium text-gray-600 group-hover:text-indigo-600 transition">
                                Нажмите для выбора файлов
                            </span>
                            <span class="text-xs text-gray-400 mt-1">или перетащите их сюда</span>
                            <input type="file" @change="onFileChange" multiple accept=".pdf,.doc,.docx,.jpg,.png"
                                class="hidden" />
                        </label>
                        <p class="text-xs text-gray-400 text-center mt-2">Поддерживаемые форматы: PDF, DOC, DOCX, JPG,
                            PNG (до 10MB)</p>
                    </div>

                    <!-- Список выбранных файлов -->
                    <div v-if="uploadForm.files.length > 0" class="bg-gray-50 rounded-xl p-3">
                        <div class="flex items-center gap-2 mb-2 pb-2 border-b border-gray-200">
                            <i class="fas fa-list-check text-indigo-500 text-sm"></i>
                            <p class="text-sm font-medium text-gray-700">Выбрано файлов: {{ uploadForm.files.length }}
                            </p>
                        </div>
                        <div class="max-h-32 overflow-y-auto space-y-1">
                            <div v-for="(file, idx) in uploadForm.files" :key="idx"
                                class="text-xs text-gray-600 py-1.5 px-2 bg-white rounded-lg flex items-center gap-2">
                                <i class="fas fa-file-alt text-indigo-400"></i>
                                <span class="flex-1 truncate">{{ file.name }}</span>
                                <span class="text-gray-400 text-[10px]">{{ (file.size / 1024).toFixed(0) }} KB</span>
                                <button type="button" @click="uploadForm.files.splice(idx, 1)"
                                    class="text-red-400 hover:text-red-600">
                                    <i class="fas fa-times-circle text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                    <button @click="closeModal"
                        class="px-4 py-2 text-sm border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200 font-medium">
                        Отмена
                    </button>
                    <button @click="uploadDocuments" :disabled="uploadForm.processing"
                        class="px-5 py-2 text-sm bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all duration-200 font-medium shadow-md hover:shadow-lg disabled:opacity-50 flex items-center gap-2">
                        <i v-if="uploadForm.processing" class="fas fa-spinner fa-spin"></i>
                        <i v-else class="fas fa-upload"></i>
                        {{ uploadForm.processing ? 'Загрузка...' : 'Загрузить' }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
