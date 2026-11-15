@props([
    'items' => []
])

@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $firstKey = array_key_first($items);
@endphp

<nav aria-label="breadcrumb" class="mb-3">
    <ol {{ $attributes->merge(['class' => 'breadcrumb custom-breadcrumb align-items-center mb-0']) }}>
        @if($isAdmin)
            <li class="breadcrumb-item d-flex align-items-center">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-1 text-muted">
                    <i class="bi bi-house-door-fill text-success" style="color: #1E4D3D !important;"></i>
                    <span class="small">Dashboard</span>
                </a>
            </li>
            @foreach($items as $label => $url)
                <li class="breadcrumb-item-separator mx-2 text-muted" style="font-size: 0.75rem;">
                    <i class="bi bi-chevron-right"></i>
                </li>
                @if($loop->last || empty($url))
                    <li class="breadcrumb-item active fw-bold small text-dark" aria-current="page">
                        {{ $label }}
                    </li>
                @else
                    <li class="breadcrumb-item">
                        <a href="{{ $url }}" class="text-decoration-none small text-muted">{{ $label }}</a>
                    </li>
                @endif
            @endforeach
        @else
            @if($firstKey === 'Laporan')
                <li class="breadcrumb-item active fw-bold small text-dark d-flex align-items-center gap-1" aria-current="page">
                    <i class="bi bi-bar-chart-line-fill text-success" style="color: #1E4D3D !important;"></i>
                    <span>Laporan</span>
                </li>
            @else
                <li class="breadcrumb-item d-flex align-items-center">
                    <a href="{{ route('reports.index') }}" class="text-decoration-none d-flex align-items-center gap-1 text-muted">
                        <i class="bi bi-bar-chart-line-fill text-success" style="color: #1E4D3D !important;"></i>
                        <span class="small">Laporan</span>
                    </a>
                </li>
                @foreach($items as $label => $url)
                    <li class="breadcrumb-item-separator mx-2 text-muted" style="font-size: 0.75rem;">
                        <i class="bi bi-chevron-right"></i>
                    </li>
                    @if($loop->last || empty($url))
                        <li class="breadcrumb-item active fw-bold small text-dark" aria-current="page">
                            {{ $label }}
                        </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ $url }}" class="text-decoration-none small text-muted">{{ $label }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endif
    </ol>
</nav>
