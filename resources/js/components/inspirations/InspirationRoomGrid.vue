<script setup lang="ts">
import type { RoomTile } from '@/types/inspirations';
import DesignBookPromoCard from '@/components/inspirations/DesignBookPromoCard.vue';

const props = defineProps<{
    selectedCategory: string | null;
}>();

const emit = defineEmits<{
    select: [category: string];
}>();

const roomTiles: RoomTile[] = [
    { label: 'ENTRYWAYS', filter: 'Entryway', image: '/images/homepage/category-grid/entryways.webp' },
    { label: 'LIVING ROOMS', filter: 'Living Room', image: '/images/homepage/category-grid/living-rooms.webp' },
    { label: 'DINING ROOMS', filter: 'Dining Room', image: '/images/homepage/category-grid/classic-pietra-dining-room-with-marble-table-emerald-soleil-velvet-chairs.webp' },
    { label: 'PLAYROOMS', filter: 'Kids', image: '/images/homepage/category-grid/play-rooms.webp' },
    { label: 'KIDS ROOMS', filter: 'Kids', image: '/images/homepage/category-grid/kids-rooms.webp' },
    { label: 'MASTER BEDROOMS', filter: 'Bedroom', image: '/images/homepage/category-grid/master-bedrooms.webp' },
    { label: 'BATHROOMS', filter: 'Bathroom', image: '/images/homepage/category-grid/bathrooms.webp' },
    { label: 'OFFICES', filter: 'Office', image: '/images/homepage/category-grid/offices.webp' },
    { label: 'GAME ROOMS', filter: 'Trends & Projects', image: '/images/homepage/category-grid/game-rooms.webp' },
    { label: 'HOSPITALITY', filter: 'Trends & Projects', image: '/images/homepage/category-grid/hospitality.webp' },
    { label: 'PROJECTS', filter: 'Trends & Projects', image: '/images/projects/thumbnails/contemporary-oasis.webp' },
];

</script>

<template>
    <section aria-label="Explore inspirations by room" class="grid grid-cols-2 gap-[6px] bg-black sm:grid-cols-3">
        <template v-for="(tile, index) in roomTiles" :key="tile.label">
            <button
                type="button"
                class="group relative block aspect-[840/1060] min-w-0 overflow-hidden bg-[#25231f] text-left"
                :aria-label="`Show ${tile.label.toLowerCase()} inspirations`"
                :aria-pressed="props.selectedCategory === tile.filter"
                @click="emit('select', tile.filter)"
            >
                <img
                    :src="tile.image"
                    :alt="`${tile.label.toLowerCase()} luxury interior by Covet House`"
                    width="840"
                    height="1060"
                    :loading="index < 3 ? 'eager' : 'lazy'"
                    :fetchpriority="index === 0 ? 'high' : 'auto'"
                    decoding="async"
                    class="absolute inset-0 h-full w-full object-cover"
                />
                <div class="absolute bottom-0 left-0 right-0 h-1/12 bg-gradient-to-t from-black/50 to-transparent" />
                <span class="absolute inset-x-3 bottom-3 text-center text-[9px] font-medium tracking-[0.12em] text-white sm:bottom-5 sm:text-[13px] sm:tracking-[0.2em] md:text-xs">
                    {{ tile.label }}
                </span>
                <span
                    v-if="props.selectedCategory === tile.filter"
                    class="absolute inset-x-3 bottom-3 border-b border-[#d4b577] sm:bottom-4"
                />
            </button>

            <DesignBookPromoCard v-if="index === 3" variant="hero" />
        </template>
    </section>
</template>
