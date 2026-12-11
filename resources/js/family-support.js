/**
 * Browser features for families, all built on what the browser already offers: reading pages
 * aloud (speechSynthesis), sharing links, saving public Learning Hub pages for offline reading
 * (Cache API with a service worker), recording voice notes for observations (MediaRecorder) and
 * remembering saved and recently read items.
 *
 * Reading aloud uses the browser's Google voices, which are online voices: the public page text
 * being read goes to Google's speech service. Read-aloud is only offered on public pages, never on
 * child records. Voice notes go only to Cognitia's own server, when the observation is submitted.
 */

const LEARNING_STORAGE_KEY = 'cognitia.learning.v1';
const OFFLINE_LIST_KEY = 'cognitia.offline.v1';
const SAVED_PAGES_CACHE = 'cognitia-saved-pages-v1';
const STATIC_CACHE = 'cognitia-static-v1';
const RECENT_LIMIT = 12;

/**
 * Read a JSON value from local storage, which may be unavailable (private windows, blocked storage).
 */
const readStorage = (key, fallback) => {
    try {
        const value = JSON.parse(localStorage.getItem(key) ?? 'null');

        return value ?? fallback;
    } catch (error) {
        return fallback;
    }
};

const writeStorage = (key, value) => {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (error) {
        // Storage is optional; the page works without it.
    }
};

/**
 * The one voice Cognitia reads with: a Google English voice for English, and the Google
 * Bahasa Indonesia voice for Malay pages. Returns null where the browser does not have it.
 */
const readingVoice = (lang) => {
    if (! ('speechSynthesis' in window)) {
        return null;
    }

    const google = window.speechSynthesis.getVoices().filter((voice) => voice.name.startsWith('Google'));

    if (lang === 'ms') {
        return google.find((voice) => voice.lang.toLowerCase().replace('_', '-').startsWith('id')) ?? null;
    }

    return google.find((voice) => voice.name === 'Google UK English Female')
        ?? google.find((voice) => voice.name === 'Google US English')
        ?? google.find((voice) => voice.lang.toLowerCase().startsWith('en'))
        ?? null;
};

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/**
 * Split text into sentence-sized pieces. Long single utterances stop early in some browsers.
 */
const sentences = (text) => text
    .replace(/\s+/g, ' ')
    .split(/(?<=[.!?:;])\s+/)
    .reduce((pieces, sentence) => {
        const last = pieces[pieces.length - 1];

        if (last && (last.length + sentence.length) < 180) {
            pieces[pieces.length - 1] = `${last} ${sentence}`;
        } else if (sentence.trim() !== '') {
            pieces.push(sentence.trim());
        }

        return pieces;
    }, []);

/**
 * Same-origin files a saved page needs to look right offline: styles, scripts, fonts and images.
 */
const pageAssets = (html) => {
    const urls = new Set();
    const pattern = /(?:href|src)="([^"]+)"/g;
    let match;

    while ((match = pattern.exec(html)) !== null) {
        try {
            const url = new URL(match[1].replace(/&amp;/g, '&'), window.location.origin);

            if (url.origin === window.location.origin && /^\/(build|images|fonts|favicon|apple-touch-icon|flux)/.test(url.pathname)) {
                urls.add(url.href);
            }
        } catch (error) {
            // Not a URL.
        }
    }

    return [...urls];
};

document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    /**
     * Saved, recently viewed and finished Learning Hub items. Signed-in members keep them in their
     * account; visitors keep them in this browser only. Only public items are ever recorded.
     */
    Alpine.store('learning', {
        signedIn: false,
        items: { saved: [], viewed: [], completed: [] },

        init() {
            const seed = window.cognitiaLearning;

            if (seed && typeof seed === 'object') {
                this.signedIn = true;
                this.items = { saved: seed.saved ?? [], viewed: seed.viewed ?? [], completed: seed.completed ?? [] };

                return;
            }

            const stored = readStorage(LEARNING_STORAGE_KEY, {});
            this.items = { saved: stored.saved ?? [], viewed: stored.viewed ?? [], completed: stored.completed ?? [] };
        },

        has(kind, type, key) {
            return this.items[kind].some((item) => item.type === type && item.key === key);
        },

        toggleSaved(item) {
            const saved = this.has('saved', item.type, item.key);

            this.record(saved ? 'remove' : 'add', 'saved', item);
        },

        viewed(item) {
            this.record('add', 'viewed', item);
        },

        completed(item) {
            this.record('add', 'completed', item);
        },

        record(action, kind, item) {
            const list = this.items[kind].filter((entry) => ! (entry.type === item.type && entry.key === item.key));

            if (action === 'add') {
                list.unshift({ type: item.type, key: item.key, title: item.title, url: item.url });
            }

            this.items[kind] = kind === 'viewed' ? list.slice(0, RECENT_LIMIT) : list;

            if (! this.signedIn) {
                writeStorage(LEARNING_STORAGE_KEY, this.items);

                return;
            }

            fetch(window.cognitiaLearningUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
                body: JSON.stringify({ action, kind, type: item.type, key: item.key, title: item.title, url: item.url }),
            }).catch(() => {});
        },
    });

    /**
     * Read a page section aloud with Cognitia's one chosen voice for the page language
     * (see readingVoice). Where that voice is not available, the player is not offered.
     * Usage: <div x-data="readAloud('#article-body', 'ms')">…</div>
     */
    Alpine.data('readAloud', (target, lang = 'en') => ({
        available: 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window,
        voice: null,
        state: 'idle',
        rate: 1,
        pieces: [],
        index: 0,

        init() {
            if (! this.available) {
                return;
            }

            this.voice = readingVoice(lang);
            window.speechSynthesis.addEventListener('voiceschanged', () => (this.voice = readingVoice(lang)));
            document.addEventListener('livewire:navigating', () => this.stop());
            window.addEventListener('pagehide', () => this.stop());
        },

        get supported() {
            return this.available && this.voice !== null;
        },

        get progress() {
            return this.pieces.length === 0 ? 0 : Math.round((this.index / this.pieces.length) * 100);
        },

        text() {
            const element = document.querySelector(target);

            if (! element) {
                return '';
            }

            const copy = element.cloneNode(true);
            copy.querySelectorAll('[data-read-skip], button, [x-cloak], script, style').forEach((node) => node.remove());

            const prefix = element.dataset.readPrefix ? `${element.dataset.readPrefix} ` : '';

            return prefix + (copy.innerText || copy.textContent || '');
        },

        toggle() {
            if (this.state === 'playing') {
                window.speechSynthesis.pause();
                this.state = 'paused';
            } else if (this.state === 'paused') {
                window.speechSynthesis.resume();
                this.state = 'playing';
            } else {
                this.start();
            }
        },

        start(from = 0) {
            window.speechSynthesis.cancel();
            this.pieces = sentences(this.text());
            this.index = from;

            if (this.pieces.length === 0) {
                return;
            }

            this.state = 'playing';
            this.speakNext();
        },

        speakNext() {
            if (this.state !== 'playing' || this.index >= this.pieces.length) {
                if (this.index >= this.pieces.length) {
                    this.state = 'idle';
                    this.index = 0;
                }

                return;
            }

            const utterance = new SpeechSynthesisUtterance(this.pieces[this.index]);

            utterance.voice = this.voice;
            utterance.lang = this.voice.lang;
            utterance.rate = Number(this.rate);
            utterance.onend = () => {
                if (this.state === 'playing') {
                    this.index++;
                    this.speakNext();
                }
            };
            utterance.onerror = () => {
                this.state = 'idle';
            };

            window.speechSynthesis.speak(utterance);
        },

        restart() {
            if (this.state !== 'idle') {
                this.start(this.index);
            }
        },

        stop() {
            if (! this.available) {
                return;
            }

            this.state = 'idle';
            this.index = 0;
            window.speechSynthesis.cancel();
        },
    }));

    /**
     * Speak one short piece of text, such as a glossary entry, with the same chosen voice.
     * Usage: <button x-data="speakText('ms')" x-show="supported" x-on:click="speak('…')">
     */
    Alpine.data('speakText', (lang = 'en') => ({
        voice: null,

        init() {
            if (! ('speechSynthesis' in window)) {
                return;
            }

            this.voice = readingVoice(lang);
            window.speechSynthesis.addEventListener('voiceschanged', () => (this.voice = readingVoice(lang)));
        },

        get supported() {
            return this.voice !== null;
        },

        speak(text) {
            if (! this.supported) {
                return;
            }

            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.voice = this.voice;
            utterance.lang = this.voice.lang;
            window.speechSynthesis.speak(utterance);
        },
    }));

    /**
     * Record a short voice note describing what the child did, and attach it to the Livewire form.
     * Recording starts only when the person presses the button, is limited in length, and is never
     * sent until they submit the observation themselves.
     * Usage: <div x-data="voiceNote(180)">…</div>
     */
    Alpine.data('voiceNote', (maxSeconds = 180) => ({
        supported: typeof window.MediaRecorder === 'function' && Boolean(navigator.mediaDevices?.getUserMedia),
        state: 'idle',
        seconds: 0,
        preview: null,
        error: '',
        uploading: false,
        recorder: null,
        stream: null,
        timer: null,
        audio: null,
        frame: null,
        hearing: false,
        quietSince: 0,
        silent: false,
        microphones: [],
        microphoneId: '',
        restarting: false,

        /**
         * The microphones on this device. Their names are only readable once permission is given.
         */
        async loadMicrophones() {
            try {
                const devices = await navigator.mediaDevices.enumerateDevices();
                this.microphones = devices.filter((device) => device.kind === 'audioinput' && device.deviceId !== '' && device.deviceId !== 'communications');

                if (! this.microphoneId) {
                    const active = this.stream?.getAudioTracks()[0]?.getSettings().deviceId;
                    this.microphoneId = active ?? '';
                }
            } catch (error) {
                this.microphones = [];
            }
        },

        /**
         * Change microphone while recording: restart on the chosen one.
         */
        async switchMicrophone() {
            if (this.state !== 'recording') {
                return;
            }

            this.restarting = true;
            this.stop();
        },

        get clock() {
            return `${Math.floor(this.seconds / 60)}:${String(this.seconds % 60).padStart(2, '0')}`;
        },

        async start() {
            this.error = '';

            // The sound meter must be created during the click itself: browsers keep an audio
            // context created later (after the permission prompt) paused, so it would hear nothing.
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            this.audio = AudioContext ? new AudioContext() : null;

            try {
                this.stream = await navigator.mediaDevices.getUserMedia({
                    audio: this.microphoneId ? { deviceId: { exact: this.microphoneId } } : true,
                });
            } catch (error) {
                this.error = 'denied';
                this.audio?.close().catch(() => {});
                this.audio = null;

                return;
            }

            await this.audio?.resume().catch(() => {});
            await this.loadMicrophones();

            const type = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg'].find((candidate) => MediaRecorder.isTypeSupported(candidate)) ?? '';
            const chunks = [];

            this.recorder = new MediaRecorder(this.stream, type ? { mimeType: type } : {});
            this.recorder.addEventListener('dataavailable', (event) => event.data.size > 0 && chunks.push(event.data));
            this.recorder.addEventListener('stop', () => this.finish(new Blob(chunks, { type: this.recorder.mimeType || type || 'audio/webm' })));
            this.recorder.start();

            this.seconds = 0;
            this.state = 'recording';
            this.$nextTick(() => this.listen());
            this.timer = setInterval(() => {
                this.seconds++;

                if (this.seconds >= maxSeconds) {
                    this.stop();
                }
            }, 1000);
        },

        /**
         * Draw the microphone input as a live waveform, so the person can see their voice is being
         * picked up, and note when nothing has been heard for a few seconds. The sound is only
         * measured in the browser; nothing extra is recorded or sent.
         */
        listen() {
            const canvas = this.$refs.wave;

            if (! this.audio || ! canvas || ! this.stream) {
                return;
            }

            const analyser = this.audio.createAnalyser();
            analyser.fftSize = 1024;
            this.audio.createMediaStreamSource(this.stream).connect(analyser);

            const samples = new Uint8Array(analyser.fftSize);
            const context = canvas.getContext('2d');
            const style = getComputedStyle(canvas);
            const ratio = window.devicePixelRatio || 1;
            const history = [];

            this.hearing = false;
            this.silent = false;
            this.quietSince = performance.now();

            const draw = () => {
                const width = canvas.clientWidth;
                const height = canvas.clientHeight;

                if (canvas.width !== width * ratio || canvas.height !== height * ratio) {
                    canvas.width = width * ratio;
                    canvas.height = height * ratio;
                }

                analyser.getByteTimeDomainData(samples);

                // Loudness of this frame (root mean square, 0 to 1).
                let sum = 0;

                for (const sample of samples) {
                    const value = (sample - 128) / 128;
                    sum += value * value;
                }

                const rms = Math.sqrt(sum / samples.length);
                // A square-root scale, so ordinary speech fills most of the height.
                const level = Math.min(1, Math.sqrt(rms) * 1.6);
                const now = performance.now();

                if (rms > 0.015) {
                    this.hearing = true;
                    this.silent = false;
                    this.quietSince = now;
                } else if (now - this.quietSince > 3000) {
                    this.hearing = false;
                    this.silent = true;
                }

                // A scrolling row of bars, newest on the right.
                const bar = 3 * ratio;
                const gap = 2 * ratio;
                const count = Math.floor(canvas.width / (bar + gap));
                history.push(level);

                while (history.length > count) {
                    history.shift();
                }

                context.clearRect(0, 0, canvas.width, canvas.height);
                context.fillStyle = style.color;
                context.globalAlpha = 0.25;
                context.fillRect(0, canvas.height / 2 - ratio / 2, canvas.width, ratio);
                context.globalAlpha = 1;

                history.forEach((value, index) => {
                    const barHeight = Math.max(2 * ratio, value * canvas.height * 0.95);
                    const x = canvas.width - (history.length - index) * (bar + gap);

                    context.fillRect(x, (canvas.height - barHeight) / 2, bar, barHeight);
                });

                this.frame = requestAnimationFrame(draw);
            };

            draw();
        },

        stopListening() {
            cancelAnimationFrame(this.frame);
            this.frame = null;
            this.audio?.close().catch(() => {});
            this.audio = null;
            this.hearing = false;
            this.silent = false;
        },

        stop() {
            clearInterval(this.timer);
            this.stopListening();

            if (this.recorder?.state === 'recording') {
                this.recorder.stop();
            }

            this.stream?.getTracks().forEach((track) => track.stop());
        },

        finish(blob) {
            // Stopped only to change microphone: drop this take and wait for a new start.
            if (this.restarting) {
                this.restarting = false;
                this.state = 'idle';
                this.seconds = 0;

                return;
            }

            const extension = blob.type.includes('mp4') ? 'm4a' : (blob.type.includes('ogg') ? 'ogg' : 'webm');
            const file = new File([blob], `voice-note.${extension}`, { type: blob.type.split(';')[0] });

            this.preview = URL.createObjectURL(blob);
            this.state = 'recorded';
            this.uploading = true;
            this.$wire.set('voiceNoteSeconds', Math.max(1, this.seconds), false);
            this.$wire.upload('voiceNote', file, () => (this.uploading = false), () => {
                this.uploading = false;
                this.error = 'upload';
            });
        },

        discard() {
            if (this.preview) {
                URL.revokeObjectURL(this.preview);
            }

            this.preview = null;
            this.state = 'idle';
            this.seconds = 0;
            this.$wire.removeVoiceNote();
        },

        destroy() {
            this.stop();
        },
    }));

    /**
     * Share a public page by WhatsApp, the device share sheet or by copying the link.
     * Only the page title and its public address are shared.
     */
    Alpine.data('shareLink', (url, title) => ({
        canShare: typeof navigator.share === 'function',
        copied: false,

        get whatsapp() {
            return `https://wa.me/?text=${encodeURIComponent(`${title} ${url}`)}`;
        },

        async native() {
            try {
                await navigator.share({ title, url });
            } catch (error) {
                // The person closed the share sheet.
            }
        },

        async copy() {
            try {
                await navigator.clipboard.writeText(url);
                this.copied = true;
                setTimeout(() => (this.copied = false), 2500);
            } catch (error) {
                this.copied = false;
            }
        },
    }));

    /**
     * Save a public Learning Hub page for offline reading. The page is fetched without cookies, so
     * the saved copy is the public version, with nothing from the signed-in account in it.
     */
    Alpine.data('offlineSave', (url, title) => ({
        supported: 'caches' in window && 'serviceWorker' in navigator,
        saved: false,
        busy: false,
        failed: false,

        async init() {
            if (! this.supported) {
                return;
            }

            const cache = await caches.open(SAVED_PAGES_CACHE);
            this.saved = Boolean(await cache.match(url));
        },

        async toggle() {
            if (this.busy) {
                return;
            }

            this.busy = true;
            this.failed = false;
            const cache = await caches.open(SAVED_PAGES_CACHE);
            const list = readStorage(OFFLINE_LIST_KEY, []).filter((entry) => entry.url !== url);

            try {
                if (this.saved) {
                    await cache.delete(url);
                    this.saved = false;
                } else {
                    const response = await fetch(url, { credentials: 'omit', headers: { 'Accept-Language': document.documentElement.lang || 'ms' } });

                    if (! response.ok) {
                        throw new Error('Not saved');
                    }

                    const html = await response.clone().text();
                    await cache.put(url, response);

                    const assets = await caches.open(STATIC_CACHE);
                    await Promise.all(pageAssets(html).map((asset) => assets.add(asset).catch(() => {})));

                    list.unshift({ url, title, savedAt: new Date().toISOString() });
                    this.saved = true;
                }

                writeStorage(OFFLINE_LIST_KEY, list);
            } catch (error) {
                this.failed = true;
            } finally {
                this.busy = false;
            }
        },
    }));

    /**
     * The pages saved for offline reading in this browser.
     */
    Alpine.data('offlineList', () => ({
        pages: [],

        init() {
            this.pages = readStorage(OFFLINE_LIST_KEY, []);
        },
    }));

    /**
     * Whether the device is online, for the offline banner.
     */
    Alpine.data('connection', () => ({
        online: navigator.onLine,

        init() {
            window.addEventListener('online', () => (this.online = true));
            window.addEventListener('offline', () => (this.online = false));
        },
    }));
});

/**
 * Register the service worker, which only ever stores public pages and site files.
 */
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
    });
}

/**
 * Signing out: remove anything this browser kept for the account. Saved public pages stay,
 * because they hold no account or child information.
 */
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form instanceof HTMLFormElement && new URL(form.action, window.location.origin).pathname === '/logout') {
        navigator.serviceWorker?.controller?.postMessage({ type: 'signed-out' });
    }
});
