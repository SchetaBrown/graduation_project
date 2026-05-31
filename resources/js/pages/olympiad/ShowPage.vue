<script setup>
import AppLayout from '../../layouts/AppLayout.vue';
import OlympiadBadge from '../../components/cards/olympiad/partials/show/OlympiadBadge.vue';
import OlympiadDate from '../../components/cards/olympiad/partials/show/OlympiadDate.vue';
import OlympiadParticipantType from '../../components/cards/olympiad/partials/show/OlympiadParticipantType.vue';
import OlympiadNew from '../../components/cards/olympiad/partials/show/OlympiadNew.vue';
import OlympiadRegisterCard from '../../components/cards/olympiad/partials/show/OlympiadRegisterCard.vue';
import OlympiadQuotas from '../../components/cards/olympiad/partials/show/OlympiadQuotas.vue';
import OlympiadApplicationShowPageTable from '../../components/tables/OlympiadApplicationShowPageTable.vue'
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    olympiad: {
        type: Object,
        required: true
    },
    application_status: {
        type: String,
        default: null
    },
    applications: {
        type: Object,
        default: []
    }
});

const news = computed(() => props.olympiad.news || []);
const participantTypes = computed(() => props.olympiad.participant_types || []);
</script>

<template>
    <AppLayout>

        <Head>
            <title>{{ olympiad.name }}</title>
        </Head>
        <div class="max-w-5xl mx-auto py-10">
            <div class="mb-10">
                <OlympiadBadge :status="olympiad.status" :direction-name="olympiad.direction?.name" />
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ olympiad.name }}</h1>
                <p class="text-gray-600 text-lg leading-relaxed">{{ olympiad.description }}</p>
            </div>

            <OlympiadDate :start-date="olympiad.start_date" :end-date="olympiad.end_date" :reg-end="olympiad.reg_end" />

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <OlympiadParticipantType :types="participantTypes" />
                    <OlympiadNew :news="news" :olympiad_slug="olympiad.slug" />
                </div>

                <div class="space-y-6">
                    <OlympiadRegisterCard :application-status="application_status" :status="olympiad.status"
                        :reg-end="olympiad.reg_end" :slug="olympiad.slug" />
                    <OlympiadQuotas :in-contest-limit="olympiad.in_contest_limit"
                        :out-contest-limit="olympiad.out_contest_limit" />
                </div>
            </div>
            <div class="mt-4 w-full">
                <OlympiadApplicationShowPageTable :applications="applications.data" />
            </div>
        </div>
    </AppLayout>
</template>
