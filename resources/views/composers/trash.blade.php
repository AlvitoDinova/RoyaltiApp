@extends('layouts.app')

@section('title', 'Tempat Sampah Composer')
@section('page-title', 'Tempat Sampah Composer')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Composer' => route('composers.index'), 'Tempat Sampah' => null]" />

    <x-page-header title="Tempat Sampah Composer" subtitle="Daftar composer yang dihapus sementara. Pulihkan kapan saja atau hapus secara permanen.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('composers.index')">
            Kembali ke Katalog Composer
        </x-action-button>
    </x-page-header>

    <x-table-card title="Data Composer Terhapus" subtitle="Klik Restore untuk mengembalikan composer ke katalog aktif.">
        @if($trashedComposers->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="width:56px; white-space:nowrap;">Foto</th>
                            <th style="white-space:nowrap;">Kode</th>
                            <th style="white-space:nowrap;">Nama Composer</th>
                            <th style="white-space:nowrap;">Telepon</th>
                            <th style="white-space:nowrap;">Email</th>
                            <th style="white-space:nowrap;">Tgl Dihapus</th>
                            <th class="text-end" style="width:160px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedComposers as $c)
                            <tr class="text-muted">
                                <td>
                                    <img src="{{ $c->photo_url }}" alt="{{ $c->full_name }}"
                                         class="rounded-circle object-fit-cover border opacity-50"
                                         style="width:40px; height:40px;">
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-secondary border opacity-75">{{ $c->composer_code }}</span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-decoration-line-through">{{ $c->full_name }}</div>
                                    @if($c->stage_name)
                                        <small class="text-muted">{{ $c->stage_name }}</small>
                                    @endif
                                </td>
                                <td class="small">{{ $c->phone ?? '-' }}</td>
                                <td class="small">{{ $c->email ?? '-' }}</td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-danger">
                                        <i class="bi bi-clock-history me-1"></i>
                                        {{ format_indonesian_date($c->deleted_at, 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <form action="{{ route('composers.restore', $c->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Composer">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <small class="text-muted">
                    Halaman <span class="fw-semibold text-dark">{{ $trashedComposers->currentPage() }}</span>
                    dari <span class="fw-semibold text-dark">{{ $trashedComposers->lastPage() }}</span>
                </small>
                <div>{{ $trashedComposers->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tempat Sampah Kosong"
                message="Tidak ada composer yang dihapus saat ini."
                icon="bi-trash3"
                actionLabel="Kembali ke Katalog Composer"
                :actionHref="route('composers.index')"
            />
        @endif
    </x-table-card>
</div>
@endsection

@push('scripts')
<script>
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush

