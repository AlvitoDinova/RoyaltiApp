@extends('layouts.app')

@section('title', 'Tempat Sampah Kontrak')
@section('page-title', 'Tempat Sampah Kontrak')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Kontrak' => route('contracts.index'), 'Tempat Sampah' => null]" />

    <x-page-header title="Tempat Sampah Kontrak" subtitle="Daftar kontrak yang dihapus sementara. Pulihkan kapan saja atau hapus secara permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('contracts.index')">
            Kembali ke Katalog Kontrak
        </x-action-button>
    </x-page-header>

    <x-table-card title="Data Kontrak Terhapus" subtitle="Klik Restore untuk mengembalikan kontrak ke katalog aktif.">
        @if($trashedContracts->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">No. Kontrak</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Judul Lagu</th>
                            <th style="white-space:nowrap;">Tipe</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th style="white-space:nowrap;">Tgl Dihapus</th>
                            <th class="text-end" style="width:160px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedContracts as $c)
                            <tr class="text-muted">
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-secondary border opacity-75">{{ $c->contract_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-decoration-line-through">{{ $c->composer?->full_name ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="small text-decoration-line-through">{{ $c->songAsset?->title ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge rounded-pill" style="background:#F5F5F5; color:#888; font-size:0.75rem;">
                                        {{ $c->contract_type }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <x-status-badge :status="$c->status" />
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-danger">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ format_indonesian_date($c->deleted_at, 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <form action="{{ route('contracts.restore', $c->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Kontrak">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger d-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px; padding:0;"
                                            title="Hapus Permanen"
                                            onclick="confirmForceDelete({{ $c->id }}, '{{ addslashes($c->contract_number) }}')">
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
                    Halaman <span class="fw-semibold text-dark">{{ $trashedContracts->currentPage() }}</span>
                    dari <span class="fw-semibold text-dark">{{ $trashedContracts->lastPage() }}</span>
                </small>
                <div>{{ $trashedContracts->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tempat Sampah Kosong"
                message="Tidak ada kontrak yang dihapus saat ini."
                icon="bi-trash3"
                actionLabel="Kembali ke Katalog Kontrak"
                :actionHref="route('contracts.index')"
            />
        @endif
    </x-table-card>
</div>

<x-trash-force-delete-modal label="Kontrak" formIdVar="forceDeleteName" />
@endsection

@push('scripts')
<script>
function confirmForceDelete(id, number) {
    const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
    document.getElementById('forceDeleteName').textContent = number;
    document.getElementById('forceDeleteForm').action = '/contracts/' + id + '/force';
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
