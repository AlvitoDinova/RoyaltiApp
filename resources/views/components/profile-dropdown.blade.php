<div {{ $attributes->merge(['class' => 'dropdown position-relative']) }}>
    <button class="btn btn-secondary-custom rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" 
            type="button" 
            id="profileDropdown"
            data-bs-toggle="dropdown" 
            aria-expanded="false">
        <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background-color: #1E4D3D;">
            <i class="bi bi-person-fill small"></i>
        </div>
        <span class="small fw-semibold text-dark d-none d-sm-inline">
            {{ Auth::user()->name ?? 'User' }}
        </span>
        <span class="badge {{ Auth::user()?->isAdmin() ? 'bg-success text-white' : 'bg-light text-dark border' }} ms-1" style="font-size:0.65rem;">
            {{ strtoupper(Auth::user()->role ?? 'USER') }}
        </span>
        <i class="bi bi-chevron-down small text-muted ms-1"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" aria-labelledby="profileDropdown" style="width: 240px; z-index: 1050;">
        <li class="px-3 py-2 border-bottom mb-1">
            <div class="fw-bold text-dark small">{{ Auth::user()->name ?? 'User' }}</div>
            <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email ?? '' }}</div>
            <div class="mt-1">
                <span class="badge {{ Auth::user()?->isAdmin() ? 'bg-success text-white' : 'bg-light text-dark border' }}" style="font-size:0.65rem;">
                    Role: {{ strtoupper(Auth::user()->role ?? 'USER') }}
                </span>
            </div>
        </li>
        @if(Auth::user()?->isAdmin())
        <li>
            <a class="dropdown-item dropdown-menu-item d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark text-decoration-none small" 
               href="{{ route('users.index') }}">
                <i class="bi bi-people text-primary"></i> User Management
            </a>
        </li>
        @endif
        <li><hr class="dropdown-divider my-1"></li>
        <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="dropdown-item d-flex align-items-center text-danger px-3 py-2 rounded-3 small" type="submit">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout / Keluar
                </button>
            </form>
        </li>
    </ul>
</div>
