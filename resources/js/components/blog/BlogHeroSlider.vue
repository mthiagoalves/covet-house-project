<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { A11y, Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';

interface BlogCard { id: number; title: string; slug: string; category: string; excerpt?: string | null; featured_image: string; horizontal_thumbnail?: string | null; published_at: string | null }
const props = defineProps<{ posts: BlogCard[] }>();
const modules = [A11y, Navigation];
const slides = computed(() => Array.from({ length: Math.ceil(props.posts.length / 2) }, (_, index) => props.posts.slice(index * 2, index * 2 + 2)));
function handleImageError(event: Event, post: BlogCard, postIndex: number): void {
    const image = event.target as HTMLImageElement;

    if (postIndex === 0 && post.horizontal_thumbnail && image.dataset.fallback !== 'featured') {
        image.dataset.fallback = 'featured';
        image.src = post.featured_image;
        return;
    }

    image.onerror = null;
    image.src = '/images/homepage/category-grid/living-rooms.webp';
}
</script>

<template>
    <section v-if="posts.length" aria-label="Featured blog articles" class="bg-white">
        <Swiper :modules="modules" :navigation="true" :loop="slides.length > 1" class="blog-hero-swiper">
            <SwiperSlide v-for="(pair, index) in slides" :key="`feature-${index}`">
                <div class="grid grid-cols-1 gap-[6px] lg:grid-cols-12">
                    <article v-for="(post, postIndex) in pair" :key="post.id" class="group relative h-[440px] overflow-hidden bg-neutral-800 sm:h-[520px] lg:h-[min(96svh,840px)]" :class="postIndex === 0 ? 'lg:col-span-8' : 'lg:col-span-4'">
                        <Link :href="`/blog/${post.slug}`" class="absolute inset-0 block" :aria-label="`Read ${post.title}`">
                            <img :src="postIndex === 0 ? (post.horizontal_thumbnail || post.featured_image) : post.featured_image" :alt="post.title" width="1600" height="1000" :loading="index === 0 ? 'eager' : 'lazy'" :fetchpriority="index === 0 && postIndex === 0 ? 'high' : 'auto'" decoding="async" referrerpolicy="no-referrer" class="h-full w-full object-cover" @error="handleImageError($event, post, postIndex)" />
                            <span class="absolute inset-0 bg-gradient-to-t from-black/20 via-black/10 to-transparent" aria-hidden="true" />
                            <span class="absolute inset-x-0 bottom-0 p-5 text-left text-white sm:p-6">
                                <h2 class="max-w-3xl text-[15px] font-semibold uppercase leading-[1.18] tracking-[0.015em] sm:text-base lg:text-[18px]">{{ post.title }}</h2>
                                <span class="mt-3 inline-block border-b border-white pb-0.5 text-[10px] font-medium uppercase tracking-[0.12em] transition-colors group-hover:border-[#d4b577] sm:text-[11px]">See More</span>
                            </span>
                        </Link>
                    </article>
                </div>
            </SwiperSlide>
        </Swiper>
    </section>
</template>

