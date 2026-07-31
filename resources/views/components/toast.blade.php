<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="appToast" class="toast align-items-center border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 py-3 px-3">
                <i id="toastIcon" class="fs-5"></i>
                <div>
                    <div id="toastTitle" class="fw-bold small text-dark"></div>
                    <div id="toastMessage" class="small text-secondary"></div>
                </div>
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showToast(title, message, variant = 'success') {
        const toastElement = document.getElementById('appToast');
        const toastIcon = document.getElementById('toastIcon');
        const toastTitle = document.getElementById('toastTitle');
        const toastMessage = document.getElementById('toastMessage');

        if (!toastElement) return;

        toastTitle.textContent = title;
        toastMessage.textContent = message;

        // Reset classes
        toastElement.className = 'toast align-items-center border-0 shadow-lg rounded-4';
        
        if (variant === 'success') {
            toastElement.classList.add('bg-white', 'border-start', 'border-4', 'border-success');
            toastIcon.className = 'bi bi-check-circle-fill text-success';
        } else if (variant === 'warning') {
            toastElement.classList.add('bg-white', 'border-start', 'border-4', 'border-warning');
            toastIcon.className = 'bi bi-exclamation-triangle-fill text-warning';
        } else if (variant === 'danger' || variant === 'error') {
            toastElement.classList.add('bg-white', 'border-start', 'border-4', 'border-danger');
            toastIcon.className = 'bi bi-x-circle-fill text-danger';
        } else {
            toastElement.classList.add('bg-white', 'border-start', 'border-4', 'border-info');
            toastIcon.className = 'bi bi-info-circle-fill text-info';
        }

        const bsToast = new bootstrap.Toast(toastElement, { delay: 4000 });
        bsToast.show();
    }
</script>
@endpush
