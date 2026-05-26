<template>
    <div class="p-5 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div @click="$emit('toggle')" class="flex-1 cursor-pointer">
                <div class="flex items-center gap-3">
                    <i class="fas fa-chevron-right text-gray-400 transition-transform text-sm"
                        :class="{ 'rotate-90': expanded }"></i>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ group.manager?.user?.surname }} {{ group.manager?.user?.name }} {{ group.manager?.user?.patronymic }}
                    </h2>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mt-1 ml-6">
                    <span class="flex items-center gap-1"><i class="fas fa-envelope"></i>{{ group.manager?.user?.email }}</span>
                    <span class="flex items-center gap-1"><i class="fas fa-phone"></i>{{ group.manager?.user?.phone || '—' }}</span>
                    <span class="flex items-center gap-1"><i class="fas fa-university"></i>{{ group.manager?.education_school?.short_name || '—' }}</span>
                    <span class="flex items-center gap-1"><i class="fas fa-users"></i>Участников: {{ group.participants?.length || 0 }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <Status :status="group.status" />
                <button @click="$emit('bulk-approve')"
                    class="px-3 py-1.5 bg-green-500 text-white rounded-md text-sm hover:bg-green-600 transition">
                    Принять всех
                </button>
                <button @click="$emit('bulk-reject')"
                    class="px-3 py-1.5 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 transition">
                    Отклонить всех
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import Status from '@/components/other/StatusBadge.vue';

defineProps({
    group: Object,
    expanded: Boolean
});

defineEmits(['toggle', 'bulk-approve', 'bulk-reject']);
</script>
