@php
    $expiringContracts = \App\Models\Contract::where('status', 'Active')
        ->whereBetween('end_date', [now(), now()->addDays(30)])
        ->limit(3)->get();

    $overdueInvoices = \App\Models\Invoice::whereNotIn('status', ['Paid', 'Cancelled'])
        ->where('due_date', '<', now())
        ->limit(3)->get();

    $pendingRoyalties = \App\Models\Royalty::whereIn('status', ['Pending', 'Waiting Approval'])
        ->limit(3)->get();

    $recentComposers = \App\Models\Composer::latest()->limit(2)->get();

    $notifications = collect();

    foreach ($expiringContracts as $c) {
        $notifications->push([
            'type' => 'warning',
            'icon' => 'bi-exclamation-triangle',
            'title' => "Kontrak {$c->contract_number} segera berakhir",
            'time' => $c->end_date ? "Berakhir " . format_indonesian_date($c->end_date, 'd M Y') : 'Dalam 30 hari',
            'url' => route('contracts.show', $c->id),
        ]);
    }

    foreach ($overdueInvoices as $i) {
        $notifications->push([
            'type' => 'danger',
            'icon' => 'bi-receipt',
            'title' => "Invoice {$i->invoice_number} telah jatuh tempo",
            'time' => "Jatuh tempo: " . format_indonesian_date($i->due_date, 'd M Y'),
            'url' => route('invoices.show', $i->id),
        ]);
    }

    foreach ($pendingRoyalties as $r) {
        $notifications->push([
            'type' => 'info',
            'icon' => 'bi-cash-stack',
            'title' => "Royalti {$r->royalty_number} menantikan persetujuan",
            'time' => "Nominal: " . format_rupiah($r->royalty_amount),
            'url' => route('royalties.show', $r->id),
        ]);
    }

    foreach ($recentComposers as $comp) {
        $notifications->push([
            'type' => 'success',
            'icon' => 'bi-person-plus',
            'title' => "Composer baru: {$comp->full_name}",
            'time' => $comp->created_at ? $comp->created_at->diffForHumans() : 'Baru',
            'url' => route('composers.show', $comp->id),
        ]);
    }

    $notifications = $notifications->take(10);
    $isRead = session('notifications_read', false);
    $unreadCount = $isRead ? 0 : $notifications->count();
@endphp

<div {{ $attributes->merge(['class' => 'dropdown position-relative']) }}>
    <button class="btn btn-secondary-custom rounded-circle p-0 position-relative d-flex align-items-center justify-content-center dropdown-toggle" 
            type="button" 
            id="notificationDropdown"
            data-bs-toggle="dropdown" 
            aria-expanded="false" 
            style="width: 40px; height: 40px;"
            title="Notifikasi">
        <i class="bi bi-bell-fill fs-6 text-secondary"></i>
        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" id="notificationBadge">
                <span class="visually-hidden">Notifikasi Baru</span>
            </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-2" aria-labelledby="notificationDropdown" style="width: 340px; z-index: 1050;">
        <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light rounded-top-4">
            <div class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-bell text-success" style="color: #1E4D3D !important;"></i> Notifikasi
                <span class="badge rounded-pill bg-success text-white" id="notificationBadgeCount" style="background-color: #1E4D3D !important; font-size: 0.7rem;">
                    {{ $unreadCount }} Baru
                </span>
            </div>
            <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-muted" style="font-size: 0.75rem;" onclick="markNotificationsAsRead()">
                Tandai dibaca
            </button>
        </div>
        <div class="list-group list-group-flush" style="max-height: 320px; overflow-y: auto;">
            @forelse($notifications as $n)
                @php
                    $bgSubtle = match($n['type']) {
                        'danger'  => 'bg-danger-subtle text-danger',
                        'warning' => 'bg-warning-subtle text-warning',
                        'info'    => 'bg-info-subtle text-info',
                        default   => 'bg-success-subtle text-success',
                    };
                @endphp
                <a href="{{ $n['url'] }}" class="list-group-item list-group-item-action p-3 border-bottom">
                    <div class="d-flex align-items-start gap-2">
                        <div class="rounded-circle p-2 {{ $bgSubtle }} flex-shrink-0" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi {{ $n['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small fw-semibold text-dark mb-1">{{ $n['title'] }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $n['time'] }}</div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-4 text-center text-muted small">
                    <i class="bi bi-bell-slash d-block fs-4 mb-1"></i>
                    Tidak ada notifikasi baru saat ini.
                </div>
            @endforelse
        </div>
        <div class="p-2 border-top text-center bg-light rounded-bottom-4">
            <a href="{{ route('activity-logs.index') }}" class="small fw-semibold text-decoration-none" style="color: #1E4D3D;">
                Lihat Semua Aktivitas &amp; Log
            </a>
        </div>
    </div>
</div>

<script>
function markNotificationsAsRead() {
    fetch("{{ route('notifications.mark-read') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        }
    }).then(r => r.json()).then(data => {
        const badge = document.getElementById('notificationBadge');
        if (badge) badge.style.display = 'none';
        const badgeCount = document.getElementById('notificationBadgeCount');
        if (badgeCount) badgeCount.textContent = '0 Baru';
        if (typeof showToast === 'function') {
            showToast('Notifikasi', 'Semua notifikasi telah ditandai dibaca.', 'info');
        }
    });
}
</script>
