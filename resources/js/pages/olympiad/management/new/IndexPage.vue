<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import OlympiadApplicationLayout from '../../../../layouts/OlympiadApplicationLayout.vue';
import Pagination from '../../../../components/other/Pagination.vue';
import NewsCard from '../../../../components/cards/new/NewCard.vue';
import NewsModal from '../../../../components/modals/new/NewModal.vue';
import NewsEmptyState from '../../../../components/empty-states/NewsEmptyState.vue';

const props = defineProps({
    olympiad: Object,
    news: {
        type: Object,
        default: () => ({ data: [], links: [] })
    }
});

const showNewsModal = ref(false);
const editingNews = ref(null);
const newsForm = useForm({
    title: '',
    description: '',
    olympiad_id: props.olympiad.id
});

const openCreateModal = () => {
    editingNews.value = null;
    newsForm.reset();
    newsForm.clearErrors();
    showNewsModal.value = true;
};

const openEditModal = (news) => {
    editingNews.value = news;
    newsForm.title = news.title;
    newsForm.description = news.description;
    newsForm.clearErrors();
    showNewsModal.value = true;
};

const closeModal = () => {
    showNewsModal.value = false;
    editingNews.value = null;
    newsForm.reset();
};

const saveNews = () => {
    if (editingNews.value) {
        newsForm.patch(route('olympiad.new-management.update', {
            olympiad: props.olympiad.slug,
            new: editingNews.value.slug
        }), {
            preserveScroll: true,
            onSuccess: () => closeModal()
        });
    } else {
        newsForm.post(route('olympiad.new-management.store', {
            olympiad: props.olympiad.slug
        }), {
            preserveScroll: true,
            onSuccess: () => closeModal()
        });
    }
};

const deleteNews = (news) => {
    const form = useForm({});
    form.delete(route('olympiad.new-management.destroy', {
        olympiad: props.olympiad.slug,
        new: news.slug
    }), {
        preserveScroll: true
    });
};
</script>

<template>
    <OlympiadApplicationLayout title="Управление новостями олимпиады" :olympiad="olympiad">
        <div class="flex justify-end mb-6">
            <button @click="openCreateModal"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition flex items-center gap-2 text-sm font-medium cursor-pointer">
                <i class="fas fa-plus"></i>
                Создать новость
            </button>
        </div>

        <div v-if="news?.data?.length > 0" class="space-y-4">
            <NewsCard v-for="item in news.data" :key="item.id" :news="item" @edit="openEditModal"
                @delete="deleteNews" />
        </div>

        <NewsEmptyState v-else />

        <div v-if="news?.links?.length > 3" class="mt-6">
            <Pagination :links="news.links" />
        </div>

        <NewsModal :show="showNewsModal" :editing="!!editingNews" :olympiad-name="olympiad.name" :form-data="newsForm"
            :errors="newsForm.errors" :processing="newsForm.processing" @close="closeModal" @save="saveNews" />
    </OlympiadApplicationLayout>
</template>
