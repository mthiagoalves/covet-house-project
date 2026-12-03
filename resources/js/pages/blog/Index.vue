<script setup lang="ts">
import BlogCategoryAnchorGrid from '@/components/blog/BlogCategoryAnchorGrid.vue';
import BlogEditorsPickGrid from '@/components/blog/BlogEditorsPickGrid.vue';
import BlogHeroSlider from '@/components/blog/BlogHeroSlider.vue';
import BlogLatestArticlesSlider from '@/components/blog/BlogLatestArticlesSlider.vue';
import CataloguesHero from '@/components/page-components/CataloguesHero.vue';
import PageSeoHead from '@/components/PageSeoHead.vue';
import BlogLayout from '@/layouts/BlogLayout.vue';
import type { BlogArticle, BlogPagination } from '@/types/blog';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

defineOptions({ layout: BlogLayout });

const props = defineProps<{
    featuredPosts: BlogArticle[];
    latestArticles: BlogArticle[];
    searchResults: BlogPagination | null;
    categories: string[];
    editorPicks: Array<{ id: number; name: string; slug: string; brand: string | null; image: string }>;
    filters: { search: string; category: string };
}>();

const visibleSearchResults = computed(() => props.searchResults?.data ?? []);
const isFiltered = computed(() => Boolean(props.filters.search || props.filters.category));
const blogSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'Covet House Blog',
    url: 'https://www.covethouse.eu/blog/',
    description: 'Luxury interior design, architecture and lifestyle stories from Covet House.',
    blogPost: props.latestArticles.slice(0, 12).map((article) => ({
        '@type': 'BlogPosting',
        headline: article.title,
        url: `https://www.covethouse.eu/blog/${article.slug}`,
        image: article.featured_image,
        datePublished: article.published_at,
    })),
}));
</script>

<template>
    <PageSeoHead title="Covet House Blog | Interior Design & Architecture" description="Discover the latest Covet House stories on luxury interior design, architecture, lifestyle, rooms and creative people." image="/images/homepage/category-grid/living-rooms.webp" :schema="blogSchema" />
    <CataloguesHero title="The Ultimate Inspirations Design Book" slug="the-ultimate-inspirations-design-book" />
    <main>
        <h1 class="sr-only">Covet House Blog — Interior Design, Architecture and Lifestyle</h1>
        <BlogHeroSlider v-if="!isFiltered" :posts="featuredPosts" />
        <BlogCategoryAnchorGrid v-if="!isFiltered" />
        <section v-if="searchResults" class="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 lg:px-10">
            <h2 class="mb-8 text-center text-lg uppercase tracking-[0.2em] text-[#171614]">{{ filters.category || 'Search results' }}</h2>
            <p class="mb-5 text-center text-xs text-neutral-500">{{ searchResults.total }} articles found</p>
            <div v-if="visibleSearchResults.length" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article v-for="article in visibleSearchResults" :key="article.id">
                    <Link :href="`/blog/${article.slug}`" class="group block">
                        <img :src="article.featured_image" :alt="article.title" width="840" height="630" loading="lazy" decoding="async" referrerpolicy="no-referrer" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.015]" />
                        <p class="mt-3 text-[10px] uppercase tracking-[0.18em] text-[#8a795b]">{{ article.category }}</p>
                        <h3 class="mt-1 font-serif text-xl">{{ article.title }}</h3>
                    </Link>
                </article>
            </div>
            <p v-else class="text-center text-sm text-neutral-500">No articles match your search.</p>
            <nav v-if="searchResults.links.length > 3" aria-label="Search result pages" class="mt-8 flex flex-wrap justify-center gap-2">
                <template v-for="(link, index) in searchResults.links" :key="`${link.label}-${index}`">
                    <Link v-if="link.url" :href="link.url" preserve-scroll class="border px-3 py-2 text-xs transition-colors" :class="link.active ? 'border-[#171614] bg-[#171614] text-white' : 'border-neutral-300 hover:border-[#9e7e43]'" v-html="link.label" />
                    <span v-else class="px-3 py-2 text-xs text-neutral-400" v-html="link.label" />
                </template>
            </nav>
        </section>
        <BlogLatestArticlesSlider v-if="!isFiltered" :articles="latestArticles" />
        <BlogEditorsPickGrid v-if="!isFiltered" :products="editorPicks" />
    </main>
</template>
