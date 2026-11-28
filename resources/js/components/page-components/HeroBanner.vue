<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const {imageUrl, altText, title, buttonHref, buttonText} = defineProps<{
    imageUrl: string;
    altText: string;
    title: string;
    buttonText?: string;
    buttonHref?: string;
}>();

const mobileImageUrl = computed(() => `url('${imageUrl}-mobile.webp')`);
const desktopImageUrl = computed(() => `url('${imageUrl}.webp')`);
</script>

<template>
    <div class="hero-banner relative w-full flex items-end justify-center text-center text-white" role="img"
        :aria-label="altText">
        <div class="relative z-10 w-full p-6 pb-6">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

            <h1 class="relative z-10 text-[11px] md:text-[18px] font-light tracking-wider leading-relaxed"
                v-html="title"></h1>

            <Link v-if="buttonHref" :href="buttonHref"
                class="relative z-10 inline-block text-[11px] mt-4 bg-white text-black py-2 px-20 font-normal tracking-wider hover:bg-gray-200 transition-colors">
                {{ buttonText || 'VIEW MORE' }}
            </Link>
        </div>
    </div>
</template>

<style scoped>
.hero-banner {
    min-height: calc(100svh - 72px);
    background-image: v-bind(mobileImageUrl);
    background-size: cover;
    background-position: center center;
}

@media (min-width: 768px) {
    .hero-banner {
        min-height: calc(100svh - 108px);
        background-image: v-bind(desktopImageUrl);
    }
}
</style>
