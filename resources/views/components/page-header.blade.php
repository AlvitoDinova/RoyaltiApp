@props([
    'title' => '',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'row align-items-center gy-3 mb-4']) }}>
    <div class="col-12 col-md">
        <h4 class="fw-bold text-dark mb-1">{{ $title }}</h4>
        @if($subtitle)
            <p class="text-secondary small mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                {{ $slot }}
            </div>
        </div>
    @endif
</div>
