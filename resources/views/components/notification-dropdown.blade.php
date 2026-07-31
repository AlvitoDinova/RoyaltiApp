<div {{ $attributes->merge(['class' => 'dropdown position-relative']) }}>
    <button class="btn btn-secondary-custom rounded-circle p-0 position-relative d-flex align-items-center justify-content-center dropdown-toggle" 
            type="button" 
            id="notificationDropdown"
            data-bs-toggle="dropdown" 
            aria-expanded="false" 
            style="width: 40px; height: 40px;"
            title="Notifikasi">
        <i class="bi bi-bell-fill fs-6 text-secondary"></i>
        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
            <span class="visually-hidden">Notifikasi Baru</span>
        </span>
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-2" aria-labelledby="notificationDropdown" style="width: 320px; z-index: 1050;">
        <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light rounded-top-4">
            <div class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-bell text-success" style="color: #1E4D3D !important;"></i> Notifikasi
                <span class="badge rounded-pill bg-success text-white" style="background-color: #1E4D3D !important; font-size: 0.7rem;">3 Baru</span>
            </div>
            <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-muted" style="font-size: 0.75rem;" onclick="showToast('Notifikasi', 'Semua notifikasi telah ditandai dibaca.', 'info')">
                Tandai dibaca
            </button>
        </div>
        <div class="list-group list-group-flush" style="max-height: 280px; overflow-y: auto;">
            <a href="javascript:void(0)" class="list-group-item list-group-item-action p-3 border-bottom" onclick="showToast('Invoice INV-2026-001', 'Detail invoice dapat dilihat pada modul Invoice.', 'info')">
                <div class="d-flex align-items-start gap-2">
                    <div class="rounded-circle p-2 bg-success-subtle text-success flex-shrink-0" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold text-dark mb-1">Invoice INV-2026-001 telah diterbitkan</div>
                        <div class="text-muted" style="font-size: 0.75rem;">10 menit yang lalu</div>
                    </div>
                </div>
            </a>
            <a href="javascript:void(0)" class="list-group-item list-group-item-action p-3 border-bottom" onclick="showToast('Pembayaran Royalti', 'Pencairan royalti Spotify telah diproses.', 'success')">
                <div class="d-flex align-items-start gap-2">
                    <div class="rounded-circle p-2 bg-primary-subtle text-primary flex-shrink-0" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold text-dark mb-1">Pembayaran royalti Spotify diproses</div>
                        <div class="text-muted" style="font-size: 0.75rem;">1 jam yang lalu</div>
                    </div>
                </div>
            </a>
            <a href="javascript:void(0)" class="list-group-item list-group-item-action p-3" onclick="showToast('Peringatan Kontrak', 'Kontrak CTR-2026-003 akan berakhir dalam 30 hari.', 'warning')">
                <div class="d-flex align-items-start gap-2">
                    <div class="rounded-circle p-2 bg-warning-subtle text-warning flex-shrink-0" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold text-dark mb-1">Kontrak CTR-2026-003 segera berakhir</div>
                        <div class="text-muted" style="font-size: 0.75rem;">1 hari yang lalu</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="p-2 border-top text-center bg-light rounded-bottom-4">
            <a href="javascript:void(0)" class="small fw-semibold text-decoration-none" style="color: #1E4D3D;" onclick="showToast('Notifikasi', 'Fitur pusat notifikasi lengkap akan tersedia pada Sprint mendatang.', 'info')">
                Lihat Semua Notifikasi
            </a>
        </div>
    </div>
</div>
