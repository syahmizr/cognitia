{{--
    Share a public page: WhatsApp, the device share sheet, or copy the link. Only the title and the
    public address are shared; never pass a private page or anything about a child.
--}}
@props(['url', 'title'])

<div x-data="shareLink(@js($url), @js($title))" {{ $attributes->class('flex flex-wrap items-center gap-2') }} data-read-skip>
    <a :href="whatsapp" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted">
        <flux:icon.chat-bubble-oval-left variant="micro" class="size-4" aria-hidden="true" />WhatsApp<span class="sr-only"> ({{ __('opens in a new tab') }})</span>
    </a>
    <button type="button" x-show="canShare" x-cloak x-on:click="native()" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted">
        <flux:icon.share variant="micro" class="size-4" aria-hidden="true" />{{ __('Share') }}
    </button>
    <button type="button" x-on:click="copy()" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted">
        <flux:icon.link variant="micro" class="size-4" aria-hidden="true" />
        <span x-text="copied ? @js(__('Link copied')) : @js(__('Copy link'))">{{ __('Copy link') }}</span>
    </button>
</div>
