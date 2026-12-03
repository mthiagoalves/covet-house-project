<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { A11y, Navigation } from 'swiper/modules';
import type { Swiper as SwiperInstance } from 'swiper';
import 'swiper/css';
import 'swiper/css/navigation';

interface BlogCard {
    id: number;
    title: string;
    slug: string;
    category: string;
    excerpt?: string | null;
    featured_image: string;
    published_at: string | null;
}

defineProps<{ articles: BlogCard[] }>();

const modules = [A11y, Navigation];
const progress = ref(0);
let swiperInstance: SwiperInstance | null = null;

function updateProgress(swiper: SwiperInstance | null = swiperInstance): void {
    if (!swiper || swiper.slides.length === 0) {
        progress.value = 0;
        return;
    }

    const configuredSlides = swiper.params.slidesPerView;
    const visibleSlides = typeof configuredSlides === 'number' ? configuredSlides : swiper.slidesPerViewDynamic();
    const articleCount = swiper.slides.length;
    const visibleEnd = (swiper.realIndex + visibleSlides) % articleCount;
    progress.value = ((visibleEnd === 0 ? articleCount : visibleEnd) / articleCount) * 100;
}

function onSwiper(swiper: SwiperInstance): void {
    swiperInstance = swiper;
    updateProgress(swiper);
}

function onSlideChange(swiper: SwiperInstance): void {
    updateProgress(swiper);
}

function onBreakpoint(swiper: SwiperInstance): void {
    updateProgress(swiper);
}

function fallbackImage(event: Event): void {
    const image = event.target as HTMLImageElement;
    image.onerror = null;
    image.src = '/images/homepage/category-grid/living-rooms.webp';
}
</script>

<template>
    <section v-if="articles.length" aria-labelledby="latest-articles-title" class="bg-white pb-6 sm:pb-8">
        <h2 id="latest-articles-title" class="flex min-h-[58px] items-center justify-center px-4 text-center text-base uppercase tracking-[0.2em] text-[#171614] sm:min-h-[58px] sm:text-lg">
            Latest <span class="ml-1.5 font-semibold">Articles</span>
        </h2>

        <Swiper
            :modules="modules"
            :navigation="true"
            :slides-per-view="1"
            :space-between="6"
            :loop="true"
            :breakpoints="{ 640: { slidesPerView: 2, spaceBetween: 6 }, 1024: { slidesPerView: 3, spaceBetween: 6 } }"
            class="blog-articles-swiper w-full"
            @swiper="onSwiper"
            @slide-change="onSlideChange"
            @breakpoint="onBreakpoint"
        >
            <SwiperSlide v-for="(article, index) in articles.slice(0, 12)" :key="article.id" class="h-auto">
                <article class="group relative aspect-[5/6] min-w-0 overflow-hidden bg-neutral-900 text-white">
                    <Link :href="`/blog/${article.slug}`" class="absolute inset-0 block" :aria-label="`Read ${article.title}`">
                        <img
                            :src="article.featured_image"
                            :alt="article.title"
                            width="840"
                            height="1008"
                            loading="lazy"
                            decoding="async"
                            referrerpolicy="no-referrer"
                            class="absolute inset-0 h-full w-full object-cover"
                            @error="fallbackImage"
                        />
                        <span class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent" aria-hidden="true" />
                        <span class="absolute inset-x-5 bottom-6 sm:inset-x-5 sm:bottom-7 lg:inset-x-5">
                            <span class="max-w-3xl text-[15px] font-semibold uppercase leading-[1.18] tracking-[0.015em] sm:text-base lg:text-[18px]">{{ article.category }}</span>
                            <span class="block max-w-lg uppercase text-xl leading-tight sm:text-[13px]">{{ article.title }}</span>
                            <span class="mt-3 inline-block border-b border-white pb-0.5 text-[10px] font-medium uppercase tracking-[0.12em] transition-colors group-hover:border-[#d4b577] sm:text-[11px]">See More</span>
                        </span>
                    </Link>
                </article>
            </SwiperSlide>
        </Swiper>

        <div class="mx-[3.4%] mt-4 h-[4px] overflow-hidden bg-[#e5e5e5]" role="progressbar" aria-label="Latest articles carousel progress" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="Math.round(progress)">
            <span class="block h-full bg-[#b99a62] transition-[width] duration-300 ease-out" :style="{ width: `${progress}%` }" />
        </div>
    </section>
</template>
