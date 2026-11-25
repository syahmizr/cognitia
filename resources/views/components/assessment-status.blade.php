{{--
    The headline status of a completed screening, in the instrument's own terms: the M-CHAT-R risk
    level, or whether the AQ-Child total reached the validation study's cut-off. Renders nothing for
    a screening without either.
--}}
@props(['assessment'])

@if ($assessment->isAqChild())
    @if ($assessment->reachedAqCutOff() !== null)
        <x-status {{ $attributes }} :tone="$assessment->reachedAqCutOff() ? 'med' : 'low'"
            :label="$assessment->reachedAqCutOff() ? __('At or above the cut-off') : __('Below the cut-off')" />
    @endif
@elseif ($assessment->risk_level)
    <x-status {{ $attributes }} :risk="$assessment->risk_level" />
@endif
