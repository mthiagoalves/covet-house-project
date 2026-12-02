<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { A11y, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

interface BlogCard { id: number; title: string; slug: string; category: string; excerpt?: string | null; featured_image: string; published_at: string | null }
defineProps<{ articles: BlogCard[] }>();
const modules = [A11y, Navigation, Pagination];
function fallbackImage(event: Event): void { (event.target as HTMLImageElement).src = '/images/homepage/category-grid/living-rooms.webp'; }
</script>

<template>
    <section v-if="articles.length" class="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 sm:py-16 lg:px-10">
        <h2 class="mb-8 text-center text-lg uppercase tracking-[0.2em] text-[#171614] sm:mb-10 sm:text-[22px]">Latest Articles</h2>
        <Swiper :modules="modules" :navigation="true" :pagination="{ clickable: true }" :space-between="16" :breakpoints="{ 640: { slidesPerView: 2, spaceBetween: 20 }, 1024: { slidesPerView: 3, spaceBetween: 24 } }" :slides-per-view="1" class="blog-articles-swiper">
            <SwiperSlide v-for="article in articles" :key="article.id" class="h-auto">
                <article class="h-full pb-10">
                    <Link :href="`/blog/${article.slug}`" class="group block">
                        <div class="aspect-[4/3] overflow-hidden bg-neutral-100"><img :src="article.featured_image" :alt="article.title" width="840" height="630" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.025]" @error="fallbackImage" /></div>
                        <p class="mt-4 text-[10px] uppercase tracking-[0.18em] text-[#8a795b]">{{ article.category }}</p>
                        <h3 class="mt-1.5 line-clamp-2 font-serif text-lg leading-snug text-[#171614] sm:text-xl">{{ article.title }}</h3>
                        <span class="mt-3 inline-block border-b border-[#d4b577] pb-0.5 text-[10px] uppercase tracking-[0.18em]">See More</span>
                    </Link>
                </article>
            </SwiperSlide>
        </Swiper>
    </section>
</template>
