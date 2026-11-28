<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import CataloguesHero from '@/components/page-components/CataloguesHero.vue';
import CatalogueGrid from '@/components/page-components/CatalogueGrid.vue';
import CategorySlider from '@/components/page-components/CategorySlider.vue';
import BestSellersProducts from '@/components/page-components/BestSellersProducts.vue';

const props = defineProps<{
    pageTitle: string;
    featuredCatalogue: any;
    cataloguesAndEbooks: any[];
    relatedProducts: any[];
}>();
</script>

<template>

    <PageSeoHead :title="props.pageTitle" description="Browse Covet House catalogues, design books and interior inspiration." />

    <CataloguesHero title="The Ultimate Inspirations Design Book" slug="the-ultimate-inspirations-design-book" />

    <div class="relative z-10 bg-white min-h-screen w-full md:mt-[410px]">

        <div class="max-w-full mx-auto px-4 py-4">
            <h2 class="text-xl font-bold text-center mb-5 uppercase tracking-widest">
                ALL EDITORIAL CONTENT
            </h2>

            <CatalogueGrid :featured="props.featuredCatalogue" :list="props.cataloguesAndEbooks" />
        </div>
    </div>

    <CategorySlider />

    <BestSellersProducts :title='""' :products="relatedProducts" class="mt-[6px]"/>

</template>
