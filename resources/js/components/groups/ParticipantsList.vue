<template>
    <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i class="fas fa-user-graduate text-indigo-500"></i>
            Участники
        </h3>
        <div class="space-y-3">
            <ParticipantCard
                v-for="participant in participants"
                :key="participant.id"
                :participant="participant"
                :expanded="expandedParticipants.includes(participant.id)"
                :get-document-title="getDocumentTitle"
                :olympiad-id="olympiadId"
                @toggle="$emit('toggle-participant', participant.id)"
                @approve="$emit('approve-participant', participant, $event)"
                @reject="$emit('reject-participant', participant, $event)"
                @approve-doc="$emit('approve-doc', participant, $event)"
                @reject-doc="$emit('reject-doc', participant, $event)"
            />
        </div>
    </div>
</template>

<script setup>
import ParticipantCard from '../participants/ParticipantCard.vue';

defineProps({
    participants: Array,
    expandedParticipants: Array,
    getDocumentTitle: Function,
    olympiadId: Number
});

defineEmits([
    'toggle-participant',
    'approve-participant',
    'reject-participant',
    'approve-doc',
    'reject-doc'
]);
</script>
