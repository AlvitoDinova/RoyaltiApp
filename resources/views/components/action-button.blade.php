@props([
    'variant' => 'primary', // primary, secondary, accent, outline
    'icon' => null,
    'href' => null,
    'type' => 'button',
])

@php
    $classMap = [
        'primary' => 'btn-primary-custom',
        'secondary' => 'btn-secondary-custom',
        'accent' => 'btn-accent-custom',
        'outline' => 'btn-outline-custom',
    ];
    $btnClass = $classMap[$variant] ?? 'btn-primary-custom';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn ' . $btnClass]) }}>
        @if($icon) <i class="bi {{ $icon }}"></i> @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn ' . $btnClass]) }}>
        @if($icon) <i class="bi {{ $icon }}"></i> @endif
        {{ $slot }}
    </button>
@endif
