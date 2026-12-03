<script setup lang="ts">
import { Link, router, useForm } from '@inertiajs/vue3';
import { ChevronDown, Heart, Menu, Search, X } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { useSearchModal } from '@/composables/useSearchModal';

const props = defineProps<{ categories: string[]; filters: { search: string; category: string } }>();
const { openWithQuery: openProductSearch } = useSearchModal();
const newsletter = useForm({ formType: 'Newsletter', email: '', privacy_policy: true });
const subscribed = ref(false);
const isScrolled = ref(false);
const isInteriorOpen = ref(false);
const isMobileOpen = ref(false);
const isMobileSearchOpen = ref(false);
const isSearchModeOpen = ref(false);
const searchMode = ref<'Posts' | 'Products'>('Posts');
const searchTerm = ref(props.filters.search);
const headerElement = ref<HTMLElement | null>(null);
const headerStart = ref<number | null>(null);
const isPinned = ref(false);
const searchModes = ['Posts', 'Products'] as const;
let subscribedTimer: ReturnType<typeof setTimeout> | undefined;

const interiorCategories = [
    'Interior Designers', 'Interviews', 'Living Room', 'Dining Room', 'Bedroom',
    'Bathroom', 'Home Office', 'Entryway', 'Hallway', 'Kids Bedrooms',
];
const socialLinks = [
    { name: 'Instagram', href: 'https://www.instagram.com/covethouse_/', src: 'instagram.webp' },
    { name: 'TikTok', href: 'https://www.tiktok.com/@covethouse_', src: 'tiktok.webp' },
    { name: 'LinkedIn', href: 'https://www.linkedin.com/company/covethousedesign', src: 'linkedin.webp' },
    { name: 'Pinterest', href: 'https://www.pinterest.com/covet__house/', src: 'pinterest.webp' },
    { name: 'Facebook', href: 'https://www.facebook.com/covetlounge', src: 'facebook.webp' },
];

function updateScrollState(): void {
    const header = headerElement.value;
    if (!header) return;

    if (headerStart.value === null) {
        const banner = document.querySelector<HTMLElement>('[data-blog-hero]');
        const bannerIsFixed = banner && window.getComputedStyle(banner).position === 'fixed';
        headerStart.value = banner
            ? (bannerIsFixed ? banner.getBoundingClientRect().height : banner.offsetHeight)
            : header.getBoundingClientRect().top + window.scrollY;
    }

    isScrolled.value = window.scrollY > 8;
    isPinned.value = window.scrollY >= headerStart.value;
}

function updateHeaderPositionAfterResize(): void {
    headerStart.value = null;
    updateScrollState();
}

function submitNewsletter(): void {
    newsletter.post('/downloads/general-download', {
        preserveScroll: true,
        onSuccess: () => {
            newsletter.reset('email');
            subscribed.value = true;
            clearTimeout(subscribedTimer);
            subscribedTimer = setTimeout(() => { subscribed.value = false; }, 3500);
        },
    });
}

function chooseCategory(category: string): void {
    isInteriorOpen.value = false;
    isMobileOpen.value = false;
    isMobileSearchOpen.value = false;
    router.get('/blog', { category, search: props.filters.search || undefined }, { preserveState: true, preserveScroll: true });
}

function submitSearch(): void {
    if (searchMode.value === 'Products') {
        openProductSearch(searchTerm.value);
        isMobileOpen.value = false;
        return;
    }
    router.get('/blog', { search: searchTerm.value || undefined }, { preserveState: true, preserveScroll: true });
    isMobileOpen.value = false;
    isMobileSearchOpen.value = false;
}

function chooseSearchMode(mode: typeof searchModes[number]): void {
    searchMode.value = mode;
    isSearchModeOpen.value = false;
}

onMounted(() => {
    window.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('resize', updateHeaderPositionAfterResize, { passive: true });
    requestAnimationFrame(updateScrollState);
});
onBeforeUnmount(() => {
    window.removeEventListener('scroll', updateScrollState);
    window.removeEventListener('resize', updateHeaderPositionAfterResize);
    clearTimeout(subscribedTimer);
});
</script>

<template>
    <div v-if="isPinned" class="h-[114px] lg:h-[124px]" aria-hidden="true" />
    <header ref="headerElement"
        class="z-50 w-full transition-shadow duration-200"
        :class="[isPinned ? 'fixed inset-x-0 top-0' : 'relative', isScrolled ? 'shadow-[0_3px_14px_rgba(0,0,0,0.12)]' : 'shadow-none']">
        <div class="flex h-[38px] items-center justify-between gap-3 bg-black px-4 text-white sm:px-8 lg:px-14">
            <form class="flex min-w-0 items-center" aria-label="Newsletter subscription"
                @submit.prevent="submitNewsletter">
                <label class="sr-only" for="blog-newsletter-email">Newsletter email</label>
                <input id="blog-newsletter-email" v-model="newsletter.email" type="email" required autocomplete="email"
                    placeholder="EMAIL"
                    class="h-[24px] w-[165px] border border-r-0 border-white/65 bg-black px-3 text-[10px] tracking-[0.16em] text-white placeholder:text-white/75 focus:border-[#d4b577] focus:outline-none sm:w-[200px]" />
                <button type="submit" :disabled="newsletter.processing"
                    class="h-[24px] whitespace-nowrap bg-[#a6a6a6] px-1 text-[8px] font-semibold uppercase tracking-[0.1em] text-black transition-colors hover:bg-[#d4b577] disabled:opacity-60 sm:px-5 sm:text-[10px] sm:tracking-[0.16em]">{{
                        subscribed ? 'THANK YOU' : newsletter.processing ? 'SENDING' : 'SUBSCRIBE' }}</button>
                <span class="sr-only" role="status">{{ subscribed ? 'Newsletter subscription received.' :
                    newsletter.errors.email || '' }}</span>
            </form>
            <div class="flex shrink-0 items-center gap-2 sm:gap-4 lg:gap-5">
                <nav aria-label="Covet House social media" class="hidden items-center gap-3.5 text-white lg:flex">
                    <a v-for="social in socialLinks" :key="social.name" :href="social.href" :aria-label="social.name"
                        target="_blank" rel="noopener noreferrer"
                        class="flex h-3.5 w-3.5 items-center justify-center text-[12px] font-bold leading-none transition-colors hover:text-[#d4b577]">
                        <img :src="`/images/icons/${social.src}`" :alt="social.name"
                            class="h-3.5 w-3.5 invert-75 hover:invert transition-all duration-300"></a>
                </nav>
                <form class="hidden items-center sm:flex" role="search" @submit.prevent="submitSearch">
                    <label class="sr-only" for="blog-header-search">Search blog posts</label>
                    <div class="relative">
                        <button type="button"
                            class="flex h-[24px] items-center border border-r-0 border-white/65 bg-black px-2 text-[8px] uppercase tracking-[0.1em] text-white transition-colors hover:text-[#d4b577]"
                            :aria-expanded="isSearchModeOpen" aria-label="Choose search type"
                            @click="isSearchModeOpen = !isSearchModeOpen">{{ searchMode }}⌄</button>
                        <div v-if="isSearchModeOpen"
                            class="absolute right-0 top-full z-50 min-w-28 border-t border-[#d4b577] bg-black py-1 shadow-lg">
                            <button v-for="mode in searchModes" :key="mode" type="button"
                                class="block w-full px-3 py-2 text-left text-[9px] uppercase tracking-wider text-white hover:bg-white/10 hover:text-[#d4b577]"
                                @click="chooseSearchMode(mode)">{{ mode === 'Posts' ? 'Blog Posts' : 'Products'
                                }}</button>
                        </div>
                    </div>
                    <input id="blog-header-search" v-model="searchTerm" type="search" placeholder="SEARCH"
                        class="h-[24px] w-[130px] border border-r-0 border-white/65 bg-black px-3 text-right text-[10px] tracking-[0.16em] text-white placeholder:text-white/80 focus:border-[#d4b577] focus:outline-none w-[130px]" />
                    <button type="submit" aria-label="Search"
                        class="flex h-[24px] w-[24px] items-center justify-center bg-[#a6a6a6] text-black transition-colors hover:bg-[#d4b577]">
                        <Search class="h-3.5 w-3.5" />
                    </button>
                </form>
                <button type="button" aria-label="Open blog search"
                    class="flex h-[24px] w-[24px] items-center justify-center bg-[#a6a6a6] text-black transition-colors hover:bg-[#d4b577] sm:hidden"
                    @click="isMobileOpen = true; isMobileSearchOpen = true">
                    <Search class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>

        <div
            class="relative flex h-[68px] items-center justify-between border-b border-neutral-200 bg-white px-4 sm:px-8 lg:px-14">
            <Link href="/blog" class="inline-flex shrink-0 items-center" aria-label="Covet House Blog home">
                <img src="/images/header/logo.webp" alt="Covet House — Curated Design" width="167" height="42"
                    class="h-auto w-[142px] object-contain brightness-0 sm:w-[167px]" />
            </Link>
            <nav aria-label="Main blog navigation"
                class="hidden items-center gap-5 text-[10px] font-semibold uppercase tracking-[0.10em] lg:flex xl:gap-4 xl:text-[11px]">
                <Link href="/blog" class="whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d]">Home
                </Link>
                <div class="relative" @mouseenter="isInteriorOpen = true" @mouseleave="isInteriorOpen = false">
                    <button type="button"
                        class="inline-flex items-center whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d] uppercase cursor-pointer"
                        :aria-expanded="isInteriorOpen" @click="isInteriorOpen = !isInteriorOpen">Interior Design
                        <ChevronDown class="ml-1 h-3 w-3" />
                    </button>
                    <div v-if="isInteriorOpen"
                        class="absolute left-0 top-full z-50 min-w-44 border-t border-[#d4b577] bg-white py-2 shadow-xl"
                        @keydown.esc="isInteriorOpen = false">
                        <button v-for="category in interiorCategories" :key="category" type="button"
                            class="block w-full px-4 py-2.5 text-left text-[10px] font-medium tracking-[0.1em] text-[#222] transition-colors hover:bg-neutral-100 hover:text-[#9e7e43] uppercase cursor-pointer"
                            @click="chooseCategory(category)">{{ category }}</button>
                    </div>
                </div>
                <button type="button"
                    class="whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d] uppercase cursor-pointer"
                    @click="chooseCategory('Architecture')">Architecture</button>
                <button type="button"
                    class="whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d] uppercase cursor-pointer"
                    @click="chooseCategory('Lifestyle')">Lifestyle</button>
                <Link href="/catalogues-and-ebooks"
                    class="whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d]">Catalogues &amp;
                    Books</Link>
                <Link href="/inspirations"
                    class="inline-flex items-center whitespace-nowrap text-[#c5ae7e] transition-colors hover:text-[#a88f5c]">
                    <Heart class="mr-1.5 h-3.5 w-3.5 fill-current" />Rooms Inspiration
                </Link>
                <Link href="/all-products"
                    class="whitespace-nowrap text-[#111111] transition-colors hover:text-[#b89f6d]">Shop</Link>
            </nav>
            <div class="flex items-center gap-2 lg:hidden">
                <button type="button" class="flex h-10 w-10 items-center justify-center text-[#111111]"
                    :aria-label="isMobileOpen ? 'Close blog menu' : 'Open blog menu'" :aria-expanded="isMobileOpen"
                    @click="isMobileOpen = !isMobileOpen">
                    <X v-if="isMobileOpen" class="h-5 w-5" />
                    <Menu v-else class="h-5 w-5" />
                </button>
            </div>
            <div v-if="isMobileOpen"
                class="absolute inset-x-0 top-full z-50 max-h-[calc(100dvh-114px)] overflow-y-auto border-b border-neutral-200 bg-white px-5 py-4 shadow-xl lg:hidden">
                <form v-if="isMobileSearchOpen" class="mb-4 flex gap-2 border-b border-neutral-200 pb-4" role="search"
                    @submit.prevent="submitSearch">
                    <select v-model="searchMode" aria-label="Search mode"
                        class="border border-neutral-300 bg-white px-2 text-[10px] uppercase tracking-wider">
                        <option>Posts</option>
                        <option>Products</option>
                    </select>
                    <input v-model="searchTerm" type="search" placeholder="SEARCH"
                        class="min-w-0 flex-1 border border-neutral-300 px-3 text-xs tracking-wider focus:outline-none" />
                    <button type="submit" aria-label="Submit search" class="bg-black px-3 text-white">
                        <Search class="h-4 w-4" />
                    </button>
                </form>
                <div class="space-y-1 text-[11px] font-semibold uppercase tracking-[0.14em]">
                    <Link href="/blog" class="block py-3 text-[#111]" @click="isMobileOpen = false">Home</Link>
                    <button type="button"
                        class="flex w-full items-center justify-between py-3 text-left text-[#111] uppercase"
                        :aria-expanded="isInteriorOpen" @click="isInteriorOpen = !isInteriorOpen">Interior Design
                        <ChevronDown class="h-3 w-3" />
                    </button>
                    <div v-if="isInteriorOpen" class="grid grid-cols-2 gap-x-4 border-l border-[#d4b577] pl-4"><button
                            v-for="category in interiorCategories" :key="category" type="button"
                            class="py-2 text-left text-[10px] font-normal text-neutral-600 uppercase"
                            @click="chooseCategory(category)">{{ category }}</button></div>
                    <button type="button" class="block w-full py-3 text-left text-[#111] uppercase"
                        @click="chooseCategory('Architecture')">Architecture</button>
                    <button type="button" class="block w-full py-3 text-left text-[#111] uppercase"
                        @click="chooseCategory('Lifestyle')">Lifestyle</button>
                    <Link href="/catalogues-and-ebooks" class="block py-3 text-[#111]" @click="isMobileOpen = false">
                        Catalogues &amp; Books</Link>
                    <Link href="/inspirations" class="block py-3 text-[#c5ae7e]" @click="isMobileOpen = false">♥ &nbsp;
                        Rooms Inspiration</Link>
                    <Link href="/all-products" class="block py-3 text-[#111]" @click="isMobileOpen = false">Shop</Link>
                    <div class="flex flex-wrap gap-x-5 border-t border-neutral-200 pt-4 sm:hidden"><a
                            v-for="social in socialLinks" :key="social.name" :href="social.href"
                            :aria-label="social.name" target="_blank" rel="noopener noreferrer"
                            class="py-2 text-sm text-[#111]"><img :src="`/images/icons/${social.src}`" :alt="social.name"
                            class="h-4 w-4 invert-1"></a></div>
                </div>
            </div>
        </div>
    </header>
</template>
