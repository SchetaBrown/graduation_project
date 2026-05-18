<script setup>
import Header from '../components/partials/Header.vue';
import Footer from '../components/partials/Footer.vue';
import FlashMessage from '../components/other/FlashMessage.vue';
</script>

<template>
    <div class="flex flex-col min-h-screen">
        <Header />
        <main class="flex-1 py-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <FlashMessage />
                <slot />
            </div>
        </main>
        <Footer />
    </div>
</template>
