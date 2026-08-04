@extends('layouts.app')

@section('title', 'Tempat Sampah Asset Lagu')
@section('page-title', 'Tempat Sampah Asset Lagu')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Asset Lagu' => route('assets.index'), 'Tempat Sampah' => null]" />

    <x-page-header title="Tempat Sampah Asset Lagu" subtitle="Daftar asset lagu yang dihapus sementara. Pulihkan kapan saja atau hapus secara permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('assets.index')">
            Kembali ke Katalog Asset
        </x-action-button>
    </x-page-header>

    <x-table-card title="Data Asset Lagu Terhapus" subtitle="Klik Restore untuk mengembalikan asset ke katalog aktif.">
        @if($trashedAssets->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">Kode Asset</th>
                            <th style="white-space:nowrap;">Judul Lagu</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Genre</th>
                            <th style="white-space:nowrap;">Tgl Dihapus</th>
                            <th class="text-end" style="width:160px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedAssets as $asset)
                            <tr class="text-muted">
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-secondary border opacity-75">{{ $asset->asset_code }}</span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-decoration-line-through">{{ $asset->title }}</div>
                                    @if($asset->isrc)
                                        <small class="text-muted">{{ $asset->isrc }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small">{{ $asset->composer?->full_name ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge rounded-pill" style="background:#F5F5F5; color:#888; font-size:0.75rem;">
                                        {{ $asset->genre }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-danger">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ format_indonesian_date($asset->deleted_at, 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <form action="{{ route('assets.restore', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Asset">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger d-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px; padding:0;"
                                            title="Hapus Permanen"
                                            onclick="confirmForceDelete({{ $asset->id }}, '{{ addslashes($asset->title) }}')">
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
                    Halaman <span class="fw-semibold text-dark">{{ $trashedAssets->currentPage() }}</span>
                    dari <span class="fw-semibold text-dark">{{ $trashedAssets->lastPage() }}</span>
                </small>
                <div>{{ $trashedAssets->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tempat Sampah Kosong"
                message="Tidak ada asset lagu yang dihapus saat ini."
                icon="bi-trash3"
                actionLabel="Kembali ke Katalog Asset"
                :actionHref="route('assets.index')"
            />
        @endif
    </x-table-card>
</div>

<x-trash-force-delete-modal label="Asset Lagu" formIdVar="forceDeleteName" />
@endsection

@push('scripts')
<script>
function confirmForceDelete(id, title) {
    const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
    document.getElementById('forceDeleteName').textContent = title;
    document.getElementById('forceDeleteForm').action = '/assets/' + id + '/force';
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
