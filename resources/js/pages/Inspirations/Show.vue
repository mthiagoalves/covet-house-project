<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import InspirationImage from '@/components/inspirations/InspirationImage.vue';
import 'swiper/css';
import 'swiper/css/navigation';
import { Navigation } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, ref } from 'vue';

interface ContentBlock {
    heading?: string;
    image?: string;
    caption?: string;
    body?: string;
}

interface ArticleSummary {
    id: number;
    title: string;
    slug: string;
    category: string;
    excerpt: string;
    subtitle?: string | null;
    featured_image: string;
}

interface ProductItem {
    id: number;
    name: string;
    slug: string;
    image: string;
    brand: { name: string; slug: string };
    category: { name: string; slug: string };
}

interface Article extends ArticleSummary {
    content: string;
    content_blocks: ContentBlock[] | null;
    featured_product_slugs: string[] | null;
    gallery_images: string[] | null;
    tags: string[] | null;
    author_name: string;
    published_at: string;
    meta_title?: string | null;
    meta_description?: string | null;
}

interface ProductCategory { id: number; name: string; slug: string }

const props = defineProps<{
    article: Article;
    previousInspiration: ArticleSummary | null;
    nextInspiration: ArticleSummary | null;
    relatedInspirations: ArticleSummary[];
    shopTheLookProducts: ProductItem[];
    showcaseProducts: ProductItem[];
    productCategories: ProductCategory[];
}>();

const inquiryOpen = ref(false);
const inquiryContext = ref('');
const inquiryType = ref<'Catalogue' | 'Inquiry'>('Inquiry');
const realImages = computed(() => [...new Set([
    props.article.featured_image,
    ...(props.article.gallery_images ?? []),
    ...(props.article.content_blocks ?? []).map((block) => block.image ?? ''),
].filter((image): image is string => Boolean(image)))]);
const images = computed(() => realImages.value);
const imageLoadErrors = ref<Record<string, boolean>>({});
const galleryModules = [Navigation];
const galleryBreakpoints = {
    640: { slidesPerView: 2 },
    1024: { slidesPerView: 3 },
};
const title = computed(() => props.article.meta_title || props.article.title);
const description = computed(() => props.article.meta_description || props.article.excerpt);
const contentBlocks = computed(() => props.article.content_blocks?.filter((block) => block && (block.body || block.image || block.heading)) ?? []);

const schema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'BlogPosting',
    headline: props.article.title,
    description: description.value,
    image: images.value.map((image) => new URL(image, 'https://www.covethouse.eu').toString()),
    datePublished: props.article.published_at,
    author: { '@type': 'Organization', name: props.article.author_name },
    publisher: { '@type': 'Organization', name: 'Covet House', url: 'https://www.covethouse.eu/' },
    articleSection: props.article.category.split(',').map((category) => category.trim()),
    keywords: props.article.tags ?? [],
    mainEntityOfPage: `https://www.covethouse.eu/inspirations/${props.article.slug}`,
    breadcrumb: {
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Inspirations', item: 'https://www.covethouse.eu/inspirations' },
            { '@type': 'ListItem', position: 2, name: props.article.title, item: `https://www.covethouse.eu/inspirations/${props.article.slug}` },
        ],
    },
}));

function markImageFailed(image: string): void {
    imageLoadErrors.value = { ...imageLoadErrors.value, [image]: true };
}

function openInquiry(context: string, type: 'Catalogue' | 'Inquiry' = 'Inquiry'): void {
    inquiryContext.value = context;
    inquiryType.value = type;
    inquiryOpen.value = true;
}

function displayCategory(category: string): string {
    return category.split(',').map((item) => item.trim()).join(' · ');
}
</script>

<template>
    <PageSeoHead :title="title" :description="description" :image="images[0] ?? article.featured_image" :schema="schema" />

    <main class="bg-white text-[#111111]">
       

        <section v-if="images.length" aria-label="Article image gallery" class="w-full">
            <Swiper
                :modules="galleryModules"
                :slides-per-view="1"
                :space-between="4"
                :breakpoints="galleryBreakpoints"
                :navigation="true"
                :loop="images.length > 3"
                :watch-overflow="false"
                :grab-cursor="true"
                class="inspiration-hero-swiper h-[80svh] min-h-[420px] max-h-[960px] w-full bg-[#171614]"
            >
                <SwiperSlide v-for="(image, index) in images" :key="image" class="h-full overflow-hidden bg-[#f3f2ee]">
                    <img
                        v-if="!imageLoadErrors[image]"
                        :src="image"
                        :alt="`${article.title} — editorial image ${index + 1}`"
                        width="840"
                        height="1060"
                        :loading="index < 3 ? 'eager' : 'lazy'"
                        :fetchpriority="index === 0 ? 'high' : 'auto'"
                        decoding="async"
                        class="h-full w-full object-cover"
                        @error="markImageFailed(image)"
                    />
                    <div v-else class="grid h-full w-full place-items-center bg-[#e8e4dc] text-xs uppercase tracking-[0.2em] text-[#716a60]" role="img" :aria-label="`${article.title} image unavailable`">Covet House</div>
                </SwiperSlide>
            </Swiper>
        </section>

        <section class="mx-auto max-w-5xl px-5 py-9 md:px-8 md:py-14">
            <template v-if="contentBlocks.length">
                <article v-for="(block, index) in contentBlocks" :key="`${block.heading ?? 'editorial'}-${index}`" class="py-7 md:py-10">
                    <figure v-if="block.image" class="mx-auto max-w-5xl">
                        <InspirationImage :src="block.image" :alt="block.caption || block.heading || article.title" class="mx-auto max-h-[82vh] w-full bg-[#f7f7f5] object-contain" />
                        <figcaption v-if="block.caption" class="mt-3 text-center text-[10px] uppercase tracking-[0.14em] text-neutral-500">{{ block.caption }}</figcaption>
                    </figure>
                    <div class="mx-auto max-w-3xl px-1 py-7 md:px-0 md:py-9">
                        <h2 v-if="block.heading" class="mb-4 text-center font-serif text-2xl font-light md:text-3xl">{{ block.heading }}</h2>
                        <div v-if="block.body" class="inspiration-prose text-[15px] leading-relaxed text-neutral-700 md:text-base" v-html="block.body" />
                    </div>
                </article>
            </template>
            <div v-else class="mx-auto max-w-3xl py-4">
                <div class="inspiration-prose text-[15px] leading-relaxed text-neutral-700 md:text-base" v-html="article.content" />
                <InspirationImage v-for="(image, index) in article.gallery_images ?? []" :key="`${image}-${index}`" :src="image" :alt="`${article.title} gallery image ${index + 1}`" class="mx-auto my-10 max-h-[82vh] w-full bg-[#f7f7f5] object-contain" />
            </div>
            <div v-if="article.tags?.length" class="mx-auto mt-6 flex max-w-3xl flex-wrap gap-2 border-t border-neutral-200 pt-6">
                <span v-for="tag in article.tags" :key="tag" class="border border-neutral-300 px-3 py-1.5 text-[9px] uppercase tracking-[0.12em] text-neutral-600"># {{ tag }}</span>
            </div>
        </section>

    
    </main>
</template>

