<script setup lang="ts">
import ProductCard from '@/components/product/ProductCard.vue';
import { Link } from '@inertiajs/vue3';
import PageSeoHead from '@/components/PageSeoHead.vue';
import { computed, onMounted, ref } from 'vue';
import AnchorMenu from '@/components/page-components/AnchorMenu.vue';
import ProductFormCard from '@/components/product/ProductFormCard.vue';

interface ProductData {
    id: number;
    type: 'product';
    name: string;
    slug: string;
    brand: { name: string; slug: string; };
    is_best_seller: boolean;
    category: {
        name: string;
        slug: string;
        subcategory: { name: string; slug: string; }
    };
}

interface FormCardData {
    type: 'form';
    id: string;
    title: string;
    subtitle: string;
    slug: string;
    imgSrc: string;
}

type GridItem = ProductData | FormCardData;

const props = defineProps<{
    pageTitle: string;
    category?: { name: string, description: string, slug: string };
    productGroups?: {
        category_name: string;
        category_slug: string;
        products: ProductData[];
    }[];
}>();

const formCardToInject: FormCardData = {
    type: 'form',
    id: 'form-new-catalogue',
    title: 'NEW CATALOGUE',
    subtitle: 'COVET HOUSE',
    slug: 'new-catalogue-covet-house',
    imgSrc: '/images/homepage/category-grid/new-catalogue-covet-house.webp',
};

const staticMenuItems = [
    {
        title: 'Casegoods',
        subtitle: 'Explore our curated selection of cabinets, sideboards, and consoles.',
        imageUrl: '/images/anchor-menu/cabinets.webp',
        altText: 'Elegant casegoods collection featuring cabinets, sideboards, and consoles - discover Covet House`s finest designs.',
        anchorHref: '#casegoods'
    },
    {
        title: 'Seating',
        subtitle: 'Discover a variety of chairs, sofas, and stools for every style.',
        imageUrl: '/images/anchor-menu/armchairs.webp',
        altText: 'Luxurious seating options including chairs, sofas, and stools - find your perfect fit with Covet House.',
        anchorHref: '#seating'
    },
    {
        title: 'Tables',
        subtitle: 'Browse our range of dining, coffee, and side tables.',
        imageUrl: '/images/anchor-menu/tables.webp',
        altText: 'Stylish tables collection featuring dining tables, coffee tables, and side tables - shop Covet House`s exclusive designs.',
        anchorHref: '#tables'
    },
    {
        title: 'Lighting',
        subtitle: 'Illuminate your space with our designer lighting fixtures.',
        imageUrl: '/images/anchor-menu/lighting.webp',
        altText: 'Designer lighting fixtures to brighten your home - explore Covet House`s exquisite lighting collection.',
        anchorHref: '#lighting'
    },
    {
        title: 'Kids',
        subtitle: 'Charming furniture and decor for children’s rooms.',
        imageUrl: '/images/anchor-menu/kids.webp',
        altText: 'Charming children`s furniture and decor - create a magical space with Covet House`s kids collection.',
        anchorHref: '#kids'
    },
    {
        title: 'Bathrooms',
        subtitle: 'Elegant bathroom furniture and accessories.',
        imageUrl: '/images/anchor-menu/bathrooms.webp',
        altText: 'Elegant bathroom furniture and accessories - enhance your bathroom with Covet House`s sophisticated designs.',
        anchorHref: '#bathrooms'
    },
    {
        title: 'Rugs',
        subtitle: 'Explore rugs designed to bring texture and character to every room.',
        imageUrl: '/images/anchor-menu/rugs.webp',
        altText: 'Designer rugs from Covet House, crafted to bring texture and character to your interiors.',
        anchorHref: '#rugs'
    },
];
const categoryMenuSubcategories: Record<string, string[]> = {
    casegoods: ['sideboards', 'consoles', 'mirrors', 'cabinets', 'bookcases', 'screens'],
    seating: ['armchairs', 'sofas', 'dining-chairs', 'dining-chair'],
    tables: ['center-tables', 'dining-tables', 'side-tables', 'desks', 'nightstands', 'other-tables'],
    lighting: ['suspension-lamps', 'chandeliers', 'pendants', 'wall-lamps', 'table-lamps', 'floor-lamps'],
    kids: ['beds', 'seating', 'storage', 'play-and-learn', 'mirrors', 'rugs'],
    bathrooms: ['bathtubs', 'freestanding', 'washbasins'],
    rugs: ['all-rugs'],
};
const kidsBestSellerOrder = [
    'mr-bunny-bed',
    'bun-van-bed',
    'sky-one-plane-bed',
    'cloud-bed',
    'fantasy-air-balloon-crib-bed-sofa',
    'cloud-cradle',
    'rocky-rocket-armchair',
    'pixie-office-chair',
    'bonbon-chair',
    'tinkerbell-suspension-chair',
    'puzzled-bookcase',
    'bubble-gum-gym',
    'mogli-slide',
    'marshmallow-activity-ii-table',
    'bunny-floor-mirror',
    'cloud-lamp',
];
const kidsCatalogFormAfter = new Set(['rocky-rocket-armchair', 'bunny-floor-mirror']);
const INITIAL_COUNT = 6;
const visibleCounts = ref<Record<string, number>>({});

onMounted(() => {
    if (props.category && props.productGroups) {
        props.productGroups.forEach(group => {
            visibleCounts.value[group.category_slug] = INITIAL_COUNT;
        });
    }
});

function loadMore(groupSlug: string) {
    if (visibleCounts.value[groupSlug]) {
        visibleCounts.value[groupSlug] += INITIAL_COUNT;
    }
}

function getKidsCatalogFormData(productSlug: string): FormCardData {
    return {
        ...formCardToInject,
        id: `kids-catalogue-after-${productSlug}`,
    };
}

const bestSellers = computed(() => {
    if (!props.productGroups) return [];
    if (props.category?.slug === 'kids') {
        const products = props.productGroups.flatMap(group =>
            group.products.filter(item => item.type === 'product' && item.is_best_seller)
        );

        return Array.from(new Map(products.map(product => [product.id, product])).values())
            .sort((a, b) => kidsBestSellerOrder.indexOf(a.slug) - kidsBestSellerOrder.indexOf(b.slug));
    }
    if (props.category) return [];

    const products = props.productGroups.flatMap(group =>
        group.products.filter(item => item.type === 'product' && item.is_best_seller === true)
    ) as ProductData[];

    return Array.from(new Map(products.map(product => [product.id, product])).values());
});

const displayGroups = computed(() => {
    if (!props.productGroups || props.category?.slug === 'kids') return [];

    return props.productGroups.map(group => {

        const productsWithInjections: GridItem[] = [...group.products];

        // Injeção do Form de Seating
        if (!props.category && group.category_slug === 'seating') {
            productsWithInjections.splice(7, 0, formCardToInject);
        }

        // CÓDIGO REFATORADO: Mais limpo e fácil de dar manutenção
        const casegoodsSubcategories = ['consoles', 'cabinets', 'screens', 'bookcases'];
        if (props.category?.slug === 'casegoods' && casegoodsSubcategories.includes(group.category_slug)) {
            productsWithInjections.splice(4, 0, formCardToInject);
        }

        let finalProductList = productsWithInjections;
        if (props.category) {
            const count = visibleCounts.value[group.category_slug] || INITIAL_COUNT;
            finalProductList = productsWithInjections.slice(0, count);
        }

        return {
            ...group,
            products: finalProductList,
            totalProducts: productsWithInjections.length
        };
    });
});

const menuItems = computed(() => {
    if (props.category && props.productGroups) {
        const allowedSubcategories = categoryMenuSubcategories[props.category.slug] ?? [];

        return props.productGroups
            .filter(group => allowedSubcategories.includes(group.category_slug))
            .map(group => ({
                title: group.category_name,
                subtitle: `${group.products.length} PRODUCTS`,
                imageUrl: `/images/anchor-menu/${group.category_slug}.webp` || 'https://placehold.co/840x1060/333/fff?text=?',
                altText: group.category_name,
                anchorHref: `#${group.category_slug}`
            }));
    }
    return staticMenuItems;
});
</script>

<template>

    <PageSeoHead
        :title="pageTitle"
        :description="category?.description || 'Browse Covet House furniture, lighting and accessories across our curated product collections.'"
    />

    <div class="bg-[#eeeeee] text-white min-h-screen">
        <AnchorMenu :items="menuItems" />
        <div class="max-w-full mx-auto p-1 text-center">
            <h1 class="sr-only">{{ pageTitle }}</h1>
            <section v-if="(!category || category.slug === 'kids') && bestSellers.length" id="best-sellers"
                class="scroll-mt-[72px] md:scroll-mt-[108px] mb-4">
                <h2 class="text-xl uppercase font-light text-black my-4 tracking-widest">
                    BEST SELLERS
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-1">
                    <template v-for="item in bestSellers" :key="'bs-' + item.id">
                        <ProductCard :product="item" :enable-hover-image="category?.slug === 'kids'" />
                        <ProductFormCard
                            v-if="category?.slug === 'kids' && kidsCatalogFormAfter.has(item.slug)"
                            :form-data="getKidsCatalogFormData(item.slug)"
                        />
                    </template>
                </div>
            </section>
            <div v-if="displayGroups.length > 0">
                <section v-for="group in displayGroups" :key="group.category_slug" :id="group.category_slug"
                    class="scroll-mt-[72px] md:scroll-mt-[108px]">

                    <h2 class="text-xl uppercase font-light text-black my-4 tracking-widest">
                        {{ group.category_name }}
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-1">

                        <template v-for="item in group.products" :key="item.id">

                            <ProductCard v-if="item.type === 'product'" :product="item" :enable-hover-image="category?.slug === 'kids'" />

                            <ProductFormCard v-else-if="item.type === 'form'" :form-data="item" />
                        </template>
                    </div>

                    <div v-if="props.category && group.products.length < group.totalProducts"
                        class="text-center mt-4 mb-4">
                        <button @click="loadMore(group.category_slug)"
                            class="text-[#777777] text-xs p-1 cursor-pointer font-semibold tracking-wider border-b border-[#777777]">
                            LOAD MORE >
                        </button>
                    </div>
                    <Link :href="`/category/${group.category_slug}`" v-else-if="!props.category"
                        class="text-black text-[11px] cursor-pointer font-normal tracking-widest border-b border-[#777777] uppercase">
                        SEE ALL {{ group.category_name }} >
                    </Link>
                </section>
            </div>

            <div v-else-if="!bestSellers.length">
                <p class="text-gray-500">No products found.</p>
            </div>

        </div>
    </div>
</template>
