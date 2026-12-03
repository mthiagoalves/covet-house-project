<script setup lang="ts">
import { ref, watch } from 'vue';

const fallbackImage = '/images/homepage/category-grid/living-rooms.webp';
const props = withDefaults(defineProps<{
    src?: string | null;
    alt: string;
    class?: string;
    width?: number;
    height?: number;
    loading?: 'eager' | 'lazy';
    fetchpriority?: 'high' | 'auto';
}>(), {
    src: '',
    class: '',
    width: 840,
    height: 1060,
    loading: 'lazy',
    fetchpriority: 'auto',
});

const currentSrc = ref(resolveSource(props.src));
const failed = ref(false);

watch(() => props.src, (source) => {
    currentSrc.value = resolveSource(source);
    failed.value = false;
});

function resolveSource(source?: string | null): string {
    return typeof source === 'string' && source.trim() !== '' ? source.trim() : fallbackImage;
}

function handleError(): void {
    if (currentSrc.value !== fallbackImage) {
        currentSrc.value = fallbackImage;
        return;
    }

    failed.value = true;
}
</script>

<template>
    <img
        v-if="!failed"
        :src="currentSrc"
        :alt="alt"
        :class="$props.class"
        :width="width"
        :height="height"
        :loading="loading"
        :fetchpriority="fetchpriority"
        decoding="async"
        referrerpolicy="no-referrer"
        @error="handleError"
    />
    <div v-else :class="['flex items-center justify-center bg-[#e8e4dc] text-xs uppercase tracking-[0.2em] text-[#716a60]', $props.class]" role="img" :aria-label="alt">
        Covet House
    </div>
</template>
