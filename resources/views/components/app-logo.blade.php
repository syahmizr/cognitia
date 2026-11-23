@props([
    'sidebar' => false,
])

@php($tile = 'flex aspect-square size-8 items-center justify-center rounded-[10px] bg-linear-to-br from-teal-600 to-teal-800 text-white shadow-sm ring-1 ring-inset ring-white/15 dark:from-teal-300 dark:to-teal-500 dark:text-teal-950')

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
