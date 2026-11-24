{{-- Older name for an icon in a soft tinted circle. It now draws exactly like <x-icon-circle> so every page matches. --}}
@props(['tone' => 'paper', 'icon' => 'information-circle', 'size' => 'md'])

<x-icon-circle :icon="$icon" :tone="$tone" :size="$size === 'lg' ? 'lg' : ($size === 'sm' ? 'sm' : 'md')" {{ $attributes }} />
