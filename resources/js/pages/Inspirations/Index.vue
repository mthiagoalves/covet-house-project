<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import DesignBookPromoCard from '@/components/inspirations/DesignBookPromoCard.vue';
import InspirationArticleCard from '@/components/inspirations/InspirationArticleCard.vue';
import InspirationRoomGrid from '@/components/inspirations/InspirationRoomGrid.vue';
import type { Article, ArticlePage } from '@/types/inspirations';
import { router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import CategorySlider from '@/components/page-components/CategorySlider.vue';
import BestSellersProducts from '@/components/page-components/BestSellersProducts.vue';

const props = defineProps<{
    articles: ArticlePage;
    filters: { category: string | null; search: string };
    relatedProducts: any[];

}>();

const loadedArticles = ref<Article[]>([...props.articles.data]);
const isLoadingMore = ref(false);
const selectedCategory = computed(() => props.filters.category);

const seoTitle = computed(() => selectedCategory.value
    ? `${selectedCategory.value} Inspirations & Ideas | Covet House`
    : 'Inspirations & Ideas | Covet House');
const seoDescription = computed(() => selectedCategory.value
    ? `Explore Covet House luxury ${selectedCategory.value.toLowerCase()} inspiration, interiors and curated design stories.`
    : 'Explore luxury interior design inspiration, curated rooms, exceptional projects and editorial stories by Covet House.');
const seoImage = computed(() => loadedArticles.value[0]?.featured_image ?? '/images/homepage/category-grid/entryways.webp');
const nextPageUrl = computed(() => props.articles.next_page_url);
const schema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'Covet House Inspirations & Ideas',
    description: seoDescription.value,
    url: 'https://www.covethouse.eu/inspirations/',
    blogPost: props.articles.data.slice(0, 20).map((article) => ({
        '@type': 'BlogPosting',
        headline: article.title,
        url: `https://www.covethouse.eu/inspirations/${article.slug}`,
        image: new URL(article.featured_image, 'https://www.covethouse.eu').toString(),
        datePublished: article.published_at,
    })),
}));

function applyFilters(category: string | null): void {
    router.get('/inspirations', {
        category: category || undefined,
        search: props.filters.search || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function loadMore(): void {
    if (!nextPageUrl.value || isLoadingMore.value) {
        return;
    }

    router.get(nextPageUrl.value, {}, {
        preserveState: true,
        preserveScroll: true,
        only: ['articles'],
        onStart: () => {
            isLoadingMore.value = true;
        },
        onSuccess: (page) => {
            const nextArticles = (page.props.articles as ArticlePage | undefined)?.data ?? [];
            const loadedIds = new Set(loadedArticles.value.map((article) => article.id));

            loadedArticles.value = [
                ...loadedArticles.value,
                ...nextArticles.filter((article) => {
                    if (loadedIds.has(article.id)) {
                        return false;
                    }

                    loadedIds.add(article.id);

                    return true;
                }),
            ];
        },
        onFinish: () => {
            isLoadingMore.value = false;
        },
    });
}

watch(
    () => [props.filters.category, props.filters.search] as const,
    ([category, search], [previousCategory, previousSearch]) => {
        if (category !== previousCategory || search !== previousSearch) {
            loadedArticles.value = [...props.articles.data];
        }
    },
    { flush: 'post' },
);

function chooseCategory(category: string): void {
    applyFilters(selectedCategory.value === category ? null : category);
}

</script>

<template>
    <PageSeoHead :title="seoTitle" :description="seoDescription" :image="seoImage" :schema="schema" />

    <div class="bg-white text-[#171614]">
        <InspirationRoomGrid :selected-category="selectedCategory" @select="chooseCategory" />

        <section id="stories" class="mx-auto max-w-full px-0.5 pb-16 pt-1 md:pb-10">
            <header class="flex min-h-9 items-center justify-center px-4 py-4">
                <h1
                    class="text-center text-[10px] font-medium uppercase tracking-normal text-[#26231f] sm:text-[21px] sm:tracking-[0.14em]">
                    Inspirations &amp; Ideas</h1>
            </header>

            <div class="flex items-center justify-between px-3 sm:px-5">
                <p v-if="selectedCategory" class="text-[9px] uppercase tracking-[0.16em] text-[#8a795b] cursor-pointer">
                    {{
                        selectedCategory }}</p>
                <span v-else />
                <button v-if="selectedCategory" type="button"
                    class="text-[9px] uppercase tracking-[0.14em] text-[#69655f] hover:text-[#9b7d4c] cursor-pointer"
                    @click="applyFilters(null)">CLEAR ALL <span aria-hidden="true">×</span></button>
            </div>

            <div v-if="loadedArticles.length" class="grid grid-cols-1 gap-[5px] bg-white sm:grid-cols-2 lg:grid-cols-3">
                <template v-for="(article, index) in loadedArticles" :key="article.id">
                    <InspirationArticleCard :article="article" />
                    <DesignBookPromoCard v-if="(index + 1) % 10 === 0" :key="'ad-block-' + (index + 1)" />
                </template>
            </div>

            <p v-else class="px-5 py-20 text-center font-serif text-2xl text-[#777168]">No stories found in this
                collection.</p>

            <div v-if="articles.total" class="flex flex-col items-center gap-4 pt-5">
                <button v-if="nextPageUrl" type="button"
                    class="inline-flex items-center gap-2 border-b border-[#777168] px-4 pb-2 text-[10px] uppercase tracking-[0.22em] text-[#3e3a34] transition-colors hover:border-[#a18452] hover:text-[#a18452] disabled:cursor-wait disabled:opacity-60"
                    :disabled="isLoadingMore" @click="loadMore">
                    <span v-if="isLoadingMore"
                        class="h-3 w-3 animate-spin rounded-full border border-[#a18452] border-t-transparent"
                        aria-hidden="true" />
                    {{ isLoadingMore ? 'LOADING...' : 'LOAD MORE' }}
                </button>
            </div>
        </section>

        <CategorySlider class="mt-1" />

        <BestSellersProducts :products="relatedProducts" class="pt-1.5 bg-[#eeeeee]" />
    </div>


</template>
