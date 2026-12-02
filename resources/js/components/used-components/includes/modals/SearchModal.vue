<script setup lang="ts">
import { useSearchModal } from '@/composables/useSearchModal';
import { Link } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

// Pega a função 'close' do nosso "cérebro"
const { close, searchQuery } = useSearchModal();

const isVisible = ref(true);

const query = ref(searchQuery.value);
const results = ref<Array<{ id: number; name: string; slug: string; brand: string | null; image: string; url: string }>>([]);
const isLoading = ref(false);
let debounceTimer: ReturnType<typeof setTimeout> | undefined;
let activeRequest: AbortController | undefined;

async function searchProducts(term: string): Promise<void> {
    activeRequest?.abort();
    if (term.trim().length < 2) {
        results.value = [];
        isLoading.value = false;
        return;
    }

    const controller = new AbortController();
    activeRequest = controller;
    isLoading.value = true;
    try {
        const response = await fetch(`/products/search?q=${encodeURIComponent(term.trim())}`, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
        });
        if (!response.ok) throw new Error('Search request failed');
        const payload = await response.json() as { data: typeof results.value };
        results.value = payload.data;
    } catch (error) {
        if (!(error instanceof DOMException && error.name === 'AbortError')) results.value = [];
    } finally {
        if (activeRequest === controller) isLoading.value = false;
    }
}

function submitSearch(): void {
    void searchProducts(query.value);
}

watch(query, (term) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => void searchProducts(term), 250);
});

watch(searchQuery, (term) => {
    query.value = term;
    if (term.trim().length >= 2) void searchProducts(term);
});

function requestClose(): void {
    isVisible.value = false;
}

function handleImageError(event: Event): void {
    const image = event.target as HTMLImageElement;
    image.onerror = null;
    image.src = '/images/homepage/category-grid/living-rooms.webp';
}

// Lógica para auto-focar o input quando o modal abrir
const searchInput = ref<HTMLInputElement | null>(null);
onMounted(() => {
    searchInput.value?.focus();
    if (query.value.trim().length >= 2) void searchProducts(query.value);
});

onBeforeUnmount(() => {
    clearTimeout(debounceTimer);
    activeRequest?.abort();
});
</script>

<template>
    <Transition name="search-modal" appear @after-leave="close">
        <div v-if="isVisible" class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4"
            @click.self="requestClose">
            <button
                @click="requestClose"
                class="absolute top-6 right-6 text-4xl text-gray-300 hover:text-white transition-colors cursor-pointer"
                aria-label="Close search"
            >
                &times;
            </button>

            <form @submit.prevent="submitSearch" class="search-panel w-full max-w-2xl">
                <div class="relative flex items-center">
                    <input
                        ref="searchInput"
                        type="text"
                        v-model="query"
                        placeholder="Search products..."
                        class="w-full text-xl py-4 pl-6 pr-20 bg-white border-0 shadow-lg text-black placeholder-gray-500 focus:ring-0 rounded-none"
                    >
                    <button
                        type="submit"
                        class="absolute right-0 top-0 h-full w-16 bg-black text-white flex items-center justify-center hover:bg-gray-800 transition-colors"
                        aria-label="Submit search"
                        :disabled="isLoading"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>
                </div>
                <p v-if="query.trim().length < 2" class="mt-4 text-sm text-white/70">Type at least 2 characters to search products.</p>
                <p v-else-if="isLoading" class="mt-4 text-sm text-white/70">Searching products...</p>
                <p v-else-if="results.length === 0" class="mt-4 text-sm text-white/70">No products found.</p>
                <ul v-else class="mt-3 max-h-[60vh] overflow-y-auto bg-white text-black">
                    <li v-for="product in results" :key="product.id" class="border-b border-neutral-200 last:border-0">
                        <Link :href="product.url" class="flex items-center gap-4 p-3 transition-colors hover:bg-neutral-100" @click="requestClose">
                            <img :src="product.image" :alt="product.name" width="64" height="64" loading="lazy" decoding="async" class="h-16 w-16 bg-neutral-100 object-contain" @error="handleImageError" />
                            <span><span class="block text-sm font-medium uppercase tracking-wide">{{ product.name }}</span><span class="mt-1 block text-xs uppercase tracking-wider text-neutral-500">{{ product.brand || 'Covet House' }}</span></span>
                        </Link>
                    </li>
                </ul>
            </form>
        </div>
    </Transition>
</template>

<style scoped>
.search-modal-enter-active {
    transition: opacity 300ms ease-out;
}

.search-modal-leave-active {
    transition: opacity 200ms ease-in;
}

.search-modal-enter-from,
.search-modal-leave-to {
    opacity: 0;
}

.search-modal-enter-active .search-panel {
    transition: opacity 300ms ease-out, transform 300ms ease-out;
}

.search-modal-leave-active .search-panel {
    transition: opacity 200ms ease-in, transform 200ms ease-in;
}

.search-modal-enter-from .search-panel,
.search-modal-leave-to .search-panel {
    opacity: 0;
    transform: translateY(-1rem);
}
</style>
