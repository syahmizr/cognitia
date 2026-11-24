<div {{ $attributes->class('flex gap-3 rounded-2xl bg-surface-muted p-4 sm:p-5') }} role="note">
    <x-icon-circle icon="information-circle" tone="screening" size="sm" class="mt-0.5" />
    <div class="min-w-0">
        <p class="font-medium text-ink">{{ __('Preliminary screening only, not a diagnosis') }}</p>
        <p class="mt-1 max-w-[75ch] text-sm leading-relaxed text-ink-soft">
            {{ __('Cognitia supports early screening for autism spectrum disorder (ASD). It does not diagnose ASD or any other condition. If you or a professional are concerned about your child\'s development, seek an assessment from a qualified healthcare professional regardless of the screening result.') }}
        </p>
    </div>
</div>
