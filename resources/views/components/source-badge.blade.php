{{-- Who recorded something: a small icon and the role's name in plain text. No box and no colour. --}}
@props(['role', 'label' => null])

@php($role = $role instanceof \App\Enums\ChildMemberRole ? $role : \App\Enums\ChildMemberRole::tryFrom((string) $role))

<span {{ $attributes->class('c-role') }}>
    <flux:icon :name="$role?->icon() ?? 'eye'" variant="micro" class="size-4" aria-hidden="true" />
    {{ $label ?? $role?->label() ?? __('Observer') }}
</span>
