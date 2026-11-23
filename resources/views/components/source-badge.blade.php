{{-- Consistent source indicator for who recorded something. Colour is always paired with an icon and a text label. --}}
@props(['role', 'label' => null])

@php
    $role = $role instanceof \App\Enums\ChildMemberRole ? $role : \App\Enums\ChildMemberRole::tryFrom((string) $role);

    $classes = match ($role) {
        \App\Enums\ChildMemberRole::Parent => 'bg-teal-50 text-teal-800 ring-teal-200 dark:bg-teal-400/10 dark:text-teal-200 dark:ring-teal-400/25',
        \App\Enums\ChildMemberRole::Educator => 'bg-lavender-50 text-lavender-800 ring-lavender-200 dark:bg-lavender-400/10 dark:text-lavender-200 dark:ring-lavender-400/25',
        \App\Enums\ChildMemberRole::Caregiver => 'bg-peach-50 text-peach-800 ring-peach-200 dark:bg-peach-400/10 dark:text-peach-200 dark:ring-peach-400/25',
        default => 'bg-sage-50 text-sage-800 ring-sage-200 dark:bg-sage-400/10 dark:text-sage-200 dark:ring-sage-400/25',
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset', $classes]) }}>
    <flux:icon :name="$role?->icon() ?? 'eye'" variant="micro" class="size-3.5" />
    {{ $label ?? $role?->label() ?? __('Observer') }}
</span>
