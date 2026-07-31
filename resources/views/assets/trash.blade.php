@extends('layouts.app')

@section('title', 'Tempat Sampah Asset Lagu')
@section('page-title', 'Asset Lagu Trash Bin')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Asset Lagu' => route('assets.index'), 'Tempat Sampah' => null]" />

    {{-- Page Header --}}
    <x-page-header title="Tempat Sampah Asset Lagu" subtitle="Daftar asset lagu yang dihapus. Anda dapat memulihkan atau menghapus permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('assets.index')">
            Kembali ke Katalog
        </x-action-button>
    </x-page-header>

    {{-- Trashed Assets Table --}}
    <x-table-card title="Data Asset Terhapus" subtitle="Klik Restore untuk mengembalikan asset ke katalog utama.">
        @if($trashedAssets->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">Kode Asset</th>
                            <th>Judul Lagu</th>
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
                                    <div class="fw-bold text-decoration-line-through">{{ $asset->title }}</div>
                                    @if($asset->isrc)
                                        <small class="text-muted">{{ $asset->isrc }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    {{ $asset->composer?->full_name ?? '-' }}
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
                                    <div class="d-inline-flex gap-1">
                                        {{-- Restore --}}
                                        <form action="{{ route('assets.restore', $asset->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Asset">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>

                                        {{-- Force Delete --}}
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger"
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

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <small class="text-muted">
                    Halaman {{ $trashedAssets->currentPage() }} dari {{ $trashedAssets->lastPage() }}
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

{{-- Force Delete Confirmation Modal --}}
<div class="modal fade" id="forceDeleteModal" tabindex="-1" aria-labelledby="forceDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="forceDeleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Hapus Permanen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-trash3-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-dark fw-medium">Aksi ini tidak dapat dibatalkan!</p>
                        <p class="mb-1 text-muted small">Data asset <strong id="forceDeleteAssetName" class="text-dark"></strong> akan dihapus secara permanen dari database.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="forceDeleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">
                        <i class="bi bi-trash3-fill me-1"></i> Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmForceDelete(id, title) {
        const modal = new bootstrap.Modal(document.getElementById('forceDeleteModal'));
        document.getElementById('forceDeleteAssetName').textContent = title;
        document.getElementById('forceDeleteForm').action = '/assets/' + id + '/force';
        modal.show();
    }

    @if(session('toast'))
        document.addEventListener('DOMContentLoaded', function () {
            showToast(
                "{{ session('toast.title') }}",
                "{{ session('toast.message') }}",
                "{{ session('toast.variant') }}"
            );
        });
    @endif
</script>
@endpush
