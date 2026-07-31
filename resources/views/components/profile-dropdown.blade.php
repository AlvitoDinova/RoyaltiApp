<div {{ $attributes->merge(['class' => 'dropdown position-relative']) }}>
    <button class="btn btn-secondary-custom rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" 
            type="button" 
            id="profileDropdown"
            data-bs-toggle="dropdown" 
            aria-expanded="false">
        <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background-color: #1E4D3D;">
            <i class="bi bi-person-fill small"></i>
        </div>
        <span class="small fw-semibold text-dark d-none d-sm-inline">Admin User</span>
        <i class="bi bi-chevron-down small text-muted ms-1"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" aria-labelledby="profileDropdown" style="width: 230px; z-index: 1050;">
        <li class="px-3 py-2 border-bottom mb-1">
            <div class="fw-bold text-dark small">Administrator</div>
            <div class="text-muted" style="font-size: 0.75rem;">admin@royalti.app</div>
        </li>
        <li>
            <a class="dropdown-item dropdown-menu-item d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark text-decoration-none small" 
               href="javascript:void(0)" 
               onclick="showToast('My Profile', 'Fitur profil pengguna akan tersedia pada Sprint mendatang.', 'info')">
                <i class="bi bi-person text-secondary"></i> My Profile
            </a>
        </li>
        <li>
            <a class="dropdown-item dropdown-menu-item d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark text-decoration-none small" 
               href="javascript:void(0)" 
               onclick="showToast('Settings', 'Pengaturan sistem akan tersedia pada Sprint mendatang.', 'info')">
                <i class="bi bi-gear text-secondary"></i> Settings
            </a>
        </li>
        <li>
            <a class="dropdown-item dropdown-menu-item d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark text-decoration-none small" 
               href="javascript:void(0)" 
               onclick="showToast('Help Center', 'Pusat bantuan & dokumentasi API Royalti App.', 'info')">
                <i class="bi bi-question-circle text-secondary"></i> Help Center
            </a>
        </li>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
            <button class="dropdown-item d-flex align-items-center justify-content-between px-3 py-2 rounded-3 text-muted small" 
                    type="button" 
                    disabled>
                <span><i class="bi bi-box-arrow-right me-2"></i> Logout</span>
                <span class="badge bg-light text-muted border">Coming Soon</span>
            </button>
        </li>
    </ul>
</div>
