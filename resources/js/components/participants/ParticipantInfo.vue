<template>
    <div class="flex flex-wrap gap-3 mb-3 text-xs">
        <span class="flex items-center gap-1 text-gray-500">
            <i class="fas fa-envelope"></i>{{ participant.user?.email }}
        </span>
        <span class="flex items-center gap-1 text-gray-500">
            <i class="fas fa-phone"></i>{{ participant.user?.phone || '—' }}
        </span>
    </div>
</template>

<script setup>
defineProps({
    participant: Object
});
</script>
