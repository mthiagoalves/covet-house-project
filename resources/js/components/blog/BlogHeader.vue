<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useSearchModal } from '@/composables/useSearchModal';

const props = defineProps<{ categories: string[]; filters: { search: string; category: string } }>();
const searchMode = ref<'Products' | 'Posts'>('Posts');
const query = ref(props.filters.search);
const { openWithQuery: openProductSearch } = useSearchModal();
const nav: Array<{ label: string; href?: string; category?: string }> = [
    { label: 'Home', href: '/' }, { label: 'Interior Design', category: 'Interior Design' },
    { label: 'Architecture', category: 'Architecture' }, { label: 'News & Events', category: 'News & Events' },
    { label: 'Lifestyle', category: 'Lifestyle' }, { label: 'Catalogues & Books', href: '/catalogues-and-ebooks' },
    { label: 'Rooms', category: 'Living Room' }, { label: 'Inspiration', href: '/inspirations' }, { label: 'Shop', href: '/all-products' },
];
const interiorSubcategories = ['Interior Designers', 'Interviews', 'Living Room', 'Dining Room', 'Bedroom', 'Bathroom', 'Home Office', 'Entryway', 'Hallway', 'Kids Bedrooms'];

function chooseCategory(category: string): void {
    router.get('/blog', { category: category || undefined, search: query.value || undefined }, { preserveState: true, preserveScroll: true, replace: true });
}

function submitSearch(): void {
    if (searchMode.value === 'Products') {
        openProductSearch(query.value);
        return;
    }
    router.get('/blog', { search: query.value || undefined, category: undefined }, { preserveState: true, preserveScroll: true, replace: true });
}
</script>

<template>
    <header class="mx-auto max-w-[1440px] px-4 pt-7 sm:px-6 lg:px-10">
        <p class="text-center font-serif text-2xl uppercase tracking-[0.22em] text-[#171614] sm:text-[32px]">Covet House Blog</p>
        <nav aria-label="Blog categories" class="mt-6 border-y border-neutral-200 py-3.5">
            <ul class="flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-[10px] font-medium uppercase tracking-[0.14em] sm:text-[11px] sm:tracking-[0.16em]">
                <li v-for="item in nav" :key="item.label" class="group relative">
                    <Link v-if="item.href" :href="item.href" class="transition-colors hover:text-[#9e7e43]">{{ item.label }}</Link>
                    <button v-else type="button" class="transition-colors hover:text-[#9e7e43]" @click="chooseCategory(item.category || '')">{{ item.label }}</button>
                    <ul v-if="item.label === 'Interior Design'" class="invisible absolute left-0 top-full z-30 min-w-48 bg-white py-2 opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <li v-for="category in interiorSubcategories" :key="category"><button class="w-full px-4 py-2 text-left tracking-wider hover:bg-neutral-100" @click="chooseCategory(category)">{{ category }}</button></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <form class="mx-auto flex max-w-xl items-center gap-2 py-5" role="search" @submit.prevent="submitSearch">
            <label class="sr-only" for="blog-search">Search the blog or products</label>
            <select v-model="searchMode" aria-label="Search mode" class="border border-neutral-300 bg-white px-2 py-2 text-[10px] uppercase tracking-wider">
                <option>Products</option><option>Posts</option>
            </select>
            <input id="blog-search" v-model="query" type="search" :placeholder="searchMode === 'Posts' ? 'SEARCH BLOG POSTS' : 'SEARCH PRODUCTS'" class="min-w-0 flex-1 border border-neutral-300 px-3 py-2 text-xs tracking-wider focus:border-neutral-700 focus:outline-none" />
            <button type="submit" class="bg-[#171614] px-4 py-2.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-white hover:bg-[#9e7e43]">Search</button>
        </form>
        <p v-if="filters.category" class="pb-2 text-center text-[10px] uppercase tracking-[0.18em] text-[#8a795b]">Showing {{ filters.category }}</p>
    </header>
</template>
