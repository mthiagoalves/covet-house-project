<script lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed, defineComponent, h, type PropType, type VNode } from 'vue';

const siteOrigin = 'https://www.covethouse.eu';
type SchemaData = Record<string, unknown> | Record<string, unknown>[];

export default defineComponent({
    name: 'PageSeoHead',
    props: {
        title: { type: String, required: true },
        description: { type: String, required: true },
        image: {
            type: String,
            default: '/images/homepage/luxury-living-room-with-gold-chandelier-and-curvy-sofas.webp',
        },
        schema: Object as PropType<SchemaData | undefined>,
    },
    setup(props) {
        const page = usePage();
        const canonicalUrl = computed(() => {
            const path = page.url.split('?')[0] || '/';
            const normalizedPath = path === '/' ? '/' : path.replace(/\/+$/, '');

            return new URL(normalizedPath, `${siteOrigin}/`).toString();
        });
        const imageUrl = computed(() => new URL(props.image, `${siteOrigin}/`).toString());

        return () => {
            const tags: VNode[] = [
                h('meta', { 'head-key': 'description', name: 'description', content: props.description }),
                h('link', { 'head-key': 'canonical', rel: 'canonical', href: canonicalUrl.value }),
                h('meta', { 'head-key': 'og-title', property: 'og:title', content: props.title }),
                h('meta', { 'head-key': 'og-description', property: 'og:description', content: props.description }),
                h('meta', { 'head-key': 'og-image', property: 'og:image', content: imageUrl.value }),
                h('meta', { 'head-key': 'og-url', property: 'og:url', content: canonicalUrl.value }),
                h('meta', { 'head-key': 'og-type', property: 'og:type', content: 'website' }),
                h('meta', { 'head-key': 'twitter-card', name: 'twitter:card', content: 'summary_large_image' }),
                h('meta', { 'head-key': 'twitter-title', name: 'twitter:title', content: props.title }),
                h('meta', { 'head-key': 'twitter-description', name: 'twitter:description', content: props.description }),
                h('meta', { 'head-key': 'twitter-image', name: 'twitter:image', content: imageUrl.value }),
            ];

            if (props.schema) {
                const schemaJson = JSON.stringify(props.schema).replaceAll('<', '\\u003c');
                tags.push(h('script', {
                    'head-key': 'json-ld',
                    type: 'application/ld+json',
                }, schemaJson));
            }

            return h(Head, { title: props.title }, { default: () => tags });
        };
    },
});
</script>
