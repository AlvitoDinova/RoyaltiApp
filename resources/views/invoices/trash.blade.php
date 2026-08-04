@extends('layouts.app')

@section('title', 'Tempat Sampah Invoice')
@section('page-title', 'Tempat Sampah Invoice')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Invoice' => route('invoices.index'), 'Tempat Sampah' => null]" />

    <x-page-header title="Tempat Sampah Invoice" subtitle="Daftar invoice yang dihapus sementara. Pulihkan kapan saja atau hapus secara permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('invoices.index')">
            Kembali ke Daftar Invoice
        </x-action-button>
    </x-page-header>

    <x-table-card title="Data Invoice Terhapus" subtitle="Klik Restore untuk mengembalikan invoice ke daftar aktif.">
        @if($trashedInvoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">No. Invoice</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">No. Kontrak</th>
                            <th style="white-space:nowrap;" class="text-end">Grand Total</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th style="white-space:nowrap;">Tgl Dihapus</th>
                            <th class="text-end" style="width:160px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedInvoices as $inv)
                            <tr class="text-muted">
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-secondary border opacity-75">{{ $inv->invoice_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-decoration-line-through">{{ $inv->composer?->full_name ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small">{{ $inv->contract?->contract_number ?? '-' }}</div>
                                </td>
                                <td class="text-end" style="white-space:nowrap;">
                                    <span class="small fw-semibold">{{ format_rupiah($inv->grand_total) }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    @php
                                        $stBadge = match($inv->status) {
                                            'Paid'      => 'bg-success text-white',
                                            'Unpaid'    => 'bg-warning text-dark',
                                            'Cancelled' => 'bg-danger text-white',
                                            default     => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $stBadge }} px-2 py-1 opacity-75" style="font-size:0.75rem;">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-danger">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ format_indonesian_date($inv->deleted_at, 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <form action="{{ route('invoices.restore', $inv->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Invoice">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger d-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px; padding:0;"
                                            title="Hapus Permanen"
                                            onclick="confirmForceDelete({{ $inv->id }}, '{{ addslashes($inv->invoice_number) }}')">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <small class="text-muted">
                    Halaman <span class="fw-semibold text-dark">{{ $trashedInvoices->currentPage() }}</span>
                    dari <span class="fw-semibold text-dark">{{ $trashedInvoices->lastPage() }}</span>
                </small>
                <div>{{ $trashedInvoices->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tempat Sampah Kosong"
                message="Tidak ada invoice yang dihapus saat ini."
                icon="bi-trash3"
                actionLabel="Kembali ke Daftar Invoice"
                :actionHref="route('invoices.index')"
            />
        @endif
    </x-table-card>
</div>

<x-trash-force-delete-modal label="Invoice" formIdVar="forceDeleteName" />
@endsection

@push('scripts')
<script>
function confirmForceDelete(id, number) {
    const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
    document.getElementById('forceDeleteName').textContent = number;
    document.getElementById('forceDeleteForm').action = '/invoices/' + id + '/force';
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
