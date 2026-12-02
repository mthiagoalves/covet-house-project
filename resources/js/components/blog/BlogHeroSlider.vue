<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { A11y, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

interface BlogCard { id: number; title: string; slug: string; category: string; excerpt?: string | null; featured_image: string; published_at: string | null }
const props = defineProps<{ posts: BlogCard[] }>();
const modules = [A11y, Navigation, Pagination];
const slides = computed(() => Array.from({ length: Math.ceil(props.posts.length / 2) }, (_, index) => props.posts.slice(index * 2, index * 2 + 2)));
function fallbackImage(event: Event): void { (event.target as HTMLImageElement).src = '/images/homepage/category-grid/living-rooms.webp'; }
</script>

<template>
    <section v-if="posts.length" class="bg-black">
        <Swiper :modules="modules" :navigation="true" :pagination="{ clickable: true }" :loop="slides.length > 1" class="blog-hero-swiper">
            <SwiperSlide v-for="(pair, index) in slides" :key="`feature-${index}`">
                <div class="grid grid-cols-1 gap-[6px] lg:grid-cols-12">
                    <article v-for="(post, postIndex) in pair" :key="post.id" class="group relative h-[440px] overflow-hidden bg-neutral-800 sm:h-[520px] lg:h-[580px]" :class="postIndex === 0 ? 'lg:col-span-8' : 'lg:col-span-4'">
                        <Link :href="`/blog/${post.slug}`" class="absolute inset-0 block" :aria-label="`Read ${post.title}`">
                            <img :src="post.featured_image" :alt="post.title" width="1200" height="900" :loading="index === 0 && postIndex === 0 ? 'eager' : 'lazy'" :fetchpriority="index === 0 && postIndex === 0 ? 'high' : 'auto'" decoding="async" referrerpolicy="no-referrer" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.025]" @error="fallbackImage" />
                            <span class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent" />
                            <span class="absolute inset-x-0 bottom-0 p-6 text-center text-white sm:p-10 lg:p-12">
                                <span class="block text-[10px] tracking-[0.2em] uppercase text-[#d4b577]">{{ post.category }}</span>
                                <span class="mx-auto mt-3 block max-w-3xl font-serif text-2xl leading-[1.08] sm:text-3xl" :class="postIndex === 0 ? 'lg:text-[34px]' : 'lg:text-2xl'">{{ post.title }}</span>
                                <span class="mt-5 inline-block border-b border-white pb-1 text-[10px] uppercase tracking-[0.2em] transition-colors group-hover:border-[#d4b577]">See More</span>
                            </span>
                        </Link>
                    </article>
                </div>
            </SwiperSlide>
        </Swiper>
    </section>
</template>

<style scoped>
:deep(.swiper-button-next), :deep(.swiper-button-prev) { color: white; opacity: .75; }
:deep(.swiper-button-next)::after, :deep(.swiper-button-prev)::after { font-size: 22px; }
:deep(.swiper-pagination-bullet) { background: white; opacity: .55; }
:deep(.swiper-pagination-bullet-active) { background: #d4b577; opacity: 1; }
</style>
