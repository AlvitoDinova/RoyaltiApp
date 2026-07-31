@extends('layouts.app')

@section('title', 'Tambah Composer Baru')
@section('page-title', 'Create Composer')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="['Composer' => route('composers.index'), 'Tambah Baru' => null]" />

    <!-- Page Header -->
    <x-page-header title="Tambah Composer Baru" subtitle="Isi formulir untuk menambahkan pencipta lagu baru ke katalog sistem.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('composers.index')">
            Batal & Kembali
        </x-action-button>
    </x-page-header>

    <!-- Create Composer Form -->
    <form action="{{ route('composers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Primary Sections -->
            <div class="col-12 col-lg-8">
                <!-- Section 1: Basic Information -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-person-vcard text-success me-2" style="color: #1E4D3D !important;"></i> Basic Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Lengkap Composer <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}" placeholder="Contoh: Ahmad Dhani Prasetyo" required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nama Panggung / Alias</label>
                            <input type="text" name="stage_name" class="form-control @error('stage_name') is-invalid @enderror" value="{{ old('stage_name') }}" placeholder="Contoh: Ahmad Dhani">
                            @error('stage_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status Keaktifan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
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
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Contoh: composer@royalti.app">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kota</label>
                            <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', 'Jakarta') }}" placeholder="Contoh: Jakarta">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Negara <span class="text-danger">*</span></label>
                            <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', 'Indonesia') }}" required>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Alamat Lengkap</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Alamat domisili atau studio...">{{ old('address') }}</textarea>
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
                            <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name') }}" placeholder="Contoh: BCA / Mandiri">
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nomor Rekening</label>
                            <input type="text" name="bank_account_number" class="form-control @error('bank_account_number') is-invalid @enderror" value="{{ old('bank_account_number') }}" placeholder="Contoh: 1234567890">
                            @error('bank_account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nama Pemilik Rekening</label>
                            <input type="text" name="bank_account_holder" class="form-control @error('bank_account_holder') is-invalid @enderror" value="{{ old('bank_account_holder') }}" placeholder="Contoh: A. Dhani P.">
                            @error('bank_account_holder')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Photo Upload & Notes -->
            <div class="col-12 col-lg-4">
                <!-- Photo Upload Box -->
                <div class="card-custom mb-4 text-center">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 text-start">
                        <i class="bi bi-camera text-success me-2" style="color: #1E4D3D !important;"></i> Composer Photo
                    </h6>
                    <div class="mb-3">
                        <img id="photoPreview" src="https://ui-avatars.com/api/?name=New+Composer&background=1E4D3D&color=FFFFFF" alt="Preview" class="rounded-circle object-fit-cover border shadow-sm mb-3" style="width: 120px; height: 120px;">
                    </div>
                    <input type="file" name="photo" id="photoInput" class="form-control form-control-sm @error('photo') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Maksimal 2MB (JPG, PNG, WEBP)</small>
                    @error('photo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Notes Box -->
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-journal-text text-success me-2" style="color: #1E4D3D !important;"></i> Catatan Tambahan
                    </h6>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Catatan internal atau riwayat lisensi...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Action Buttons Card -->
                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Composer
                        </x-action-button>
                        <x-action-button variant="secondary" icon="bi-arrow-counterclockwise" type="reset">
                            Reset Form
                        </x-action-button>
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
