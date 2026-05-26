<!-- components/cards/application/ApplicationParticipantCard.vue -->
<template>
    <div
        class="bg-white rounded-xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col h-full relative">
        <div class="absolute top-3 left-3 z-10">
            <Checkbox :model-value="selected" @update:model-value="$emit('toggle-select')" />
        </div>

        <div class="p-4 border-b border-gray-100 bg-gray-50/50 pl-10">
            <div class="flex items-center justify-between">
                <Status :status="application.contest_status" :show-icon="true" />
                <Status :status="application.status" :show-icon="true" />
            </div>
        </div>

        <div class="p-5 flex-1">
            <h3 class="text-base font-bold text-gray-900 mb-3 line-clamp-2">
                {{ fullName }}
            </h3>

            <div class="space-y-2 text-sm">
                <div class="flex items-start gap-2 text-gray-500">
                    <i class="fas fa-envelope w-3.5 text-gray-400 mt-0.5"></i>
                    <span class="break-all">{{ application.participant?.user?.email || '—' }}</span>
                </div>
                <div class="flex items-center gap-2 text-gray-500">
                    <i class="fas fa-university w-3.5 text-gray-400"></i>
                    <span>{{ application.participant?.education_school?.short_name || '—' }}</span>
                </div>
                <div class="flex items-center gap-2 text-gray-500">
                    <i class="fas fa-graduation-cap w-3.5 text-gray-400"></i>
                    <span>{{ application.participant?.education_direction?.name || '—' }}</span>
                </div>
            </div>

            <slot name="documents" />

            <button v-if="application.group" @click="$emit('hotel-click')"
                class="mt-3 text-sm text-indigo-500 hover:text-indigo-600 font-medium flex items-center gap-1 w-full justify-center py-2 bg-indigo-50 rounded-lg transition">
                <i class="fas fa-hotel"></i>
                {{ application.group?.needs_hotel ? 'Изменить данные общежития' : 'Указать потребность в общежитии' }}
            </button>
        </div>

        <div class="p-4 border-t border-gray-100 bg-gray-50/50 space-y-2">
            <slot name="actions" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import Checkbox from '../../inputs/CheckboxInput.vue';
import Status from '../../other/StatusBadge.vue';

const props = defineProps({
    application: Object,
    selected: Boolean
});

defineEmits(['toggle-select', 'hotel-click']);

const fullName = computed(() => {
    const user = props.application.participant?.user;
    if (!user) return '—';
    return `${user.surname || ''} ${user.name || ''} ${user.patronymic || ''}`.trim() || '—';
});
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
