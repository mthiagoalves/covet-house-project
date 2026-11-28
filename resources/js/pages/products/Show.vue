<script setup lang="ts">
import { useGeneralModal } from '@/composables/useGeneralModal';
import { Link } from '@inertiajs/vue3';
import {
    Box,
    Clock,
    Facebook,
    FileText,
    Hammer,
    Layers,
    Mail,
    Maximize,
    Share2
} from 'lucide-vue-next';
import { Controller, Navigation, Thumbs } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, onUnmounted, ref, watch } from 'vue';
import { vLazyImage } from '@/composables/useLazyImage';
import PageSeoHead from '@/components/PageSeoHead.vue';

import BestSellersProducts from '@/components/page-components/BestSellersProducts.vue';
import CategorySlider from '@/components/page-components/CategorySlider.vue';
import ProductAmbienceSlider from '@/components/page-components/ProductAmbienceSlider.vue';
import ProductDetailsBlock from '@/components/page-components/ProductDetailsBlock.vue';
import ServiceRoomGrid from '@/components/page-components/ServiceRoomGrid.vue';
import FormHomepage from '@/components/used-components/includes/FormHomepage.vue';
import VueEasyLightbox from 'vue-easy-lightbox';
import 'vue-easy-lightbox/external-css/vue-easy-lightbox.css';

const props = defineProps<{
    product: {
        id: number;
        name: string;
        slug: string;
        description: string;
        has_stock: boolean;
        brand: { name: string; slug: string };
        category: { name: string; slug: string; subcategory: { name: string } };
        dimensions_cm: { width: string; depth: string; height: string };
        dimensions_in: { width: string; depth: string; height: string };
        materials_and_finishes: string;
        ambiances?: Array<{
            name: string;
            slug: string;
            hotspots?: Array<{ product_name: string; product_slug: string; top: string; left: string }>
        }>;
        // CORRIGIDO: Agora é um Objeto igual ao backend
        finishes: {
            image_count: number;
            gallery_urls: string[];
            finishes: Array<{
                name: string;
                slug: string;
                slide_index: number;
                image_count: number;
                is_standard: boolean;
            }> | null;
        };
    };
    bestSellersProducts: any[];
}>();

const plainDescription = computed(() => props.product.description
    .replace(/<[^>]*>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()
    .slice(0, 160));
const productSchema = computed(() => [
    {
        '@context': 'https://schema.org',
        '@type': 'Product',
        name: props.product.name,
        description: plainDescription.value,
        image: props.product.finishes.gallery_urls,
        brand: { '@type': 'Brand', name: props.product.brand.name },
        offers: {
            '@type': 'Offer',
            url: `https://www.covethouse.eu/products/${props.product.slug}`,
            availability: props.product.has_stock
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
        },
    },
    {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Home', item: 'https://www.covethouse.eu/' },
            { '@type': 'ListItem', position: 2, name: props.product.category.name, item: `https://www.covethouse.eu/category/${props.product.category.slug}` },
            { '@type': 'ListItem', position: 3, name: props.product.name, item: `https://www.covethouse.eu/products/${props.product.slug}` },
        ],
    },
]);

// --- LÓGICA DE IMAGENS DINÂMICAS ---

// 1. Caminho da PASTA (sem o nome do arquivo)
const imageFolder = computed(() =>
    `/images/products/${props.product.category.slug}/${props.product.slug}`
);

const finishesData = props.product.finishes;

const getFinishImage = (finishSlug: string) => {
    return `${imageFolder.value}/finishes/${finishSlug}.webp`;
};

// --- SWIPER LOGIC ---
const thumbsSwiper = ref(null);
const mainSwiperInstance = ref(null);
const quantity = ref(1);
const modules = [Navigation, Thumbs, Controller];
const currentMainSlideIndex = ref(0);

const setThumbsSwiper = (swiper: any) => {
    thumbsSwiper.value = swiper;
};

const onMainSwiperInit = (swiper: any) => {
    mainSwiperInstance.value = swiper;
    swiper.on('slideChange', () => {
        currentMainSlideIndex.value = swiper.activeIndex;
    });
};

// Ao clicar na cor, muda o slide principal
const goToSlide = (index: number) => {
    if (mainSwiperInstance.value) {
        // @ts-expect-error: incompatible type unknow
        mainSwiperInstance.value.slideTo(index);
    }
};

// --- MODAIS ---
const { open: openGeneral } = useGeneralModal();

const openGetPrice = () => {
    openGeneral({
        title: props.product.name,
        slug: props.product.slug,
        imgSrc: props.product.finishes.gallery_urls[0],
        btnName: 'GET PRICE'
    });
};

const openRequest = (type: string, title: string) => {
    openGeneral({
        title: title,
        slug: `${props.product.slug}-${type}`,
        btnName: 'REQUEST NOW',
        formType: type
    });
};

const selectedFinishName = ref(
    finishesData.finishes && finishesData.finishes.length > 0
        ? finishesData.finishes[0].name
        : 'STANDARD'
);

// 2. Função composta: Muda o slide E atualiza o nome
const selectFinish = (finish: any) => {
    // Atualiza o nome
    selectedFinishName.value = finish.name;

    // Muda o slide (lógica que já existia)
    goToSlide(finish.slide_index);
};

const lightboxVisible = ref(false);
const lightboxIndex = ref(0);


const showLightbox = (index: number) => {
    lightboxIndex.value = index;
    lightboxVisible.value = true;
};

watch(lightboxVisible, (isOpen) => {
    if (isOpen) {
        // Trava o scroll
        document.body.style.overflow = 'hidden';
    } else {
        // Destrava o scroll
        document.body.style.overflow = '';
    }
});

// Segurança: Garante que o scroll é liberado se o utilizador sair da página
onUnmounted(() => {
    document.body.style.overflow = '';
});

const hideLightbox = () => {
    lightboxVisible.value = false;
};
</script>

<template>

    <PageSeoHead
        :title="product.name"
        :description="plainDescription"
        :image="product.finishes.gallery_urls[0]"
        :schema="productSchema"
    />

    <div class="bg-white">

        <div class="mx-auto p-1 md:px-8 md:py-2">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

                <div class="lg:col-span-8 flex flex-col-reverse lg:flex-row gap-4 first-section">

                    <div class="w-full lg:w-40 h-24 lg:h-full flex-shrink-0">
                        <Swiper @swiper="setThumbsSwiper" :direction="'horizontal'" :space-between="10"
                            :slides-per-view="4" :breakpoints="{
                                1024: {
                                    direction: 'vertical',
                                    slidesPerView: 5,
                                    spaceBetween: 10
                                }
                            }" :modules="modules" class="h-full w-full thumb-swiper">

                            <SwiperSlide v-for="(img, idx) in product.finishes.gallery_urls" :key="idx"
                                class="cursor-pointer border border-transparent hover:border-gray-400 transition-colors">
                                <img v-lazy-image :src="idx === 0 ? img : undefined" :data-src="idx === 0 ? undefined : img" :alt="`${product.name} view ${idx + 1}`"
                                    class="w-full h-full object-cover" />
                            </SwiperSlide>

                        </Swiper>
                    </div>

                    <div class="flex-grow h-full bg-[#f4f4f4] relative min-w-0">
                        <Swiper :modules="modules" :thumbs="{ swiper: thumbsSwiper }" :navigation="true"
                            class="h-full w-full main-product-swiper" @swiper="onMainSwiperInit">

                            <SwiperSlide v-for="(img, idx) in product.finishes.gallery_urls" :key="idx"
                                class="cursor-pointer">
                                <img v-lazy-image :src="idx === 0 ? img : undefined" :data-src="idx === 0 ? undefined : img" :alt="product.name" class="w-full h-full object-cover"
                                    @click="showLightbox(idx)" />
                            </SwiperSlide>

                        </Swiper>

                        <button class="absolute bottom-4 right-4 z-10 text-gray-400 hover:text-black transition-colors"
                            @click="showLightbox(currentMainSlideIndex)">
                            <Maximize class="w-6 h-6" stroke-width="1.5" />
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-4 text-black flex flex-col px-3 md:px-0">

                    <nav
                        class="text-xs uppercase text-gray-400 font-light tracking-wider py-2 border-b border-gray-200">
                        <Link href="/" class="hover:text-black">HOME</Link> /
                        <Link :href="`/category/${product.category.slug}`" class="hover:text-black cursor-pointer">{{
                            product.category.name }}</Link> /
                        <span class="text-black font-medium">{{ product.category.subcategory.name }}</span>
                    </nav>

                    <h1 class="text-base md:text-lg font-bold tracking-widest uppercase mb-1 pt-2">
                        {{ product.name }}
                    </h1>
                    <Link :href="`/brands/${product.brand.slug}`">
                        <h2 class="text-sm md:text-base text-[#c6a479] tracking-widest uppercase pb-2">
                            {{ product.brand.name }}
                        </h2>
                    </Link>

                    <div v-if="product.has_stock"
                        class="flex items-center gap-2 text-[#4a7c59] text-xs font-bold tracking-wider uppercase mb-2 pt-2 border-t border-gray-200">
                        <Clock class="w-4 h-4" />
                        <span>IN STOCK</span>
                    </div>

                    <div class="flex items-stretch gap-4 mb-4">
                        <div class="border border-gray-300 flex items-center px-3 w-20 justify-between">
                            <button @click="quantity > 1 ? quantity-- : null"
                                class="text-gray-500 hover:text-black cursor-pointer">-</button>
                            <span class="text-sm font-medium">{{ quantity }}</span>
                            <button @click="quantity++" class="text-gray-500 hover:text-black cursor-pointer">+</button>
                        </div>

                        <button @click="openGetPrice"
                            class="bg-[#c6a479] text-black flex-grow py-2 px-6 text-xs font-bold tracking-[0.2em] hover:bg-[#a38d65] transition-colors uppercase cursor-pointer">
                            GET PRICE
                        </button>
                    </div>

                    <div class="space-y-3 mb-4 border-b border-gray-200 pb-4">
                        <button @click="openRequest('Product Sheet', 'PRODUCT SHEET PDF')"
                            class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider hover:text-[#c6a479] transition-colors cursor-pointer border-b-[1px] pb-1.5">
                            <FileText class="w-4 h-4" /> PRODUCT SHEET PDF >
                        </button>
                        <button @click="openRequest('3D Files', 'DOWNLOAD 3D FILES')"
                            class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider hover:text-[#c6a479] transition-colors cursor-pointer border-b-[1px] pb-1.5">
                            <Box class="w-4 h-4" /> DOWNLOAD 3D / DWG FILES >
                        </button>
                        <button @click="openRequest('Samples', 'REQUEST SAMPLES')"
                            class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider hover:text-[#c6a479] transition-colors cursor-pointer border-b-[1px] pb-1.5">
                            <Layers class="w-4 h-4" /> REQUEST SAMPLES >
                        </button>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <Maximize class="w-4 h-4 text-gray-400 rotate-45" />
                            <span class="text-xs font-bold uppercase tracking-widest">DIMENSIONS:</span>
                        </div>
                        <div v-if="product.dimensions_cm"
                            class="text-[10px] text-gray-500 tracking-wide pl-6 uppercase flex flex-wrap">
                            <template v-for="(value, key, index) in product.dimensions_cm" :key="'cm-' + key">
                                <span v-if="index > 0" class="mx-2">|</span>
                                <span>{{ key }}: {{ value }}</span>
                            </template>
                        </div>

                        <div v-if="product.dimensions_in"
                            class="text-[10px] text-gray-500 tracking-wide pl-6 uppercase flex flex-wrap mt-1">
                            <template v-for="(value, key, index) in product.dimensions_in" :key="'in-' + key">
                                <span v-if="index > 0" class="mx-2">|</span>
                                <span>{{ key }}: {{ value }}</span>
                            </template>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <Hammer class="w-4 h-4 text-gray-400" />
                            <span class="text-xs font-bold uppercase tracking-widest">MATERIALS AND FINISHES:</span>
                        </div>
                        <p class="text-[10px] text-gray-500 tracking-wide pl-6 uppercase leading-relaxed">
                            {{ product.materials_and_finishes }}
                        </p>
                    </div>

                    <div v-if="finishesData && finishesData.finishes && finishesData.finishes.length > 0" class="mb-8">
                        <span
                            class="text-xs font-bold uppercase tracking-widest border-b border-black pb-1 inline-block mb-4">
                            COLOR OPTIONS <span class="text-gray-400 text-[10px] font-normal">- {{ selectedFinishName
                            }}</span>
                        </span>

                        <div v-if="product.finishes.finishes" class="flex gap-4">
                            <div v-for="finish in product.finishes.finishes" :key="finish.slug"
                                @click="selectFinish(finish)" class="cursor-pointer group relative">
                                <img :src="getFinishImage(finish.slug)" :alt="finish.name"
                                    class="w-12 h-12 rounded-sm transition-all duration-200" :class="[
                                        selectedFinishName === finish.name
                                            ? 'border-2 border-black shadow-sm'  // Estilo SELECIONADO
                                            : 'border border-gray-200 group-hover:border-black opacity-80 group-hover:opacity-100' // Estilo NÃO SELECIONADO
                                    ]" />

                                <span
                                    class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[9px] uppercase whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity bg-white px-1 shadow-sm z-10">
                                    {{ finish.name }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 mb-2">
                        <button @click="openRequest('Expert', 'TALK WITH A SPECIALIST')"
                            class="w-full bg-[#cccccc] text-black text-xs font-bold py-2 uppercase tracking-widest hover:bg-[#cccccccd] transition-colors cursor-pointer">
                            TALK WITH A PRODUCT SPECIALIST
                        </button>
                        <button @click="openRequest('Customization', 'REQUEST CUSTOMIZATION')"
                            class="w-full bg-[#cccccc] text-black text-xs font-bold py-2 uppercase tracking-widest hover:bg-[#cccccccd] transition-colors cursor-pointer">
                            REQUEST CUSTOMIZATION
                        </button>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                        <span class="text-xs font-bold uppercase tracking-widest">SHARE:</span>
                        <div class="flex gap-4 text-gray-500">
                            <Share2 class="w-4 h-4 hover:text-black" />
                            <a :href="`https://www.facebook.com/sharer/sharer.php?u=https://www.covethouse.eu/products/${product.slug}`"
                                target="_blank" class="hover:text-black">
                                <Facebook class="w-4 h-4" />
                            </a>
                            <a :href="`mailto:?subject=Check out this product&amp;body=I found a great product on Covet House: https://www.covethouse.eu/products/${product.slug}`"
                                class="hover:text-black">
                                <Mail class="w-4 h-4" />
                            </a>
                        </div>
                    </div>

                    <p class="text-[10px] text-gray-400 text-center mt-4 uppercase tracking-widest">
                        HANDCRAFTED AND MADE <b>IN PORTUGAL</b>
                    </p>

                </div>
            </div>
        </div>

        <ProductAmbienceSlider v-if="product.ambiances && product.ambiances.length > 0"
            :ambiences="product.ambiances" />

        <ProductDetailsBlock :product="product" />

        <FormHomepage />

        <ServiceRoomGrid class="pt-[6px] bg-black" />

        <CategorySlider class="pt-[6px] bg-black" />

        <BestSellersProducts :products="bestSellersProducts" class="pt-[6px]" />

        <VueEasyLightbox :visible="lightboxVisible" :imgs="product.finishes.gallery_urls" :index="lightboxIndex"
            @hide="hideLightbox" :moveDisabled="false" />
    </div>
</template>

<style scoped>
:deep(.vel-modal) {
    background: #000000fc;
    /* Fundo branco translúcido */
}

:deep(.vel-btns-wrapper .btn__close),
:deep(.vel-btns-wrapper .btn__next),
:deep(.vel-btns-wrapper .btn__prev) {
    color: #fff;
    /* Ícones pretos */
}


/* Destaque na thumbnail ativa */
.thumb-swiper .swiper-slide-thumb-active img {
    border: 1px solid #000;
}

/* Customização das setas do slide principal */
:deep(.main-product-swiper .swiper-button-next),
:deep(.main-product-swiper .swiper-button-prev) {
    color: #000;
    transform: scale(0.7);
}

.first-section {
    height: calc(100svh - 72px);

}

@media (min-width: 768px) {
    .first-section {
        height: calc(100svh - 150px);
    }
}
</style>
