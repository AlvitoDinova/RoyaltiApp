@props([
    'title' => '',
    'value' => '0',
    'icon' => 'bi-box',
    'accent' => false,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'summary-card h-100 ' . ($accent ? 'accent-card' : '')]) }}>
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <div class="stat-label">{{ $title }}</div>
            <div class="stat-value" @if($accent) style="color: #1E4D3D;" @endif>{{ $value }}</div>
            @if($subtitle)
                <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i> {{ $subtitle }}</small>
            @endif
        </div>
        <div class="icon-box">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
