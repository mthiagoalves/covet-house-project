<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import InspirationImage from '@/components/inspirations/InspirationImage.vue';
import type { Article } from '@/types/inspirations';

defineProps<{
    article: Article;
}>();


</script>

<template>
    <article class="group relative min-w-0 overflow-hidden bg-[#25231f]">
       <Link
    :href="`/inspirations/${article.slug}`"
    class="group relative block aspect-[840/1060] overflow-hidden bg-[#25231f]"
    :aria-label="`Read ${article.title}`"
>
    <InspirationImage
        :src="article.featured_image"
        :alt="article.title"
        class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
    />

    <!-- Overlay exibido apenas no hover / foco -->
    <span
        class="pointer-events-none absolute inset-0 flex flex-col justify-between bg-gradient-to-t from-black/70 via-black/25 to-black/15 p-4 opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100 sm:p-5"
    >
        <!-- Espaçador superior para manter o olho centralizado -->
        <span aria-hidden="true" />

        <!-- Ícone de olho centralizado -->
        <span class="flex items-center justify-center">
            <svg
                viewBox="0 0 36 22"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-8 text-white drop-shadow-sm sm:h-6 sm:w-9"
                aria-hidden="true"
            >
                <path
                    d="M18 0.5C10.2 0.5 3.6 5.1 0.5 11C3.6 16.9 10.2 21.5 18 21.5C25.8 21.5 32.4 16.9 35.5 11C32.4 5.1 25.8 0.5 18 0.5ZM18 17.5C14.4 17.5 11.5 14.6 11.5 11C11.5 7.4 14.4 4.5 18 4.5C21.6 4.5 24.5 7.4 24.5 11C24.5 14.6 21.6 17.5 18 17.5Z"
                    fill="currentColor"
                />
                <circle cx="18" cy="11" r="3" fill="currentColor" />
            </svg>
        </span>

        <!-- Título e subtítulo no rodapé do card -->
        <span class="block text-center text-white">
            <span class="block text-[10px] font-semibold uppercase leading-snug tracking-[0.12em] sm:text-[14px]">
                {{ article.title }}
            </span>
            <span
                v-if="article.subtitle || article.excerpt"
                class="mx-auto mt-1 block max-w-10/12 line-clamp-2 text-[8px] font-medium uppercase leading-relaxed tracking-[0.08em] text-white/95 sm:text-xs"
            >
                {{ article.subtitle || article.excerpt }}
            </span>
        </span>
    </span>
</Link>
    </article>
</template>
