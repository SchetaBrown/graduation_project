<template>
    <div class="bg-indigo-50 rounded-xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="text-sm text-indigo-700">
            <i class="fas fa-check-circle mr-1"></i>
            Выбрано заявок: <span class="font-bold">{{ count }}</span>
        </div>
        <div class="flex flex-wrap gap-2">
            <SecondaryButton size="sm" @click="$emit('update-contest', 'in_contest')">
                В конкурсе
            </SecondaryButton>
            <SecondaryButton size="sm" @click="$emit('update-contest', 'out_of_contest')">
                Вне конкурса
            </SecondaryButton>
            <PrimaryButton size="sm" @click="$emit('bulk-approve')" class="bg-green-600 hover:bg-green-700">
                Принять
            </PrimaryButton>
            <DangerButton size="sm" @click="$emit('bulk-reject')">
                Отклонить
            </DangerButton>
        </div>
    </div>
</template>

<script setup>
import PrimaryButton from '@/components/buttons/PrimaryButton.vue';
import DangerButton from '@/components/buttons/DangerButton.vue';
import SecondaryButton from '@/components/buttons/SecondaryButton.vue';

defineProps({
    count: Number
});

defineEmits(['update-contest', 'bulk-approve', 'bulk-reject']);
</script>
