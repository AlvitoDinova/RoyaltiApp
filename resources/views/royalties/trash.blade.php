@extends('layouts.app')

@section('title', 'Tempat Sampah Royalti')
@section('page-title', 'Tempat Sampah Royalti')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Royalti' => route('royalties.index'), 'Tempat Sampah' => null]" />

    <x-page-header title="Tempat Sampah Royalti" subtitle="Daftar royalti yang dihapus sementara. Pulihkan kapan saja atau hapus secara permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('royalties.index')">
            Kembali ke Daftar Royalti
        </x-action-button>
    </x-page-header>

    <x-table-card title="Data Royalti Terhapus" subtitle="Klik Restore untuk mengembalikan royalti ke daftar aktif.">
        @if($trashedRoyalties->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">Royalty ID</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Asset Lagu</th>
                            <th style="white-space:nowrap;" class="text-end">Nominal</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th style="white-space:nowrap;">Tgl Dihapus</th>
                            <th class="text-end" style="width:160px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedRoyalties as $r)
                            <tr class="text-muted">
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-secondary border opacity-75">{{ $r->royalty_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-decoration-line-through">{{ $r->composer?->full_name ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-decoration-line-through">{{ $r->songAsset?->title ?? '-' }}</div>
                                </td>
                                <td class="text-end" style="white-space:nowrap;">
                                    <span class="small fw-semibold">{{ format_rupiah($r->royalty_amount) }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    @php
                                        $stBadge = match($r->status) {
                                            'Paid'             => 'bg-success text-white',
                                            'Pending'          => 'bg-warning text-dark',
                                            'Waiting Approval' => 'bg-info text-white',
                                            'Cancelled'        => 'bg-danger text-white',
                                            default            => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $stBadge }} px-2 py-1 opacity-75" style="font-size:0.75rem;">
                                        {{ $r->status }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-danger">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ format_indonesian_date($r->deleted_at, 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <form action="{{ route('royalties.restore', $r->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Royalti">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger d-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px; padding:0;"
                                            title="Hapus Permanen"
                                            onclick="confirmForceDelete({{ $r->id }}, '{{ addslashes($r->royalty_number) }}')">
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
                    Halaman <span class="fw-semibold text-dark">{{ $trashedRoyalties->currentPage() }}</span>
                    dari <span class="fw-semibold text-dark">{{ $trashedRoyalties->lastPage() }}</span>
                </small>
                <div>{{ $trashedRoyalties->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tempat Sampah Kosong"
                message="Tidak ada royalti yang dihapus saat ini."
                icon="bi-trash3"
                actionLabel="Kembali ke Daftar Royalti"
                :actionHref="route('royalties.index')"
            />
        @endif
    </x-table-card>
</div>

<x-trash-force-delete-modal label="Royalti" formIdVar="forceDeleteName" />
@endsection

@push('scripts')
<script>
function confirmForceDelete(id, number) {
    const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
    document.getElementById('forceDeleteName').textContent = number;
    document.getElementById('forceDeleteForm').action = '/royalties/' + id + '/force';
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
