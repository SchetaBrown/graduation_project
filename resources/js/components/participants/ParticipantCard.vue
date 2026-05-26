<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <ParticipantHeader :participant="participant" :expanded="expanded" @toggle="$emit('toggle')" />

        <div v-if="expanded" class="border-t border-gray-100 p-3 bg-gray-50/30">
            <ParticipantInfo :participant="participant" />

            <ParticipantActions :status="application?.status" @approve="$emit('approve', participant, application?.id)"
                @reject="$emit('reject', participant, application?.id)" />

            <ParticipantDocuments :documents="application?.olympiad_application_documents" :get-title="getDocumentTitle"
                @approve-doc="(doc) => $emit('approve-doc', participant, doc)"
                @reject-doc="(doc) => $emit('reject-doc', participant, doc)" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import ParticipantHeader from './ParticipantHeader.vue';
import ParticipantInfo from './ParticipantInfo.vue';
import ParticipantActions from './ParticipantActions.vue';
import ParticipantDocuments from './ParticipantDocuments.vue';

const props = defineProps({
    participant: Object,
    expanded: Boolean,
    getDocumentTitle: Function,
    olympiadId: Number
});

const application = computed(() => {
    const apps = props.participant.applications;
    if (!apps || apps.length === 0) return null;
    return apps.find(app => app.olympiad_id === props.olympiadId) || apps[0];
});

defineEmits(['toggle', 'approve', 'reject', 'approve-doc', 'reject-doc']);
</script>
