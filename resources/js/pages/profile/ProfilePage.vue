<script setup>
import AppLayout from '../../layouts/AppLayout.vue'
const props = defineProps({
    user: {
        type: Object
    }
});

console.log(props.user)
</script>
<template>
    <AppLayout></AppLayout>
</template>
