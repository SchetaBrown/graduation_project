<script setup>
import AppLayout from '../../../layouts/AppLayout.vue';
import BackToOlympiad from '../../../components/cards/olympiad/partials/new/BackToOlympiad.vue';
import NewsMain from '../../../components/cards/olympiad/partials/new/NewsMain.vue';
import OtherNewsList from '../../../components/cards/olympiad/partials/new/OtherNewsList.vue';

const props = defineProps({
    current_new: {
        type: Object,
        required: true
    },
    news: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto py-12 px-4">
            <BackToOlympiad :slug="current_new.olympiad?.slug" />

            <NewsMain :news="current_new" />

            <div class="border-t border-gray-100 my-10"></div>

            <OtherNewsList :news="news" :current-news-id="current_new.id" :olympiad-slug="current_new.olympiad?.slug" />
        </div>
    </AppLayout>
</template>
