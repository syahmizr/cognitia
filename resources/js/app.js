/**
 * Small interface behaviours shared by every page. Livewire ships Alpine, so the
 * helpers register on its init event instead of importing Alpine again.
 */
document.documentElement.dataset.motion = 'on';

document.addEventListener('alpine:init', () => {
    const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasFinePointer = () => window.matchMedia('(pointer: fine)').matches;

    /**
     * Lean an element a few degrees toward the pointer, for a light 3D feel.
     * Usage: <div x-data="tilt" class="c-tilt">…</div>
     */
    window.Alpine.data('tilt', (strength = 6) => ({
        init() {
            if (prefersReducedMotion() || ! hasFinePointer()) {
                return;
            }

            this.$el.addEventListener('pointermove', (event) => {
                const box = this.$el.getBoundingClientRect();
                const x = (event.clientX - box.left) / box.width - 0.5;
                const y = (event.clientY - box.top) / box.height - 0.5;

                this.$el.style.setProperty('--c-ry', `${(x * strength).toFixed(2)}deg`);
                this.$el.style.setProperty('--c-rx', `${(-y * strength).toFixed(2)}deg`);
            });

            this.$el.addEventListener('pointerleave', () => {
                this.$el.style.setProperty('--c-ry', '0deg');
                this.$el.style.setProperty('--c-rx', '0deg');
            });
        },
    }));

    /**
     * Mark an element as arrived once it scrolls into view (pairs with .c-reveal).
     * Usage: <section x-data="reveal" class="c-reveal">…</section>
     */
    window.Alpine.data('reveal', () => ({
        init() {
            if (prefersReducedMotion() || ! ('IntersectionObserver' in window)) {
                this.$el.classList.add('is-in');

                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            observer.observe(this.$el);
        },
    }));
});
