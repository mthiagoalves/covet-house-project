<script setup lang="ts">
import { router } from '@inertiajs/vue3';

const categories = [
    { title: 'Interior Design', filter: 'Interior Design', image: '/images/homepage/category-grid/living-rooms.webp' },
    { title: 'Architecture', filter: 'Architecture', image: '/images/homepage/category-grid/entryways.webp' },
    { title: 'Lifestyle', filter: 'Lifestyle', image: '/images/homepage/category-grid/hospitality.webp' },
    { title: 'Living Rooms', filter: 'Living Room', image: '/images/homepage/category-grid/living-rooms.webp' },
    { title: 'Interior Designers', filter: 'Interior Designers', image: '/images/homepage/category-grid/master-bedrooms.webp' },
    { title: 'Dining Rooms', filter: 'Dining Room', image: '/images/homepage/category-grid/dining-tables-2.webp' },
    { title: 'Entryways', filter: 'Entryway', image: '/images/homepage/category-grid/entryways.webp' },
];
function filterCategory(category: string): void { router.get('/blog', { category }, { preserveScroll: true, preserveState: true }); }
function fallbackImage(event: Event): void { (event.target as HTMLImageElement).src = '/images/homepage/category-grid/living-rooms.webp'; }
</script>

<template>
    <section aria-label="Explore blog categories" class="grid grid-cols-2 gap-[6px] bg-black sm:grid-cols-3">
        <button v-for="category in categories" :key="category.title" class="group relative aspect-[4/3] overflow-hidden bg-neutral-800 text-white" @click="filterCategory(category.filter)">
            <img :src="category.image" :alt="`${category.title} editorial stories`" width="840" height="630" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]" @error="fallbackImage" />
            <span class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent" />
            <span class="absolute inset-x-3 bottom-5 text-center text-[10px] uppercase tracking-[0.18em] sm:bottom-7 sm:text-xs">{{ category.title }}<span class="mt-2 block text-[9px] tracking-[0.2em] text-white/85">Read More</span></span>
        </button>
    </section>
</template>
