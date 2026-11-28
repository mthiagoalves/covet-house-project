<script setup lang="ts">
import PageSeoHead from '@/components/PageSeoHead.vue';
import HeroBanner from '@/components/page-components/HeroBanner.vue';
import CategoryGrid from '@/components/page-components/CategoryGrid.vue';


const heroData = {
    imageUrl: '/images/homepage/luxury-living-room-with-gold-chandelier-and-curvy-sofas',
    altText: 'Luxury living room featuring a statement gold chandelier, curved designer sofas, and ornate wall paneling - part of Covet House`s curated design collection.',
    title: `DESIGNED TO FUEL AND INSPIRE YOUR <span class="font-semibold">CREATIVE JOURNEY.</span> A BROAD RANGE OF PRODUCTS <br class="hidden md:block" /> ACROSS MULTIPLE STYLES AND CATEGORIES.`,
    buttonText: 'VIEW MORE',
    buttonHref: '/projects-houses'
};

const categoryGridData = [
    {
        row1: [
            { type: 'link', title: 'CABINETS', imgSrc: '/images/homepage/category-grid/pixel-cabinet-with-colorful-mosaic-shade-and-gold-base.webp', altText: 'Pixel Cabinet with colorful geometric mosaic panels and a gold base from the Covet House casegoods collection.', href: '/category/casegoods' },
            { type: 'link', title: 'ENTRYWAYS', imgSrc: '/images/homepage/category-grid/luxury-entryway-with-gold-robin-mirror-blue-patterned-heritage-console-and-coltrane-suspension-lamp.webp', altText: 'Luxury entryway styled with a textured gold mirror, blue heritage console and Coltrane suspension lamp.', href: '/projects-houses' },
            { type: 'link', title: 'SIDEBOARDS', imgSrc: '/images/homepage/category-grid/white-lapiaz-sideboard-gold-resin-inlay.webp', altText: 'White Lapiaz sideboard with a dramatic gold resin inlay from the Covet House casegoods collection.', href: '/category/casegoods' },
        ],
        row2: [
            { type: 'link', title: 'ENTRYWAYS', imgSrc: '/images/homepage/category-grid/luxury-entryway-cay-mirror-ardara-console.webp', altText: 'Luxury entryway with a Cay gold-framed mirror and Ardara console table.', href: '/projects-houses' },
            { type: 'link', title: 'CONSOLES', imgSrc: '/images/homepage/category-grid/black-geometric-suspicion-console-table-with-gold-veining.webp', altText: 'Black Suspicion console table with gold veining and angular geometric legs.', href: '/category/casegoods' },
            { type: 'link', title: 'ENTRYWAYS', imgSrc: '/images/homepage/category-grid/cream-edith-sideboard-with-brass-legs-gold-diamond-mirror.webp', altText: 'Cream Edith sideboard with polished brass legs beside a Diamond mirror in an elegant entryway.', href: '/projects-houses' },
        ],
        banner: {
            type: 'link', title: `<span class="font-bold">THE MOST POWERFUL TOOL</span> TO <span class="font-bold">INSPIRE</span> <br class="block md:hidden"> &amp; <span class="font-bold">BOOST CREATIVITY</span>`, imgSrc: '/images/homepage/category-grid/luxury-living-room-black-marble-fireplace-crackle-mirror-and-gold-accent-furniture.webp', altText: 'Luxury living room with a black marble fireplace, crackle mirror and gold-accented furniture.', href: '/all-products', imgSrcMobile: '/images/homepage/category-grid/luxury-living-room-black-marble-fireplace-crackle-mirror-and-gold-accent-furniture-mobile.webp'
        }
    },
    {
        row1: [
            { type: 'link', title: 'DINING ROOMS', imgSrc: '/images/homepage/category-grid/modern-luxury-dining-room-with-arched-entry-crystal-chandelier-and-velvet-chairs-covet-house.webp', altText: 'Luxury dining room with an arched entry, crystal chandelier, velvet chairs and a Breve II dining table.', href: '/projects-houses' },
            { type: 'link', title: 'DINING TABLES', imgSrc: '/images/homepage/category-grid/sculptural-gold-fortuna-dining-table-with-organic-petal-top.webp', altText: 'Sculptural gold Fortuna dining table with an organic petal-shaped top and fluted legs.', href: '/category/tables' },
            { type: 'link', title: 'DINING ROOMS', imgSrc: '/images/homepage/category-grid/classic-pietra-dining-room-with-marble-table-emerald-soleil-velvet-chairs.webp', altText: 'Classic dining room with a white marble Pietra table and emerald Soleil velvet chairs.', href: '/projects-houses' },
        ],
        row2: [
            { type: 'link', title: 'MIRRORS', imgSrc: '/images/homepage/category-grid/center-tables.webp', altText: 'Contemporary center tables and decorative mirrors in a curated luxury interior.', href: '/category/hardware' },
            { type: 'link', title: 'HARDWARE', imgSrc: '/images/homepage/category-grid/living-rooms.webp', altText: 'Luxury living room featuring Covet House furniture and decorative hardware details.', href: '/category/hardware' },
            { type: 'link', title: 'ACCESSORIES', imgSrc: '/images/homepage/category-grid/consoles.webp', altText: 'Decorative accessories styled on a sculptural console in a luxury interior.', href: '/all-products' },
        ],
        banner: {
            type: 'link', title: 'wide range of <span class="font-extrabold">products</span> from different <span class="font-extrabold">categories, styles and colors</span>', imgSrc: '/images/homepage/category-grid/banner-big-2.webp', altText: 'Explore a wide range of Covet House products across categories, styles and colors.', href: '/all-products', imgSrcMobile: '/images/homepage/category-grid/banner-big-2-m.webp'
        }
    },
    {
        row1: [
            { type: 'link', title: 'DINING TABLES', imgSrc: '/images/homepage/category-grid/dining-tables-2.webp', altText: 'Luxury dining tables styled in a Covet House interior.', href: '/category/tables' },
            { type: 'form', title: 'THE ULTIMATE INSPIRATIONS <br class="hidden md:block"> DESIGN BOOK', slug: 'the-ultimate-inspirations-design-book', imgSrc: '/images/homepage/category-grid/the-ultimate-inspirations-design-book.webp', altText: 'The Ultimate Inspirations Design Book by Covet House.' },
            { type: 'link', title: 'DINING CHAIRS', imgSrc: '/images/homepage/category-grid/dining-chairs.webp', altText: 'Luxury dining chairs arranged around a designer dining table.', href: '/category/seating' },
        ],
        row2: [
            { type: 'link', title: 'OFFICES', imgSrc: '/images/homepage/category-grid/offices.webp', altText: 'Luxury office furniture and a refined contemporary workspace.', href: '/all-products' },
            { type: 'link', title: 'FREESTANDING', imgSrc: '/images/homepage/category-grid/freestanding.webp', altText: 'Freestanding luxury furniture pieces for elegant interiors.', href: '/category/casegoods' },
            { type: 'link', title: 'BATHROOMS', imgSrc: '/images/homepage/category-grid/bathrooms.webp', altText: 'Luxury bathroom furniture and accessories in a refined interior.', href: '/category/bathrooms' },
        ],
        banner: {
            type: 'link', title: 'UNLOCK THE MAGIC OF <span class="font-extrabold">SPECIAL PRICES</span> DIVE INTO <span class="font-extrabold">EXCLUSIVE DEALS TODAY!</span>', imgSrc: '/images/homepage/category-grid/banner-big-3.webp', altText: 'Discover Covet House products currently available in stock.', href: '/all-products?in_stock=1', imgSrcMobile: '/images/homepage/category-grid/banner-big-3-m.webp'
        }
    },
    {
        row1: [
            { type: 'link', title: 'AMRCHAIRS', imgSrc: '/images/homepage/category-grid/armchairs.webp', altText: 'Designer armchairs in a contemporary luxury living room.', href: '/category/seating' },
            { type: 'link', title: 'ENTRYWAYS', imgSrc: '/images/homepage/category-grid/entryways.webp', altText: 'Elegant entryway furniture and decor curated by Covet House.', href: '/projects-houses' },
            { type: 'link', title: 'MIRRORS', imgSrc: '/images/homepage/category-grid/mirrors.webp', altText: 'Decorative mirrors featured in a refined luxury interior.', href: '/category/hardware' },
        ],
        row2: [
            { type: 'link', title: 'NEW PROJECT: A SAINT PETERSBURG VILLA STORY', imgSrc: '/images/homepage/category-grid/a-saint-petersburg-villa-story.webp', altText: 'A Saint Petersburg villa project featuring layered luxury furniture and interior details.', href: '/projects-houses' },
            { type: 'link', title: 'SIDEBOARDS', imgSrc: '/images/homepage/category-grid/sideboard.webp', altText: 'Designer sideboard styled in a luxury interior.', href: '/category/casegoods' },
            { type: 'link', title: 'NEW PROJECT: A MODERN HAVEN BY THE LAKE', imgSrc: '/images/homepage/category-grid/a-modern-haven-by-the-lake.webp', altText: 'A modern lakeside villa project by Covet House.', href: '/projects-houses' },
        ],
        banner: {
            type: 'link', title: 'FROM CONCEPT TO COMPLETION: <span class="font-extrabold">INTERIOR DESIGN</span> SOLUTIONS THAT <span class="font-extrabold">INSPIRE</span>', imgSrc: '/images/homepage/category-grid/banner-big-4.webp', altText: 'Covet House interior design service from concept through project completion.', href: '/interior-design-service', imgSrcMobile: '/images/homepage/category-grid/banner-big-4-m.webp'
        }
    },
    {
        row1: [
            { type: 'link', title: 'WALL LAMPS', imgSrc: '/images/homepage/category-grid/wall-lamps.webp', altText: 'Designer wall lamps for a warm and elegant interior.', href: '/category/lighting' },
            { type: 'link', title: 'HOSPITALITY', imgSrc: '/images/homepage/category-grid/hospitality.webp', altText: 'Luxury hospitality interior designed with Covet House furniture.', href: '/projects-houses' },
            { type: 'link', title: 'SUSPENSION LAMPS', imgSrc: '/images/homepage/category-grid/suspension-lamps.webp', altText: 'Decorative suspension lamps featured in a luxury interior.', href: '/category/lighting' },
        ],
        row2: [
            { type: 'link', title: 'PLAYROOMS', imgSrc: '/images/homepage/category-grid/play-rooms.webp', altText: 'Playroom with colorful furniture and playful luxury design details.', href: '/category/kids' },
            { type: 'link', title: 'KIDS', imgSrc: '/images/homepage/category-grid/kids.webp', altText: 'Luxury children’s furniture and playful kids room decor.', href: '/category/kids' },
            { type: 'link', title: 'GAME ROOMS', imgSrc: '/images/homepage/category-grid/game-rooms.webp', altText: 'Designer game room with playful furniture and a welcoming lounge area.', href: '/category/kids' },
        ],
    },
] as const;

const homepageSchema = [
    {
        '@context': 'https://schema.org',
        '@type': 'Organization',
        name: 'Covet House',
        url: 'https://www.covethouse.eu/',
        logo: 'https://www.covethouse.eu/images/header/logo.webp',
        sameAs: [
            'https://www.instagram.com/covethouse_/',
            'https://www.tiktok.com/@covethouse_',
            'https://www.pinterest.com/covet__house/',
            'https://www.linkedin.com/company/covethousedesign',
        ],
    },
    {
        '@context': 'https://schema.org',
        '@type': 'WebSite',
        name: 'Covet House',
        url: 'https://www.covethouse.eu/',
        inLanguage: 'en',
        publisher: { '@type': 'Organization', name: 'Covet House' },
    },
];
</script>

<template>

    <PageSeoHead
        title="Luxury Furniture and Interior Design"
        description="Discover luxury furniture, lighting, interior design projects and inspiration from Covet House."
        image="/images/homepage/luxury-living-room-with-gold-chandelier-and-curvy-sofas.webp"
        :schema="homepageSchema"
    />

    <HeroBanner :image-url="heroData.imageUrl" :title="heroData.title" :button-text="heroData.buttonText"
        :button-href="heroData.buttonHref" :alt-text="heroData.altText" />

    <CategoryGrid :sets="categoryGridData" class="pt-1.5" />
</template>
