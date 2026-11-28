<script setup lang="ts">
import VideoHeroBrands from '@/components/page-components/VideoHeroBrands.vue';
import { computed } from 'vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, EffectFade, Navigation, Pagination } from 'swiper/modules';
import { Instagram, Facebook, Linkedin } from 'lucide-vue-next';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/pagination';
import BestSellersProducts from '@/components/page-components/BestSellersProducts.vue';
import { useGeneralModal } from '@/composables/useGeneralModal';
import PageSeoHead from '@/components/PageSeoHead.vue';

const modules = [Autoplay, EffectFade, Pagination, Navigation];

const { open: openModal } = useGeneralModal();

const props = defineProps<{
    brand: {
        name: string;
        slug: string;
        website: string;
        has_video: boolean;
        website_text: string;
        subtitle: string;
        description: string;
        socials: { instagram?: string; facebook?: string; linkedin?: string; };
    };
    hero: {
        videoUrlBase: string;
        title: string;
        subtitle: string;
        link: string;
    };
    count_images: number;
    relatedProducts: any[];
}>();

const brandDescription = computed(() => props.brand.description
    .replace(/<[^>]*>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()
    .slice(0, 160));
const brandSchema = computed(() => [
    {
        '@context': 'https://schema.org',
        '@type': 'Brand',
        name: props.brand.name,
        url: props.brand.website || `https://www.covethouse.eu/brands/${props.brand.slug}`,
        description: brandDescription.value,
    },
    {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Home', item: 'https://www.covethouse.eu/' },
            { '@type': 'ListItem', position: 2, name: 'Brands', item: 'https://www.covethouse.eu/brands' },
            { '@type': 'ListItem', position: 3, name: props.brand.name, item: `https://www.covethouse.eu/brands/${props.brand.slug}` },
        ],
    },
]);

const galleryImages = computed(() => {
    const images = [];
    const count = props.count_images;

    if (count === 0) {
        return [`https://placehold.co/900x1200/222/fff?text=${props.brand.name}+Ambience`];
    }

    for (let i = 1; i <= count; i++) {
        images.push(`/images/brands/slider-ambiences/${props.brand.slug}/ambience-${i}.webp`);
    }

    return images;
});

const openDownloadModal = () => {
    openModal({
        title: props.brand.name + ' CATALOGUE ',
        slug: props.brand.slug + 'catalogue',
        btnName: 'DOWNLOAD NOW',
        formType: 'Catalogue'
    });
};
</script>

<template>

    <PageSeoHead :title="brand.name" :description="brandDescription" :schema="brandSchema" />

    <div v-if="brand.has_video == true">
        <VideoHeroBrands :video-url-base="hero.videoUrlBase" :poster-url="`/images/brands/slider-ambiences/${brand.slug}/ambience-1.webp`" :title="hero.title" :subtitle="hero.subtitle" />
    </div>

    <section
        class="w-full flex flex-col md:flex-row snap-start bg-white relative overflow-hidden md:h-[calc(100svh-108px)]">

        <div
            class="w-full md:w-1/2 h-full flex flex-col justify-center items-start text-start p-8 md:p-16 bg-white z-10 relative">

            <div class="mb-1 h-16 flex items-center justify-center">
                <h2 class="text-3xl font-bold tracking-widest">{{ brand.name }}</h2>
            </div>

            <div class="w-2/4 h-px bg-[#bca479] mb-6"></div>

            <h4 class="text-md font-bold tracking-widest uppercase text-gray-400 mb-8">
                {{ brand.subtitle }}
            </h4>

            <p class="text-xs md:text-sm text-gray-600 leading-relaxed mb-10" v-html="brand.description">

            </p>

            <div class="flex gap-4 mb-12">
                <button @click="openDownloadModal()"
                    class="bg-black text-white text-[10px] font-bold py-2 px-8 tracking-widest hover:bg-[#bca479] transition-colors uppercase cursor-pointer">
                    DOWNLOAD CATALOGUE
                </button>
                <a :href="`${brand.website}`" target="_blank"
                    class="border border-black text-black text-[10px] font-bold py-2 px-8 tracking-widest hover:bg-black hover:text-white transition-colors uppercase">
                    {{ brand.website_text }}
                </a>
            </div>

            <div class="flex gap-6 text-gray-400">
                <a v-if="brand.socials.instagram" :href="brand.socials.instagram"
                    class="hover:text-black transition-colors">
                    <Instagram :size="18" />
                </a>
                <a v-if="brand.socials.facebook" :href="brand.socials.facebook"
                    class="hover:text-black transition-colors">
                    <Facebook :size="18" />
                </a>
                <a v-if="brand.socials.linkedin" :href="brand.socials.linkedin"
                    class="hover:text-black transition-colors">
                    <Linkedin :size="18" />
                </a>
            </div>
        </div>

        <div class="w-full md:w-1/2 h-full bg-gray-100">
            <Swiper :modules="modules" :slides-per-view="1" :loop="galleryImages.length > 1" :navigation="true"
                :effect="'fade'" :speed="1500" :autoplay="{ delay: 2500, disableOnInteraction: false }"
                :pagination="{ clickable: true }" class="h-[500px] md:h-full w-full brand-swiper">
                <SwiperSlide v-for="(img, idx) in galleryImages" :key="idx">
                    <img :src="img" :alt="brand.name"
                        class="absolute h-[500px] md:h-full inset-0 md:relative w-full object-cover object-bottom" />
                    <div class="absolute inset-0 bg-black/10"></div>
                </SwiperSlide>
            </Swiper>
        </div>
    </section>

    <BestSellersProducts :title='"new best sellers"' :products="relatedProducts" />

</template>

<style>
.brand-swiper .swiper-pagination-bullet {
    background: white;
    opacity: 0.5;
    width: 10px;
    height: 10px;
}

.brand-swiper .swiper-pagination-bullet-active {
    opacity: 1;
    background: #bca479;
}
</style>
