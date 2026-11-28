import type { ObjectDirective } from 'vue';

const observers = new WeakMap<HTMLVideoElement, IntersectionObserver>();

function activateVideo(video: HTMLVideoElement): void {
    let hasSource = false;

    video.querySelectorAll<HTMLSourceElement>('source[data-src]').forEach((source) => {
        source.src = source.dataset.src ?? '';
        source.removeAttribute('data-src');
        hasSource ||= Boolean(source.src);
    });

    if (video.dataset.src) {
        video.src = video.dataset.src;
        video.removeAttribute('data-src');
        hasSource = true;
    }

    if (!hasSource) return;

    video.load();
    void video.play().catch(() => undefined);
}

export const vLazyVideo: ObjectDirective<HTMLVideoElement> = {
    mounted(video) {
        if (!('IntersectionObserver' in window)) {
            activateVideo(video);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                observers.delete(video);
                activateVideo(video);
            }
        }, { rootMargin: '200px' });

        observers.set(video, observer);
        observer.observe(video);
    },
    unmounted(video) {
        observers.get(video)?.disconnect();
        observers.delete(video);
    },
};
