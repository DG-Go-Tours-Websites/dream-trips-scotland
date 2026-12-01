/**
 * Decorative YouTube background. It is only requested on large screens, when it scrolls
 * into view, and never for visitors who prefer reduced motion or are saving data.
 */
export default (videoId) => ({
    init() {
        const allowed = window.matchMedia('(min-width: 1024px) and (prefers-reduced-motion: no-preference)').matches
            && !navigator.connection?.saveData;
        if (!allowed) return;

        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            observer.disconnect();

            const frame = document.createElement('iframe');
            const params = new URLSearchParams({ autoplay: 1, mute: 1, controls: 0, loop: 1, playlist: videoId, playsinline: 1, rel: 0 });
            frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?${params}`;
            frame.title = 'Scotland scenery';
            frame.allow = 'autoplay';
            frame.tabIndex = -1;
            frame.setAttribute('aria-hidden', 'true');
            // Oversize the 16:9 frame so it covers the band without letterboxing.
            frame.className = 'pointer-events-none absolute left-1/2 top-1/2 h-[max(100%,56.25vw)] w-[max(100%,889px)] -translate-x-1/2 -translate-y-1/2 border-0';
            this.$el.prepend(frame);
        }, { rootMargin: '200px' });

        observer.observe(this.$el);
    },
});
