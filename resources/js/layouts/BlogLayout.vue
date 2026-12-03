<script setup lang="ts">
import BlogHeader from '@/components/blog/BlogHeader.vue';
import CataloguesHero from '@/components/page-components/CataloguesHero.vue';
import SearchModal from '@/components/used-components/includes/modals/SearchModal.vue';
import Footer from '@/components/used-components/Footer.vue';
import { useSearchModal } from '@/composables/useSearchModal';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const { isOpen: isSearchOpen } = useSearchModal();
const page = usePage();
const filters = computed(() => page.props.filters as { search: string; category: string } | undefined ?? { search: '', category: '' });
const categories = computed(() => page.props.categories as string[] | undefined ?? []);
</script>

<template>
    <div class="min-h-screen bg-white text-[#171614]">
        <CataloguesHero variant="blog" title="The Ultimate Inspirations Design Book" slug="the-ultimate-inspirations-design-book" />
        <div class="relative z-10 bg-white md:mt-[418px]">
            <BlogHeader :categories="categories" :filters="filters" />
            <main><slot /></main>
            <SearchModal v-if="isSearchOpen" />
            <Footer />
        </div>
    </div>
</template>
