import { ref, onMounted, onUnmounted, nextTick } from 'vue';

export function useScrollReveal() {
    const isScrolled = ref(false);
    const scrollProgress = ref(0);
    let revealObserver = null;

    const handleScroll = () => {
        const top = window.scrollY || document.documentElement.scrollTop;
        isScrolled.value = top > 40;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        scrollProgress.value = docHeight > 0 ? Math.min(100, Math.max(0, (top / docHeight) * 100)) : 0;
    };

    const initReveal = () => {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach((el) => el.classList.add('is-visible'));
            return;
        }
        revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver?.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );
        els.forEach((el) => revealObserver.observe(el));
    };

    onMounted(() => {
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
        nextTick(initReveal);
    });

    onUnmounted(() => {
        window.removeEventListener('scroll', handleScroll);
        if (revealObserver) revealObserver.disconnect();
    });

    return { isScrolled, scrollProgress, initReveal };
}
