/**
 * Small interface behaviours shared by every page. Livewire ships Alpine, so the
 * helpers register on its init event instead of importing Alpine again.
 */
import './family-support';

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
     * The Find professional support map. Leaflet and OpenStreetMap tiles load only when the
     * parent opens the map, so no map request is made otherwise. Only the listed places (and,
     * if shared, an approximate starting point) are drawn; nothing is sent to the tile server
     * except the map area being viewed.
     * Usage: <div x-data="supportMap(points, origin, tiles)">…<div x-ref="map"></div></div>
     */
    window.Alpine.data('supportMap', (points = [], origin = null, tiles = {}) => ({
        open: false,
        map: null,
        async show() {
            this.open = true;

            if (this.map) {
                return;
            }

            const [{ default: L }] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);
            await this.$nextTick();

            this.map = L.map(this.$refs.map, { scrollWheelZoom: false });
            L.tileLayer(tiles.url, { maxZoom: 18, attribution: tiles.attribution }).addTo(this.map);

            const style = getComputedStyle(document.documentElement);
            const colours = {
                screen: style.getPropertyValue('--color-screen').trim() || '#5AA9E6',
                child: style.getPropertyValue('--color-child').trim() || '#F6B93B',
                obs: style.getPropertyValue('--color-obs').trim() || '#7BC8A4',
                signal: style.getPropertyValue('--color-signal').trim() || '#C9B6F2',
            };
            const ink = style.getPropertyValue('--color-primary').trim() || '#2E2A4F';
            const bounds = [];

            points.forEach((point) => {
                const label = document.createElement('div');
                label.textContent = `${point.name} (${point.distance} km)`;

                L.circleMarker([point.lat, point.lng], { radius: 9, color: ink, weight: 2, fillColor: colours[point.tone] || colours.screen, fillOpacity: 0.95 })
                    .bindPopup(label)
                    .addTo(this.map);
                bounds.push([point.lat, point.lng]);
            });

            if (origin) {
                L.circleMarker([origin.latitude, origin.longitude], { radius: 7, color: ink, weight: 3, fillColor: '#ffffff', fillOpacity: 1 })
                    .bindTooltip(origin.label)
                    .addTo(this.map);
                bounds.push([origin.latitude, origin.longitude]);
            }

            if (bounds.length) {
                this.map.fitBounds(bounds, { padding: [32, 32], maxZoom: 14 });
            } else {
                this.map.setView([4.2, 108.0], 5);
            }
        },
        hide() {
            this.open = false;
        },
    }));

    /**
     * Ask the browser for the device location (only after the parent presses the button),
     * round it to about one kilometre, and pass it to the page. Nothing else is sent.
     */
    window.Alpine.data('nearMe', () => ({
        busy: false,
        error: '',
        locate() {
            if (! ('geolocation' in navigator)) {
                this.error = 'unsupported';

                return;
            }

            this.busy = true;
            this.error = '';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.busy = false;
                    this.$wire.useLocation(
                        Math.round(position.coords.latitude * 100) / 100,
                        Math.round(position.coords.longitude * 100) / 100,
                    );
                },
                () => {
                    this.busy = false;
                    this.error = 'denied';
                },
                { enableHighAccuracy: false, timeout: 10000, maximumAge: 600000 },
            );
        },
    }));

    /**
     * Learning Hub: remember which guide is on screen so the "jump to" chips can light it up.
     * Usage: <div x-data="learnSpy">… <article data-spy="id"> …</div>
     */
    window.Alpine.data('learnSpy', () => ({
        active: '',
        init() {
            if (! ('IntersectionObserver' in window)) {
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.active = entry.target.dataset.spy;
                    }
                });
            }, { rootMargin: '-35% 0px -60% 0px' });

            this.$el.querySelectorAll('[data-spy]').forEach((element) => observer.observe(element));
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
