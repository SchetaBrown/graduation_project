<template>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <GroupHeader :group="group" :expanded="expanded" @toggle="$emit('toggle')" @bulk-approve="$emit('bulk-approve')"
            @bulk-reject="$emit('bulk-reject')" />

        <div v-if="expanded" class="p-5 bg-gray-50/30">
            <ManagerDocuments :group="group" :get-document-title="getDocumentTitle"
                @approve-doc="(doc) => $emit('approve-manager-doc', doc)"
                @reject-doc="(doc) => $emit('reject-manager-doc', doc)" />

            <ParticipantsList :participants="group.participants" :get-document-title="getDocumentTitle"
                :expanded-participants="expandedParticipants" @toggle-participant="$emit('toggle-participant', $event)"
                @approve-participant="$emit('approve-participant', $event)"
                @reject-participant="$emit('reject-participant', $event)"
                @approve-doc="$emit('approve-participant-doc', $event.participant, $event.doc)"
                @reject-doc="$emit('reject-participant-doc', $event.participant, $event.doc)" />
        </div>
    </div>
</template>

<script setup>
import GroupHeader from './GroupHeader.vue';
import ManagerDocuments from './ManagerDocuments.vue';
import ParticipantsList from './ParticipantsList.vue';

defineProps({
    group: Object,
    expanded: Boolean,
    expandedParticipants: Array,
    getDocumentTitle: Function
});

defineEmits([
    'toggle',
    'bulk-approve',
    'bulk-reject',
    'approve-manager-doc',
    'reject-manager-doc',
    'toggle-participant',
    'approve-participant',
    'reject-participant',
    'approve-participant-doc',
    'reject-participant-doc'
]);
</script>
