<script setup lang="ts">
import HeroBannerProjects from '@/components/page-components/HeroBannerProjects.vue';
import ProjectGrid from '@/components/page-components/ProjectGrid.vue';
import PageSeoHead from '@/components/PageSeoHead.vue';


const props = defineProps<{
    allProjects: any[];
}>();


</script>

<template>

    <PageSeoHead title="Projects" description="Discover Covet House interior design projects, luxury homes and hospitality spaces." />

    <HeroBannerProjects :projects="props.allProjects" />

    <ProjectGrid :projects="props.allProjects" />

</template>
