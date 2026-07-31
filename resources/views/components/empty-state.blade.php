@props([
    'title' => 'Tidak Ada Data',
    'message' => 'Belum ada data yang tersedia untuk ditampilkan.',
    'icon' => 'bi-inbox-fill',
    'actionLabel' => null,
    'actionHref' => null,
    'actionIcon' => 'bi-plus-circle-fill',
])

<div {{ $attributes->merge(['class' => 'empty-state-card text-center py-5 px-3 rounded-4 border border-dashed']) }} style="background-color: #F8FAFC; border-color: #E2E8F0 !important;">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 p-3" style="background-color: #EBF7F3; width: 68px; height: 68px;">
        <i class="bi {{ $icon }} display-6" style="color: #1E4D3D !important;"></i>
    </div>
    <h6 class="fw-bold text-dark mb-1">{{ $title }}</h6>
    <p class="text-muted small mb-3 max-w-sm mx-auto" style="max-width: 380px; font-size: 0.875rem;">
        {{ $message }}
    </p>

    @if($actionLabel && $actionHref)
        <div class="mt-2">
            <x-action-button variant="primary" :icon="$actionIcon" :href="$actionHref">
                {{ $actionLabel }}
            </x-action-button>
        </div>
    @elseif($slot->isNotEmpty())
        <div class="mt-2">
            {{ $slot }}
        </div>
    @endif
</div>
