@extends('layouts.app')

@section('title', 'Tempat Sampah Composer')
@section('page-title', 'Composer Trash Bin')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="['Composer' => route('composers.index'), 'Tempat Sampah' => null]" />

    <!-- Page Header -->
    <x-page-header title="Tempat Sampah Composer" subtitle="Daftar composer yang dihapus secara soft-delete. Anda dapat memulihkan (restore) data kapan saja.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('composers.index')">
            Kembali ke Katalog Composer
        </x-action-button>
    </x-page-header>

    <!-- Trashed Composers Table Card -->
    <x-table-card title="Data Composer Terhapus" subtitle="Klik Restore untuk mengembalikan composer ke katalog utama.">
        @if($trashedComposers->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Foto</th>
                            <th>Kode</th>
                            <th>Nama Composer</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Tanggal Dihapus</th>
                            <th class="text-end" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedComposers as $c)
                            <tr>
                                <td>
                                    <img src="{{ $c->photo_url }}" alt="{{ $c->full_name }}" class="rounded-circle object-fit-cover border opacity-50" style="width: 40px; height: 40px;">
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $c->composer_code }}</span></td>
                                <td>
                                    <div class="fw-bold text-dark text-decoration-line-through">{{ $c->full_name }}</div>
                                    @if($c->stage_name)
                                        <small class="text-muted">{{ $c->stage_name }}</small>
                                    @endif
                                </td>
                                <td>{{ $c->phone }}</td>
                                <td>{{ $c->email ?? '-' }}</td>
                                <td><span class="small text-danger"><i class="bi bi-clock-history me-1"></i>{{ format_indonesian_date($c->deleted_at, 'd M Y H:i') }}</span></td>
                                <td class="text-end">
                                    <form action="{{ route('composers.restore', $c->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-accent-custom" title="Pulihkan Composer">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top px-2">
                <small class="text-muted">Halaman {{ $trashedComposers->currentPage() }} dari {{ $trashedComposers->lastPage() }}</small>
                <div>{{ $trashedComposers->links() }}</div>
            </div>
        @else
            <x-empty-state 
                title="Tempat Sampah Kosong" 
                message="Tidak ada data composer yang dihapus." 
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
        document.addEventListener("DOMContentLoaded", function() {
            showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
        });
    @endif
</script>
@endpush
