<template>
    <div @click="$emit('toggle')" class="p-3 cursor-pointer hover:bg-gray-50 transition flex flex-wrap justify-between items-center gap-3">
        <div class="flex items-center gap-2">
            <i class="fas fa-chevron-right text-gray-400 text-xs transition-transform"
                :class="{ 'rotate-90': expanded }"></i>
            <div>
                <p class="font-medium text-gray-800">
                    {{ participant.user?.surname }} {{ participant.user?.name }} {{ participant.user?.patronymic }}
                </p>
                <div class="flex flex-wrap gap-3 text-xs text-gray-400 mt-0.5">
                    <span><i class="fas fa-graduation-cap mr-1"></i>{{ participant.course || participant.cours_number || '—' }} курс</span>
                    <span><i class="fas fa-university mr-1"></i>{{ participant.education_school?.short_name || '—' }}</span>
                    <span><i class="fas fa-book mr-1"></i>{{ participant.education_direction?.code || '—' }} {{ participant.education_direction?.name || '—' }}</span>
                </div>
            </div>
        </div>
        <Status :status="participant.applications?.[0]?.status" />
    </div>
</template>

<script setup>
import Status from '@/components/other/StatusBadge.vue';

defineProps({
    participant: Object,
    expanded: Boolean
});

defineEmits(['toggle']);
</script>
