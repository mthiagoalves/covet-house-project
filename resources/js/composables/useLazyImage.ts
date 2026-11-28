import type { ObjectDirective } from 'vue';

const observers = new WeakMap<HTMLImageElement, IntersectionObserver>();

function loadImage(image: HTMLImageElement): void {
    const picture = image.parentElement?.tagName === 'PICTURE' ? image.parentElement : null;
    picture?.querySelectorAll<HTMLSourceElement>('source[data-srcset]').forEach((source) => {
        source.srcset = source.dataset.srcset ?? '';
        source.removeAttribute('data-srcset');
    });

    if (image.dataset.src) {
        image.src = image.dataset.src;
        image.removeAttribute('data-src');
    }
}

export const vLazyImage: ObjectDirective<HTMLImageElement> = {
    mounted(image) {
        if (!image.dataset.src && !image.parentElement?.querySelector('source[data-srcset]')) return;
        if (!('IntersectionObserver' in window)) {
            loadImage(image);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                observers.delete(image);
                loadImage(image);
            }
        }, { rootMargin: '200px' });

        observers.set(image, observer);
        observer.observe(image);
    },
    unmounted(image) {
        observers.get(image)?.disconnect();
        observers.delete(image);
    },
};
