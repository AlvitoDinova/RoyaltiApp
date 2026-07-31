@props([
    'status' => 'draft',
    'label' => null,
])

@php
    $badgeClass = status_badge_class($status);
    $displayLabel = $label ?? ucfirst($status);
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-custom ' . $badgeClass]) }}>
    <i class="bi bi-dot fs-6"></i> {{ $displayLabel }}
</span>
