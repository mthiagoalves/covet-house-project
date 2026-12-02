<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const image = '/images/catalogues-and-ebooks/banner-form-top/the-ultimate-inspirations-design-book-banner-top-m.webp';
const submitted = ref(false);
const form = useForm({
    formType: 'Catalogue',
    email: '',
    catalogue_id: 'the-ultimate-inspirations-design-book',
    catalogue_title: 'The Ultimate Inspirations Design Book',
    privacy_policy: false,
});

function submit(): void {
    form.post('/downloads/general-download', {
        preserveScroll: true,
        onSuccess: () => { submitted.value = true; form.reset('email', 'privacy_policy'); },
    });
}
</script>

<template>
    <section class="relative isolate overflow-hidden bg-[#24231f] text-white">
        <div class="absolute inset-0 -z-10 bg-cover bg-center opacity-35" :style="{ backgroundImage: `url(${image})` }" />
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 items-center gap-8 px-5 py-9 sm:px-8 md:min-h-[300px] md:grid-cols-12 md:px-12">
            <div class="md:col-span-7 lg:col-span-6">
                <p class="text-[10px] uppercase tracking-[0.25em] text-[#d4b577]">Covet House Catalogue</p>
                <h2 class="mt-2 font-serif text-2xl uppercase tracking-[0.1em] sm:text-3xl">The Ultimate Inspirations Design Book</h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/75">Discover exceptional interiors and collectible design in our latest editorial catalogue.</p>
            </div>
            <div class="md:col-span-5 md:col-start-8 lg:col-span-4 lg:col-start-9">
                <form v-if="!submitted" class="space-y-3" @submit.prevent="submit">
                    <label class="sr-only" for="blog-catalogue-email">Email</label>
                    <input id="blog-catalogue-email" v-model="form.email" type="email" autocomplete="email" required placeholder="EMAIL ADDRESS*" class="w-full border border-white/70 bg-black/25 px-3 py-3 text-xs tracking-wider text-white placeholder:text-white/70 focus:border-[#d4b577] focus:outline-none" />
                    <label class="flex items-start gap-2 text-[10px] uppercase leading-relaxed tracking-wider text-white/75">
                        <input v-model="form.privacy_policy" type="checkbox" required class="mt-0.5 accent-[#b5945b]" />
                        <span>I have read and accept the <Link href="/privacy-policy" class="underline">Privacy Policy</Link>.</span>
                    </label>
                    <p v-if="form.errors.email || form.errors.privacy_policy" class="text-xs text-rose-200">{{ form.errors.email || form.errors.privacy_policy }}</p>
                    <button type="submit" :disabled="form.processing" class="w-full border border-white px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.2em] transition-colors hover:border-[#d4b577] hover:bg-white hover:text-black disabled:opacity-60">{{ form.processing ? 'SENDING…' : 'DOWNLOAD NOW' }}</button>
                </form>
                <p v-else role="status" class="border border-white/40 p-4 text-sm leading-relaxed">Thank you. The catalogue request has been received.</p>
            </div>
        </div>
    </section>
</template>
