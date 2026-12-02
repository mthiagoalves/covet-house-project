<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import InspirationImage from '@/components/inspirations/InspirationImage.vue';
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Article {
    id: number;
    title: string;
    slug: string;
    category: string;
    excerpt: string;
    featured_image: string;
    author_name: string;
    published_at: string;
    meta_title?: string | null;
    meta_description?: string | null;
}

interface PageLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ArticlePage {
    data: Article[];
    links: PageLink[];
    current_page: number;
    last_page: number;
}

const props = defineProps<{
    articles: ArticlePage;
    filters: { category: string | null; search: string };
}>();

const bookImage = '/images/catalogues-and-ebooks/thumbnails/the-ultimate-inspirations-design-book-featured.webp';
const selectedCategory = computed(() => props.filters.category);
const roomTiles = [
    { label: 'ENTRYWAYS', filter: 'Entryway', image: '/images/homepage/category-grid/entryways.webp' },
    { label: 'LIVING ROOMS', filter: 'Living Room', image: '/images/homepage/category-grid/living-rooms.webp' },
    { label: 'DINING ROOMS', filter: 'Dining Room', image: '/images/homepage/category-grid/classic-pietra-dining-room-with-marble-table-emerald-soleil-velvet-chairs.webp' },
    { label: 'PLAYROOMS', filter: 'Kids', image: '/images/homepage/category-grid/play-rooms.webp' },
    { label: 'KIDS ROOMS', filter: 'Kids', image: '/images/homepage/category-grid/kids-rooms.jpg' },
    { label: 'MASTER BEDROOMS', filter: 'Bedroom', image: '/images/homepage/category-grid/master-bedrooms.jpg' },
    { label: 'BATHROOMS', filter: 'Bathroom', image: '/images/homepage/category-grid/bathrooms.webp' },
    { label: 'OFFICES', filter: 'Office', image: '/images/homepage/category-grid/offices.webp' },
    { label: 'GAME ROOMS', filter: 'Trends & Projects', image: '/images/homepage/category-grid/game-rooms.webp' },
    { label: 'HOSPITALITY', filter: 'Trends & Projects', image: '/images/homepage/category-grid/hospitality.webp' },
    { label: 'PROJECTS', filter: 'Trends & Projects', image: '/images/projects/thumbnails/contemporary-oasis.webp' },
];

const seoTitle = computed(() => selectedCategory.value
    ? `${selectedCategory.value} Inspirations & Ideas | Covet House`
    : 'Inspirations & Ideas | Covet House');
const seoDescription = computed(() => selectedCategory.value
    ? `Explore Covet House luxury ${selectedCategory.value.toLowerCase()} inspiration, interiors and curated design stories.`
    : 'Explore luxury interior design inspiration, curated rooms, exceptional projects and editorial stories by Covet House.');
const seoImage = computed(() => props.articles.data[0]?.featured_image ?? roomTiles[0].image);
const nextPageUrl = computed(() => props.articles.links.at(-1)?.url ?? null);
const schema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'Covet House Inspirations & Ideas',
    description: seoDescription.value,
    url: 'https://www.covethouse.eu/inspirations/',
    blogPost: props.articles.data.map((article) => ({
        '@type': 'BlogPosting',
        headline: article.title,
        url: `https://www.covethouse.eu/inspirations/${article.slug}`,
        image: new URL(article.featured_image, 'https://www.covethouse.eu').toString(),
        datePublished: article.published_at,
    })),
}));

function applyFilters(category: string | null): void {
    router.get('/inspirations', { category: category || undefined }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function chooseCategory(category: string): void {
    applyFilters(selectedCategory.value === category ? null : category);
}

function formattedDate(value: string): string {
    return new Intl.DateTimeFormat('en', { year: 'numeric', month: 'long', day: 'numeric' }).format(new Date(value));
}
</script>

<template>
    <PageSeoHead :title="seoTitle" :description="seoDescription" :image="seoImage" :schema="schema" />

    <div class="bg-white text-[#171614]">
        <section aria-label="Explore inspirations by room" class="grid grid-cols-2 gap-[6px] bg-black sm:grid-cols-3">
            <template v-for="(tile, index) in roomTiles" :key="tile.label">
                <button
                    type="button"
                    class="group relative block aspect-[840/1060] min-w-0 overflow-hidden bg-[#25231f] text-left"
                    :aria-label="`Show ${tile.label.toLowerCase()} inspirations`"
                    :aria-pressed="selectedCategory === tile.filter"
                    @click="chooseCategory(tile.filter)"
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
                    <span class="absolute inset-0" />
                    <span class="absolute inset-x-3 bottom-5 text-center text-[9px] font-medium tracking-[0.12em] text-white sm:bottom-7 sm:text-[10px] sm:tracking-[0.2em] md:text-xs">{{ tile.label }}</span>
                    <span v-if="selectedCategory === tile.filter" class="absolute inset-x-3 bottom-3 border-b border-[#d4b577] sm:bottom-4" />
                </button>

                <Link
                    v-if="index === 3"
                    href="/catalogues-and-ebooks"
                    class="group relative col-span-2 block aspect-[840/1060] min-w-0 overflow-hidden bg-[#211f1b] sm:col-span-1"
                    aria-label="Discover The Ultimate Inspirations Design Book"
                >
                    <img
                        :src="bookImage"
                        alt="The Ultimate Inspirations Design Book by Covet House"
                        width="840"
                        height="1060"
                        loading="lazy"
                        decoding="async"
                        class="absolute inset-0 h-full w-full object-cover"
                    />
                    <span class="absolute inset-0" />
                    <span class="absolute inset-x-4 bottom-6 text-center text-white sm:bottom-7">
                        <span class="block text-[9px] tracking-[0.18em] sm:text-[10px]">THE ULTIMATE INSPIRATIONS</span>
                        <span class="mt-1 block font-serif text-lg leading-tight sm:text-xl">DESIGN BOOK</span>
                        <span class="mt-4 inline-flex bg-white px-5 py-2 text-[9px] tracking-[0.12em] text-black transition-colors group-hover:bg-[#d4b577]">DOWNLOAD NOW</span>
                    </span>
                </Link>
            </template>
        </section>

        <section id="stories" class="mx-auto max-w-full px-0.5 pb-16 pt-1 md:pb-24">
            <header class="flex min-h-9 items-center justify-center px-4 py-4">
                <h1 class="text-center text-[10px] font-medium uppercase tracking-normal text-[#26231f] sm:text-[21px] sm:tracking-[0.14em]">Inspirations &amp; Ideas</h1>
            </header>

            <div class="flex items-center justify-between px-3sm:px-5">
                <p v-if="selectedCategory" class="text-[9px] uppercase tracking-[0.16em] text-[#8a795b] cursor-pointer">{{ selectedCategory }}</p>
                <span v-else />
                <button v-if="selectedCategory" type="button" class="text-[9px] uppercase tracking-[0.14em] text-[#69655f] hover:text-[#9b7d4c] cursor-pointer" @click="applyFilters(null)">CLEAR ALL <span aria-hidden="true">×</span></button>
            </div>

            <div v-if="articles.data.length" class="grid grid-cols-1 gap-[5px] bg-white sm:grid-cols-2 lg:grid-cols-3">
                <template v-for="(article, index) in articles.data" :key="article.id">
                    <article class="group relative min-w-0 overflow-hidden bg-[#25231f]">
                        <Link :href="`/inspirations/${article.slug}`" class="relative block aspect-[840/1060] overflow-hidden" :aria-label="`Read ${article.title}`">
                            <InspirationImage
                                :src="article.featured_image"
                                :alt="article.title"
                                class="absolute inset-0 h-full w-full object-cover"
                            />
                            <span class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-black/20 transition-opacity group-hover:opacity-90" />
                            <span class="absolute inset-x-5 bottom-6 text-center text-white sm:bottom-8 sm:inset-x-7">
                                <span class="block text-[8px] uppercase tracking-[0.2em] text-white/80 sm:text-[9px]">{{ article.category }} <span class="px-1">·</span> {{ formattedDate(article.published_at) }}</span>
                                <span class="mx-auto mt-3 block max-w-[18ch] font-serif text-3xl uppercase leading-[0.92] sm:text-4xl xl:text-[2.65rem]">{{ article.title }}</span>
                                <span class="mx-auto mt-3 block max-w-sm line-clamp-2 text-[10px] leading-4 text-white/85 sm:text-xs sm:leading-5">{{ article.excerpt }}</span>
                                <span class="mt-5 inline-block border-b border-[#d4b577] pb-1 text-[8px] tracking-[0.18em] sm:text-[9px]">READ MORE <span class="ml-1">→</span></span>
                            </span>
                        </Link>
                    </article>

                    <Link
                        v-if="index === 6"
                        href="/catalogues-and-ebooks"
                        class="group relative block aspect-[840/1060] min-w-0 overflow-hidden bg-[#211f1b]"
                        aria-label="Download The Ultimate Inspirations Design Book"
                    >
                        <img
                            :src="bookImage"
                            alt="The Ultimate Inspirations Design Book by Covet House"
                            width="840"
                            height="1060"
                            loading="lazy"
                            decoding="async"
                            class="absolute inset-0 h-full w-full object-cover"
                        />
                        <span class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-black/5" />
                        <span class="absolute inset-x-5 bottom-7 text-center text-white sm:bottom-9">
                            <span class="block text-[9px] tracking-[0.17em] sm:text-[10px]">THE ULTIMATE INSPIRATIONS</span>
                            <span class="mt-1 block font-serif text-2xl leading-tight sm:text-3xl">DESIGN BOOK</span>
                            <span class="mt-5 inline-flex bg-white px-6 py-2 text-[9px] tracking-[0.12em] text-black transition-colors group-hover:bg-[#d4b577]">DISCOVER MORE</span>
                        </span>
                    </Link>
                </template>
            </div>

            <p v-else class="px-5 py-20 text-center font-serif text-2xl text-[#777168]">No stories found in this collection.</p>

            <div v-if="nextPageUrl && articles.current_page < articles.last_page" class="flex justify-center py-10">
                <Link :href="nextPageUrl" preserve-scroll class="border-b border-[#777168] px-4 pb-2 text-[9px] uppercase tracking-[0.22em] text-[#3e3a34] transition-colors hover:border-[#a18452] hover:text-[#a18452]">LOAD MORE</Link>
            </div>
        </section>

    </div>
</template>
