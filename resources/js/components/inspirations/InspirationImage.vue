<script setup lang="ts">
import { ref } from 'vue';

withDefaults(defineProps<{ src: string; alt: string; class?: string }>(), { class: '' });

const failed = ref(false);
</script>

<template>
    <img v-if="!failed" :src="src" :alt="alt" :class="$props.class" loading="lazy" decoding="async" @error="failed = true" />
    <div v-else :class="['flex items-center justify-center bg-[#e8e4dc] text-xs uppercase tracking-[0.2em] text-[#716a60]', $props.class]" role="img" :aria-label="alt">
        Covet House
    </div>
</template>
