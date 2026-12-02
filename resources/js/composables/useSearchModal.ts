import { ref, readonly } from 'vue';

const isOpen = ref(false);
const searchQuery = ref('');

export function useSearchModal() {

    const open = () => {
        isOpen.value = true;
    };

    const openWithQuery = (query: string) => {
        searchQuery.value = query;
        isOpen.value = true;
    };

    const close = () => {
        isOpen.value = false;
    };

    return {
        isOpen: readonly(isOpen),
        searchQuery: readonly(searchQuery),
        open,
        openWithQuery,
        close
    };
}
