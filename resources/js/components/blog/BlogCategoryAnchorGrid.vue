<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import DesignBookPromoCard from '@/components/inspirations/DesignBookPromoCard.vue';

interface EditorialCard {
    href: string;
    category: string;
    image: string;
    excerpt: string;
}

const categories = [
    { title: 'Interior Design', filter: 'Interior Design', image: '/images/blog/grid/interior-design.webp' },
    { title: 'Architecture', filter: 'Architecture', image: '/images/blog/grid/architecture.webp' },
    { title: 'Lifestyle', filter: 'Lifestyle', image: '/images/blog/grid/lifestyle.webp' },
];

// Editorial placeholders matching the production WordPress query order.
const articles: EditorialCard[] = [
    {
        href: '/blog/biggest-luxury-interior-design-trends-new-york-right-now/',
        category: 'Interior Design',
        image: '/images/blog/grid/5-biggest-luxury-interior-design-trends-nyc-scaled.webp',
        excerpt: 'The 5 Biggest Luxury Interior Design Trends in New York Right Now',
    },
    {
        href: '/blog/inspiring-living-room-designs-luxurious-retreat/',
        category: 'Interiors: Living rooms',
        image: '/images/blog/grid/12-inspiring-living-rooms-1.webp',
        excerpt: '12 Inspiring Living Room Designs for a Luxurious Retreat',
    },
    {
        href: '/blog/7-best-interior-designers-in-new-york/',
        category: 'Interior Designers',
        image: '/images/blog/grid/7.webp',
        excerpt: 'The 7 Best Interior Designers in New York',
    },
    {
        href: '/blog/exquisite-dining-spaces-designed-luxe-gatherings/',
        category: 'Interiors: Dining rooms',
        image: '/images/blog/grid/1-scaled.webp',
        excerpt: '14 Exquisite Dining Spaces Designed for Luxe Gatherings',
    },
    {
        href: '/blog/a-worldwide-selection-of-50-wonderful-branded-residences/',
        category: 'Architecture',
        image: '/images/blog/grid/2-scaled.webp',
        excerpt: 'A Worldwide Selection of 50 Wonderful Branded Residences',
    },
    {
        href: '/blog/statement-making-luxury-entryway-designs-new-york/',
        category: 'Interiors: Entryways',
        image: '/images/blog/grid/3-scaled.webp',
        excerpt: 'Statement Making: 6 Luxury Entryway Designs In New York',
    },
    {
        href: '/blog/boutique-hotels-redefine-personalized-luxury/',
        category: 'Lifestyle',
        image: '/images/blog/grid/4.webp',
        excerpt: 'How Boutique Hotels Redefine Personalized Luxury',
    },
    {
        href: '/blog/best-color-combinations-luxury-interiors-2025/',
        category: 'Interior Design',
        image: '/images/blog/grid/ezgif-409b5581ed4b3.webp',
        excerpt: 'The Best Color Combinations For Luxury Interiors In 2025',
    },
    {
        href: '/blog/contemporary-living-rooms-epitomize-modern-elegance/',
        category: 'Interiors: Living rooms',
        image: '/images/blog/grid/14-contemporary-lviing-rooms-scaled.webp',
        excerpt: '14 Contemporary Living Rooms That Epitomize Modern Elegance',
    },
    {
        href: '/blog/top-interior-design-firms-from-tokyo/',
        category: 'Interior Designers',
        image: '/images/blog/grid/tokyo.webp',
        excerpt: 'Top 20 Interior Design Firms From Tokyo',
    },
    {
        href: '/blog/experience-elegance-high-end-restaurants-unforgettable-ambiance/',
        category: 'Interiors: Dining rooms',
        image: '/images/blog/grid/high-end-restaurants-1-scaled.webp',
        excerpt: 'Experience Elegance: High-end Restaurants With Unforgettable Ambiance',
    },
    {
        href: '/blog/best-luxury-retail-stores-in-new-york/',
        category: 'Architecture',
        image: '/images/blog/grid/8-scaled.webp',
        excerpt: 'The Best Luxury Retail Stores In New York',
    },
    {
        href: '/blog/12-captivating-foyers-that-set-the-tone-for-your-homes-grandeur/',
        category: 'Interiors: Entryways',
        image: '/images/blog/grid/9-scaled.webp',
        excerpt: '12 Captivating Foyers That Set the Tone for Your Home’s Grandeur',
    },
    {
        href: '/blog/luxury-watches-tell-stories-heritage/',
        category: 'Lifestyle',
        image: '/images/blog/grid/categoria-lifestyle.webp',
        excerpt: 'How Luxury Watches Tell Stories Of Heritage',
    },
];

function filterCategory(category: string): void {
    router.get('/blog', { category }, { preserveScroll: true, preserveState: true });
}

function fallbackImage(event: Event): void {
    const image = event.target as HTMLImageElement;
    image.onerror = null;
    image.src = '/images/homepage/category-grid/living-rooms.webp';
}
</script>

<template>
    <section aria-label="Explore blog categories"
        class="grid grid-cols-1 gap-[6px] bg-white sm:grid-cols-2 lg:grid-cols-3 mt-1.5">
        <button v-for="(category, index) in categories" :key="category.title"
            class="group relative aspect-[840/1060] overflow-hidden bg-neutral-800 text-left text-white cursor-pointer"
            @click="filterCategory(category.filter)">
            <img :src="category.image" :alt="`${category.title} editorial stories`" width="840" height="1060"
                :loading="index < 3 ? 'eager' : 'lazy'" :fetchpriority="index === 0 ? 'high' : 'auto'" decoding="async"
                class="absolute inset-0 h-full w-full object-cover"
                @error="fallbackImage" />
            <span class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent"
                aria-hidden="true" />

            <span class="absolute inset-x-0 bottom-0 p-5 text-left text-white sm:p-6">
                <h2
                    class="max-w-3xl text-[15px] font-semibold uppercase leading-[1.18] tracking-[0.015em] sm:text-base lg:text-[18px]">
                    {{ category.title }}</h2>
                <span
                    class="mt-1 inline-block border-b border-white pb-0.5 text-[10px] font-medium uppercase tracking-[0.12em] transition-colors group-hover:border-[#d4b577] sm:text-[11px]">READ More</span>
            </span>
        </button>
    </section>

    <section aria-label="Latest editorial stories" class="bg-white mt-1.5">
        <div class="grid grid-cols-1 gap-[6px] bg-white sm:grid-cols-2 lg:grid-cols-3">
            <template v-for="(article, index) in articles" :key="article.image">
                <article class="group relative aspect-[840/1060] min-w-0 overflow-hidden bg-neutral-800 text-white">
                    <Link :href="article.href"
                        :aria-label="`Explore ${article.category} articles: ${article.excerpt}`"
                        class="absolute inset-0 block">
                        <img :src="article.image" :alt="article.excerpt" width="840" height="1060" loading="lazy"
                            decoding="async"
                            class="absolute inset-0 h-full w-full object-cover"
                            @error="fallbackImage" />
                        <span class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/20 to-transparent"
                            aria-hidden="true" />
                        <span class="absolute inset-x-5 bottom-6 sm:bottom-7">
                            <span
                                class="max-w-3xl text-[15px] font-semibold uppercase leading-[1.18] tracking-[0.015em] sm:text-base lg:text-[18px]">{{
                                    article.category }}</span>
                            <span class="block max-w-lg uppercase text-xl leading-tight sm:text-[13px]">{{ article.excerpt
                            }}</span>
                            <span
                                class="mt-3 inline-block border-b border-white pb-0.5 text-[10px] font-medium uppercase tracking-[0.12em] transition-colors group-hover:border-[#d4b577] sm:text-[11px]">Read
                                More</span>
                        </span>
                    </Link>
                </article>
                <DesignBookPromoCard v-if="index === 6" :key="`design-book-promo-${index}`" variant="feed" />
            </template>
        </div>
    </section>
</template>
