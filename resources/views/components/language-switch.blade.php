{{--
    Bahasa Malaysia / English switch. A plain form, so it works without JavaScript; the choice is
    saved on the account when signed in and in a cookie for everyone.
--}}
@props(['size' => 'md'])

@php
    $current = app()->getLocale();
    $options = ['ms' => ['BM', 'Bahasa Melayu'], 'en' => ['EN', 'English']];
@endphp

<form method="POST" action="{{ route('locale.update') }}" {{ $attributes->class('inline-flex') }}>
    @csrf
    <div role="group" aria-label="{{ __('Language') }}" @class([
        'inline-flex items-center rounded-full bg-surface-sunken p-1',
        'gap-0.5' => $size === 'md',
    ])>
        @foreach ($options as $value => [$short, $long])
            <button type="submit" name="locale" value="{{ $value }}" lang="{{ $value }}"
                aria-pressed="{{ $current === $value ? 'true' : 'false' }}" title="{{ $long }}"
                @class([
                    'rounded-full font-semibold transition-colors',
                    'min-h-9 min-w-11 px-3 text-sm' => $size === 'md',
                    'min-h-11 min-w-14 px-4 text-[0.9375rem]' => $size === 'lg',
                    'bg-primary text-on-primary shadow-sm' => $current === $value,
                    'text-ink-muted hover:text-ink' => $current !== $value,
                ])>
                <span aria-hidden="true">{{ $short }}</span><span class="sr-only">{{ $long }}</span>
            </button>
        @endforeach
    </div>
</form>
