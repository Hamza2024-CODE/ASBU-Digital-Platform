import type { Directive } from 'vue';

export interface RevealOptions {
    delay?: number;
    variant?: 'up' | 'scale';
}

const observerMap = new WeakMap<HTMLElement, IntersectionObserver>();

export const revealDirective: Directive<HTMLElement, RevealOptions | number | undefined> = {
    mounted(el, binding) {
        const opts: RevealOptions =
            typeof binding.value === 'number'
                ? { delay: binding.value, variant: 'up' }
                : (binding.value ?? {});

        const baseClass = opts.variant === 'scale' ? 'asbu-reveal-scale' : 'asbu-reveal';
        el.classList.add(baseClass);

        if (opts.delay && opts.delay > 0) {
            el.style.transitionDelay = `${opts.delay}ms`;
        }

        const reducedMotion =
            typeof window !== 'undefined' &&
            window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

        if (reducedMotion || typeof IntersectionObserver === 'undefined') {
            el.classList.add('is-revealed');
            return;
        }

        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.92 && rect.bottom > 0) {
            requestAnimationFrame(() => el.classList.add('is-revealed'));
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        el.classList.add('is-revealed');
                        observer.unobserve(el);
                        observer.disconnect();
                    }
                }
            },
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' },
        );

        observer.observe(el);
        observerMap.set(el, observer);
    },
    unmounted(el) {
        observerMap.get(el)?.disconnect();
        observerMap.delete(el);
    },
};
