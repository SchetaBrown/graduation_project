<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    slug: {
        type: String,
        required: true
    }
});
</script>

<template>
    <div class="mb-8">
        <Link :href="route('olympiads.show', slug)"
            class="inline-flex items-center gap-2 text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left text-sm"></i>
            <span>Вернуться к олимпиаде</span>
        </Link>
    </div>
</template>
