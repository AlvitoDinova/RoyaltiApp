@extends('layouts.app')

@section('title', 'Edit Asset Lagu')
@section('page-title', 'Edit Asset Lagu')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Asset Lagu' => route('assets.index'), 'Edit: ' . $asset->asset_code => null]" />

    {{-- Page Header --}}
    <x-page-header title="Edit Asset Lagu" subtitle="Perbarui informasi karya musik yang sudah ada dalam sistem.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('assets.index')">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    {{-- Edit Form --}}
    <form action="{{ route('assets.update', $asset->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Left Column --}}
            <div class="col-12 col-lg-8">

                {{-- Section 1: Song Information --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-music-note-beamed me-2" style="color: #1E4D3D;"></i> Informasi Lagu
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kode Asset</label>
                            <input type="text" class="form-control bg-light fw-bold" value="{{ $asset->asset_code }}" readonly disabled>
                            <small class="text-muted">Kode asset tidak dapat diubah.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Active"   {{ old('status', $asset->status) == 'Active'   ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $asset->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Judul Lagu <span class="text-danger">*</span></label>
                            <input type="text" name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $asset->title) }}"
                                placeholder="Judul lagu..."
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Composer <span class="text-danger">*</span></label>
                            <select name="composer_id" class="form-select @error('composer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer --</option>
                                @foreach($composers as $c)
                                    <option value="{{ $c->id }}" {{ old('composer_id', $asset->composer_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->full_name }}{{ $c->stage_name ? ' – ' . $c->stage_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('composer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Genre <span class="text-danger">*</span></label>
                            <select name="genre" class="form-select @error('genre') is-invalid @enderror" required>
                                <option value="">-- Pilih Genre --</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre }}" {{ old('genre', $asset->genre) === $genre ? 'selected' : '' }}>
                                        {{ $genre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Durasi <span class="text-danger">*</span></label>
                            <input type="text" name="duration"
                                class="form-control @error('duration') is-invalid @enderror"
                                value="{{ old('duration', $asset->duration) }}"
                                placeholder="Contoh: 3:45"
                                maxlength="10"
                                required>
                            <small class="text-muted">Format: mm:ss</small>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Rilis <span class="text-danger">*</span></label>
                            <input type="date" name="release_date"
                                class="form-control @error('release_date') is-invalid @enderror"
                                value="{{ old('release_date', $asset->release_date?->format('Y-m-d')) }}"
                                required>
                            @error('release_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">ISRC Code <span class="text-muted small">(Opsional)</span></label>
                            <input type="text" name="isrc"
                                class="form-control @error('isrc') is-invalid @enderror"
                                value="{{ old('isrc', $asset->isrc) }}"
                                placeholder="Contoh: IDX012345678"
                                maxlength="20">
                            @error('isrc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Description --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-journal-text me-2" style="color: #1E4D3D;"></i> Keterangan Tambahan
                    </h6>
                    <textarea name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Deskripsi lagu, latar belakang penciptaan, atau catatan internal...">{{ old('description', $asset->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right Column: Asset Info + Actions --}}
            <div class="col-12 col-lg-4">
                {{-- Asset Identifier Card --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-info-circle me-2" style="color: #1E4D3D;"></i> Informasi Asset
                    </h6>
                    <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem;">
                        <tr>
                            <td class="text-muted pe-2" style="width:40%">Kode</td>
                            <td class="fw-bold text-dark">{{ $asset->asset_code }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat</td>
                            <td class="text-dark">{{ format_indonesian_date($asset->created_at, 'd M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diperbarui</td>
                            <td class="text-dark">{{ format_indonesian_date($asset->updated_at, 'd M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td><x-status-badge :status="$asset->status" /></td>
                        </tr>
                    </table>
                </div>

                {{-- Form Action Buttons --}}
                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Perubahan
                        </x-action-button>
                        <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-secondary-custom text-center">
                            <i class="bi bi-eye me-1"></i> Lihat Detail
                        </a>
                        <a href="{{ route('assets.index') }}" class="btn btn-outline-custom text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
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
