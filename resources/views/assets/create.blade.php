@extends('layouts.app')

@section('title', 'Tambah Asset Lagu Baru')
@section('page-title', 'Create Asset Lagu')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Asset Lagu' => route('assets.index'), 'Tambah Baru' => null]" />

    {{-- Page Header --}}
    <x-page-header title="Tambah Asset Lagu Baru" subtitle="Isi formulir untuk mendaftarkan karya musik baru ke dalam katalog sistem.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('assets.index')">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    {{-- Create Form --}}
    <form action="{{ route('assets.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            {{-- Left Column: Primary Sections --}}
            <div class="col-12 col-lg-8">

                {{-- Section 1: Song Information --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-music-note-beamed me-2" style="color: #1E4D3D;"></i> Informasi Lagu
                    </h6>
                    <div class="row g-3">
                        {{-- Auto-generated asset code (read-only display) --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kode Asset</label>
                            <input type="text" class="form-control bg-light" value="Auto-generated (AST-XXXXX)" readonly disabled>
                            <small class="text-muted">Kode asset akan digenerate otomatis oleh sistem.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Active"   {{ old('status', 'Active') == 'Active'   ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Judul Lagu <span class="text-danger">*</span></label>
                            <input type="text" name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                placeholder="Contoh: Cinta Tak Harus Memiliki"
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
                                    <option value="{{ $c->id }}" {{ old('composer_id') == $c->id ? 'selected' : '' }}>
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
                                    <option value="{{ $genre }}" {{ old('genre') === $genre ? 'selected' : '' }}>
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
                                value="{{ old('duration') }}"
                                placeholder="Contoh: 3:45"
                                maxlength="10"
                                required>
                            <small class="text-muted">Format: mm:ss (contoh: 3:45 atau 10:02)</small>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Rilis <span class="text-danger">*</span></label>
                            <input type="date" name="release_date"
                                class="form-control @error('release_date') is-invalid @enderror"
                                value="{{ old('release_date') }}"
                                required>
                            @error('release_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">ISRC Code <span class="text-muted small">(Opsional)</span></label>
                            <input type="text" name="isrc"
                                class="form-control @error('isrc') is-invalid @enderror"
                                value="{{ old('isrc') }}"
                                placeholder="Contoh: IDX012345678"
                                maxlength="20">
                            <small class="text-muted">International Standard Recording Code</small>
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
                        placeholder="Deskripsi lagu, latar belakang penciptaan, atau catatan internal...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right Column: Summary & Actions --}}
            <div class="col-12 col-lg-4">
                {{-- Asset Visual Indicator --}}
                <div class="card-custom mb-4 text-center py-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px; height:80px; background:var(--accent-lime-light);">
                        <i class="bi bi-music-note-beamed" style="font-size:2rem; color:#1E4D3D;"></i>
                    </div>
                    <p class="mb-0 fw-semibold text-dark small">Asset Lagu Baru</p>
                    <small class="text-muted">Kode akan di-generate otomatis oleh sistem</small>
                </div>

                {{-- Form Action Buttons --}}
                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Asset
                        </x-action-button>
                        <x-action-button variant="secondary" icon="bi-arrow-counterclockwise" type="reset">
                            Reset Form
                        </x-action-button>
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
