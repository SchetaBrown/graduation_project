<script setup>
const props = defineProps(['schools']);
import AuthLayout from '../../layouts/AuthLayout.vue'
</script>
<template>
    <AuthLayout :schools="schools.data" />
</template>
