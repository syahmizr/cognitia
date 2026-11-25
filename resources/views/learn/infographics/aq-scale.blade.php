{{-- The Malay AQ-Child total (0 to 123) and its reported cut-off of 63, drawn like the M-CHAT-R bands. Tap a band to read what it means. --}}
@php
    $aqBands = [
        ['0–62', __('Below the cut-off'), 63, 'bg-signal', 'bg-signal-soft', __('This does not rule out autism. If you, a teacher or anyone else is still concerned, talk to a qualified professional.')],
        ['63–123', __('At or above the cut-off'), 61, 'bg-watch', 'bg-watch-soft', __('Share the result with a doctor. In the study that validated the Malay version, 95% of children with an autism diagnosis scored 63 or more, compared with 1.5% of other children. It is not a diagnosis.')],
    ];
@endphp
<div x-data="{ band: 0 }">
    <div class="flex gap-1 overflow-hidden rounded-full" role="group" aria-label="{{ __('AQ-Child score bands') }}">
        @foreach ($aqBands as $index => [$range, $label, $width, $solid])
            <button type="button" x-on:click="band = {{ $index }}" x-bind:aria-pressed="band === {{ $index }}" style="flex-grow: {{ $width }}"
                class="flex min-h-14 min-w-20 basis-0 flex-col items-center justify-center {{ $solid }} px-2 text-sm font-medium text-ink opacity-50 transition hover:opacity-80 aria-pressed:opacity-100">
                <span class="font-display text-base tabular-nums">{{ $range }}</span>
                <span>{{ $label }}</span>
            </button>
        @endforeach
    </div>
    <div class="mt-1 flex justify-between px-1 text-xs text-ink-muted tabular-nums" aria-hidden="true"><span>0</span><span>{{ __('Cut-off :n', ['n' => 63]) }}</span><span>123</span></div>
    @foreach ($aqBands as $index => [$range, $label, $width, $solid, $soft, $meaning])
        <div x-show="band === {{ $index }}" @if ($index > 0) x-cloak @endif class="mt-3 rounded-[1.25rem] {{ $soft }} p-5" aria-live="polite">
            <p class="font-display text-lg text-ink">{{ __('Score') }} {{ $range }} · {{ $label }}</p>
            <p class="mt-1 text-ink">{{ $meaning }}</p>
        </div>
    @endforeach
</div>
<p class="text-xs text-ink-muted">{{ __('Source: Hashmi et al. (2021), Malaysian Journal of Medical Sciences 28(6), Table 6.') }}</p>
