@props([
    'placeholder' => 'Cari data...',
    'name' => 'search',
    'value' => '',
])

<div {{ $attributes->merge(['class' => 'search-box-wrapper position-relative']) }}>
    <i class="bi bi-search search-icon"></i>
    <input type="text" 
           id="globalSearchInput" 
           name="{{ $name }}" 
           class="form-control form-control-sm search-box-input" 
           placeholder="{{ $placeholder }}" 
           value="{{ $value }}" 
           autocomplete="off">

    <!-- Search Helper Dropdown Popup -->
    <div id="searchHelperDropdown" class="search-helper-dropdown shadow-lg rounded-4 p-3 bg-white position-absolute top-100 start-0 mt-2 d-none" style="width: 280px; z-index: 1060;">
        <div class="d-flex align-items-center gap-2 mb-2 text-success" style="color: #1E4D3D !important;">
            <i class="bi bi-info-circle-fill fs-6"></i>
            <span class="fw-bold small">Simulasi Pencarian UI</span>
        </div>
        <p class="small text-secondary mb-2" style="font-size: 0.8rem; line-height: 1.35;">
            Fitur pencarian global akan tersedia pada <strong>Sprint 6</strong>.
        </p>
        <div class="badge bg-light text-muted border w-100 text-center py-1 fw-normal" style="font-size: 0.725rem;">
            Hanya interaksi UI (Tanpa Backend)
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("globalSearchInput");
        const searchDropdown = document.getElementById("searchHelperDropdown");

        if (searchInput && searchDropdown) {
            searchInput.addEventListener("input", function() {
                if (this.value.trim().length > 0) {
                    searchDropdown.classList.remove("d-none");
                } else {
                    searchDropdown.classList.add("d-none");
                }
            });

            document.addEventListener("click", function(e) {
                if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                    searchDropdown.classList.add("d-none");
                }
            });
        }
    });
</script>
@endpush
