<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
interface Pick { id: number; name: string; slug: string; brand: string | null; image: string }
defineProps<{ products: Pick[] }>();
function fallbackImage(event: Event): void { (event.target as HTMLImageElement).src = '/images/homepage/category-grid/white-lapiaz-sideboard-gold-resin-inlay.webp'; }
</script>

<template>
    <section v-if="products.length" class="bg-[#F7F6F3] py-12 sm:py-16">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10">
            <h2 class="mb-8 text-center text-lg uppercase tracking-[0.2em] text-[#171614] sm:mb-10 sm:text-[22px]">Editor's Pick</h2>
            <div class="grid grid-cols-2 gap-5 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                <article v-for="product in products" :key="product.id" class="min-w-0">
                    <Link :href="`/products/${product.slug}`" class="group block">
                        <div class="aspect-square overflow-hidden bg-white p-5 sm:p-6"><img :src="product.image" :alt="product.name" width="600" height="600" loading="lazy" decoding="async" class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-[1.03]" @error="fallbackImage" /></div>
                        <p class="mt-3 text-[10px] uppercase tracking-[0.16em] text-[#8a795b]">{{ product.brand || 'Covet House' }}</p>
                        <h3 class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-[#171614]">{{ product.name }}</h3>
                        <span class="mt-2 inline-block border-b border-[#d4b577] pb-0.5 text-[10px] uppercase tracking-[0.18em]">See More</span>
                    </Link>
                </article>
            </div>
        </div>
    </section>
</template>
