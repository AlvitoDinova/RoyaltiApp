@extends('layouts.app')

@section('title', 'Edit Composer - ' . $composer->full_name)
@section('page-title', 'Edit Composer')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="['Composer' => route('composers.index'), $composer->composer_code => route('composers.show', $composer->id), 'Edit' => null]" />

    <!-- Page Header -->
    <x-page-header :title="'Edit Composer: ' . $composer->full_name" :subtitle="'Perbarui informasi profile, kontak, dan rekening bank ' . $composer->composer_code">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('composers.index')">
            Batal & Kembali
        </x-action-button>
    </x-page-header>

    <!-- Edit Composer Form -->
    <form action="{{ route('composers.update', $composer->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Primary Form Sections -->
            <div class="col-12 col-lg-8">
                <!-- Section 1: Basic Information -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-person-vcard text-success me-2" style="color: #1E4D3D !important;"></i> Basic Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kode Composer (Auto)</label>
                            <input type="text" class="form-control bg-light fw-bold" value="{{ $composer->composer_code }}" readonly>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status Keaktifan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Active" {{ old('status', $composer->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $composer->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Lengkap Composer <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $composer->full_name) }}" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Panggung / Alias</label>
                            <input type="text" name="stage_name" class="form-control @error('stage_name') is-invalid @enderror" value="{{ old('stage_name', $composer->stage_name) }}">
                            @error('stage_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Contact Information -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-telephone text-success me-2" style="color: #1E4D3D !important;"></i> Contact Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $composer->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $composer->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kota</label>
                            <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $composer->city) }}">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Negara <span class="text-danger">*</span></label>
                            <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $composer->country) }}" required>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Alamat Lengkap</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $composer->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: Bank Information -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-bank text-success me-2" style="color: #1E4D3D !important;"></i> Bank Account Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $composer->bank_name) }}">
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nomor Rekening</label>
                            <input type="text" name="bank_account_number" class="form-control @error('bank_account_number') is-invalid @enderror" value="{{ old('bank_account_number', $composer->bank_account_number) }}">
                            @error('bank_account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nama Pemilik Rekening</label>
                            <input type="text" name="bank_account_holder" class="form-control @error('bank_account_holder') is-invalid @enderror" value="{{ old('bank_account_holder', $composer->bank_account_holder) }}">
                            @error('bank_account_holder')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Photo Upload & Actions -->
            <div class="col-12 col-lg-4">
                <!-- Photo Upload Box -->
                <div class="card-custom mb-4 text-center">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 text-start">
                        <i class="bi bi-camera text-success me-2" style="color: #1E4D3D !important;"></i> Composer Photo
                    </h6>
                    <div class="mb-3">
                        <img id="photoPreview" src="{{ $composer->photo_url }}" alt="{{ $composer->full_name }}" class="rounded-circle object-fit-cover border shadow-sm mb-3" style="width: 120px; height: 120px;">
                    </div>
                    <input type="file" name="photo" id="photoInput" class="form-control form-control-sm @error('photo') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Biarkan kosong jika tidak ingin mengubah foto</small>
                    @error('photo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Notes Box -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-journal-text text-success me-2" style="color: #1E4D3D !important;"></i> Catatan Tambahan
                    </h6>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="4">{{ old('notes', $composer->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Action Buttons Card -->
                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Perubahan
                        </x-action-button>
                        <a href="{{ route('composers.show', $composer->id) }}" class="btn btn-secondary-custom text-center">
                            <i class="bi bi-eye me-1"></i> Lihat Profile
                        </a>
                        <a href="{{ route('composers.index') }}" class="btn btn-outline-custom text-center">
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
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('photoPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
