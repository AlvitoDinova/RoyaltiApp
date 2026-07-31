@props([
    'title' => '',
    'subtitle' => null,
    'actionSlot' => null,
])

<div {{ $attributes->merge(['class' => 'card-custom h-100']) }}>
    @if($title)
        <div class="table-card-header">
            <div>
                <h6 class="fw-bold mb-0 text-dark">{{ $title }}</h6>
                @if($subtitle)
                    <small class="text-muted">{{ $subtitle }}</small>
                @endif
            </div>
            @if(isset($actionSlot) && $actionSlot->isNotEmpty())
                <div>
                    {{ $actionSlot }}
                </div>
            @endif
        </div>
    @endif

    <div class="table-responsive">
        {{ $slot }}
    </div>
</div>
