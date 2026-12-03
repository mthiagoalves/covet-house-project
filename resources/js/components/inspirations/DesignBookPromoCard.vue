<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(defineProps<{
    variant?: 'hero' | 'feed';
}>(), {
    variant: 'feed',
});

const image = '/images/homepage/category-grid/the-ultimate-inspirations-design-book.webp';
const href = '/catalogues-and-ebooks/the-ultimate-inspirations-design-book';
</script>

<template>
    <Link
        :href="href"
        class="group relative block aspect-[840/1060] min-w-0 overflow-hidden"
        :class="variant === 'hero' ? 'col-span-2 sm:col-span-1' : 'bg-[#211f1b]'"
        aria-label="Discover The Ultimate Inspirations Design Book"
    >
        <img
            :src="image"
            alt="The Ultimate Inspirations Design Book by Covet House"
            width="840"
            height="1060"
            loading="lazy"
            decoding="async"
            class="absolute inset-0 h-full w-full object-cover"
        />
        <span class="absolute inset-x-4 bottom-6 text-center text-white sm:bottom-7">
            <span class="mt-1 block text-lg leading-tight sm:text-[1.3vw]">THE ULTIMATE INSPIRATIONS</span>
            <span class="mt-1 block text-lg leading-tight sm:text-[1.3vw]">DESIGN BOOK</span>
            <span class="mt-4 inline-flex bg-white px-15 py-2 text-xs tracking-[0.12em] text-black transition-colors group-hover:bg-[#d4b577]">
                DISCOVER MORE
            </span>
        </span>
    </Link>
</template>
