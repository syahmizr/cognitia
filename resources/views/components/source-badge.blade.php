{{-- Who recorded something: an outlined tag with the role's icon and name. The text carries the meaning, not a colour. --}}
@props(['role', 'label' => null])

@php($role = $role instanceof \App\Enums\ChildMemberRole ? $role : \App\Enums\ChildMemberRole::tryFrom((string) $role))

<span {{ $attributes->class('c-tag c-tag-out font-medium') }}>
    <flux:icon :name="$role?->icon() ?? 'eye'" variant="micro" class="size-3.5" aria-hidden="true" />
    {{ $label ?? $role?->label() ?? __('Observer') }}
</span>
