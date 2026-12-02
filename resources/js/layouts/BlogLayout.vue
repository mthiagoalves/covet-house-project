<script setup lang="ts">
import BlogHeader from '@/components/blog/BlogHeader.vue';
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
        <BlogHeader :categories="categories" :filters="filters" />
        <main><slot /></main>
        <SearchModal v-if="isSearchOpen" />
        <Footer />
    </div>
</template>
