@props([
    'sidebar' => false,
])

@php($tile = 'flex aspect-square size-8 items-center justify-center rounded-lg bg-ink text-canvas')

@if($sidebar)
    <flux:sidebar.brand :name="config('app.name', 'Cognitia')" {{ $attributes }}>
        <x-slot name="logo" class="{{ $tile }}">
            <x-app-logo-icon class="size-5" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="config('app.name', 'Cognitia')" {{ $attributes }}>
        <x-slot name="logo" class="{{ $tile }}">
            <x-app-logo-icon class="size-5" />
        </x-slot>
    </flux:brand>
@endif
