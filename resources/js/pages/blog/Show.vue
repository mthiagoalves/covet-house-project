<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import BlogHeader from '@/components/blog/BlogHeader.vue';
import { Link } from '@inertiajs/vue3';
import type { BlogArticle, BlogPost } from '@/types/blog';

defineProps<{ post: BlogPost; relatedPosts: BlogArticle[] }>();
function fallbackImage(event: Event): void { (event.target as HTMLImageElement).src = '/images/homepage/category-grid/living-rooms.webp'; }
function formatDate(date: string | null): string {
    return date ? new Intl.DateTimeFormat('en', { year: 'numeric', month: 'long', day: 'numeric' }).format(new Date(date)) : '';
}
</script>

<template>
    <PageSeoHead :title="post.meta_title || `${post.title} | Covet House Blog`" :description="post.meta_description || post.excerpt || post.subtitle || post.title" :image="post.featured_image" :schema="{ '@context': 'https://schema.org', '@type': 'BlogPosting', headline: post.title, description: post.meta_description || post.excerpt, image: [post.featured_image, ...(post.gallery_images || [])], datePublished: post.published_at, author: { '@type': 'Organization', name: post.author_name }, mainEntityOfPage: `https://www.covethouse.eu/blog/${post.slug}` }" />
    <BlogHeader :categories="[]" :filters="{ search: '', category: '' }" />
    <main>
        <article>
            <header class="mx-auto max-w-4xl px-4 pb-8 pt-8 text-center sm:pb-12 sm:pt-12">
                <p class="text-[10px] uppercase tracking-[0.22em] text-[#9e7e43]">{{ post.category }}</p>
                <h1 class="mt-3 font-serif text-3xl leading-tight text-[#171614] sm:text-5xl">{{ post.title }}</h1>
                <p v-if="post.subtitle" class="mt-4 text-base italic text-neutral-500 sm:text-lg">{{ post.subtitle }}</p>
                <p v-if="post.excerpt" class="mx-auto mt-5 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">{{ post.excerpt }}</p>
                <p class="mt-5 text-[10px] uppercase tracking-[0.15em] text-neutral-500">{{ post.author_name }} <span aria-hidden="true">·</span> {{ formatDate(post.published_at) }}</p>
            </header>
            <div class="mx-auto max-w-[1440px] px-0 sm:px-5">
                <img :src="post.featured_image" :alt="post.title" width="1600" height="1000" fetchpriority="high" decoding="async" referrerpolicy="no-referrer" class="max-h-[78vh] w-full bg-neutral-100 object-cover" @error="fallbackImage" />
            </div>
            <div class="prose prose-neutral mx-auto max-w-3xl px-5 py-12 leading-relaxed sm:py-16" v-html="post.content" />
            <div v-if="post.gallery_images?.length" class="mx-auto grid max-w-6xl grid-cols-1 gap-4 px-4 pb-14 md:grid-cols-2">
                <img v-for="(image, index) in post.gallery_images" :key="image" :src="image" :alt="`${post.title} — gallery image ${index + 1}`" width="900" height="700" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="h-full max-h-[700px] w-full object-cover" @error="fallbackImage" />
            </div>
        </article>
        <section v-if="relatedPosts.length" class="bg-[#F7F6F3] py-12 sm:py-16">
            <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10">
                <h2 class="mb-8 text-center text-lg uppercase tracking-[0.2em]">Related Articles</h2>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="article in relatedPosts" :key="article.id">
                        <Link :href="`/blog/${article.slug}`" class="group block">
                            <img :src="article.featured_image" :alt="article.title" width="840" height="630" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]" @error="fallbackImage" />
                            <p class="mt-3 text-[10px] uppercase tracking-[0.18em] text-[#8a795b]">{{ article.category }}</p>
                            <h3 class="mt-1 font-serif text-xl">{{ article.title }}</h3>
                        </Link>
                    </article>
                </div>
            </div>
        </section>
    </main>
</template>
