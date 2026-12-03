<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface EditorPick {
    name: string;
    slug: string;
    image: string;
    width: number;
    height: number;
    columns: 4 | 6 | 8;
}

const products: EditorPick[] = [
    { name: 'Pixel Cabinet', slug: 'pixel-cabinet-boca-do-lobo', image: 'cabinets.webp', width: 1276, height: 1076, columns: 6 },
    { name: 'Symphony Sideboard', slug: 'symphony-sideboard-boca-do-lobo', image: 'sideboards.webp', width: 1276, height: 1076, columns: 6 },
    { name: 'Fortuna Dining Table', slug: 'fortuna-dining-table-boca-do-lobo', image: 'dining-tables.webp', width: 1780, height: 887, columns: 8 },
    { name: 'Charla Dining Chair', slug: 'charla-dining-chair-luxxu', image: 'dining-chair-new.webp', width: 887, height: 887, columns: 4 },
    { name: 'Andara II Console', slug: 'brabbu-ardara-faux-marble-console', image: 'consoles-new.webp', width: 887, height: 887, columns: 4 },
    { name: 'Glance Mirror', slug: 'glance-mirror-boca-do-lobo', image: 'mirrors.webp', width: 887, height: 887, columns: 4 },
    { name: 'Empire Wall Lamp', slug: 'empire-wall-lamp-luxxu', image: 'wall-lamps-new.webp', width: 887, height: 887, columns: 4 },
    { name: 'Coltrane Suspension Lamp', slug: 'coltrane-suspension-lamp-delightfull', image: 'suspension-lamps-new.webp', width: 1276, height: 1076, columns: 6 },
    { name: 'Essex Armchair', slug: 'essex-armchair-brabbu', image: 'armchair-m.webp', width: 1276, height: 1076, columns: 6 },
    { name: 'Navarra Center Table', slug: 'navarra-center-table-boca-do-lobo', image: 'center-tables-new.webp', width: 887, height: 887, columns: 4 },
    { name: 'Fitzgerald Modular Sofa', slug: 'fitzgerald-modular-sofa-essential-home', image: 'sofas.webp', width: 1780, height: 887, columns: 8 },
    { name: 'Fantasy Air Balloon Crib / Bed / Sofa', slug: 'fantasy-air-balloon-crib-bed-sofa', image: 'kids-m.webp', width: 1276, height: 1076, columns: 6 },
    { name: 'Lapiaz Freestanding', slug: 'lapiaz-freestanding-maison-valentina', image: 'bathrooms-new.webp', width: 1276, height: 1076, columns: 6 },
];

const columnClasses: Record<EditorPick['columns'], string> = {
    4: 'sm:col-span-6 lg:col-span-4',
    6: 'sm:col-span-6 lg:col-span-6',
    8: 'sm:col-span-12 lg:col-span-8',
};

function fallbackImage(event: Event): void {
    const image = event.target as HTMLImageElement;
    image.onerror = null;
    image.src = '/images/homepage/category-grid/living-rooms.webp';
}
</script>

<template>
    <section aria-labelledby="editors-pick-title" class="bg-white pb-1.5">
        <h2 id="editors-pick-title" class="mb-5 text-center text-base font-normal uppercase tracking-[0.2em] text-[#171614] sm:mb-6 sm:text-lg">
            Editor's Pick
        </h2>

        <div class="grid grid-cols-12 gap-[6px] bg-white sm:auto-rows-[minmax(22rem,55vw)] lg:auto-rows-[minmax(24rem,42vw)]">
            <article
                v-for="product in products"
                :key="product.slug"
                class="group relative col-span-12 aspect-[4/3] min-w-0 overflow-hidden bg-[#a9a394] sm:aspect-auto"
                :class="columnClasses[product.columns]"
            >
                <Link :href="`/products/${product.slug}`" class="absolute inset-0 block" :aria-label="`See ${product.name}`">
                    <img
                        :src="`/images/blog/editor-picks/${product.image}`"
                        :alt="product.name"
                        :width="product.width"
                        :height="product.height"
                        loading="lazy"
                        fetchpriority="auto"
                        decoding="async"
                        class="absolute inset-0 h-full w-full object-cover"
                        @error="fallbackImage"
                    />
                    <span class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent" aria-hidden="true" />
                    <span class="absolute inset-x-3 bottom-5 flex flex-col items-center text-center text-white sm:bottom-6">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.12em] drop-shadow sm:text-[14px] sm:tracking-[0.14em]">
                            {{ product.name }}
                        </span>
                        <span class="mt-1 border-b border-white/80 pb-0.5 text-[9px] uppercase tracking-[0.16em] transition-colors group-hover:border-[#d4b577] sm:text-xs">
                            See More
                        </span>
                    </span>
                </Link>
            </article>
        </div>
    </section>
</template>
