<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { vLazyVideo } from '@/composables/useLazyVideo';
import { vLazyImage } from '@/composables/useLazyImage';
</script>

<template>
    <div class="w-full bg-black">
        <div class="mx-auto max-w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-4 md:pr-[6px]">
                    <Link href="/projects-houses" class="relative block w-full h-full">
                        <video v-lazy-video data-src="/videos/project-video.mp4" poster="/images/projects/thumbnails/a-modern-haven-by-the-lake.webp" class="w-full h-full object-cover" autoplay loop muted
                            playsinline preload="none">
                            Your browser does not support the video tag.
                        </video>
                        <div
                            class="absolute -bottom-0.5 left-0 w-full h-1/2 bg-gradient-to-t from-black/70 to-transparent">
                        </div>
                        <div class="absolute bottom-6 left-0 text-white w-full text-center z-10">
                            <h3 class="text-sm md:text-md uppercase">Selected Projects, Inspiring What Comes Next</h3>
                            <span
                                class="text-[12px] font-light tracking-wider text-white transition-colors border-b border-white">
                                DISCOVER MORE
                            </span>
                        </div>
                    </Link>
                </div>
                <div class="lg:col-span-8 pt-[6px] md:pt-0">
                    <div class="relative w-full h-full">
                        <Link href="/interior-design-service/">
                            <picture>
                                <source media="(max-width: 768px)" data-srcset="/images/banners/id-service-m.webp">

                                <img v-lazy-image data-src="/images/banners/id-service.webp" alt="Interior Design Service" width="1600" height="900"
                                    class="w-full h-full object-cover">
                            </picture>
                        </Link>
                        <div
                            class="absolute -bottom-0.5 left-0 w-full h-1/2 bg-gradient-to-t from-black/70 to-transparent select-none pointer-events-none">
                        </div>
                        <div class="absolute bottom-6 left-0 text-white w-full text-center z-10">
                            <h3 class="text-sm md:text-md uppercase">Looking for Interior Design Solutions <br
                                    class="md:hidden block"> for Your
                                Project?</h3>
                            <span
                                class="text-[12px] font-light tracking-wider text-white transition-colors border-b border-white">
                                DISCOVER MORE
                            </span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
