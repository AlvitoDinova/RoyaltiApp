{{--
    Shared Trash Force Delete Modal Component
    Usage: <x-trash-force-delete-modal :label="'Kontrak'" :itemIdVar="'forceDeleteItemId'" />
    Props:
        label      – "Kontrak" | "Asset Lagu" | "Composer" | "Invoice"
        formIdVar  – JS variable/id for the delete name span (default: forceDeleteName)
--}}
@props([
    'label'     => 'Item',
    'formIdVar' => 'forceDeleteName',
])

<div class="modal fade" id="forceDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Hapus Permanen {{ $label }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-trash3-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-dark fw-medium">Aksi ini tidak dapat dibatalkan!</p>
                        <p class="mb-0 text-muted small">
                            {{ $label }} <strong id="{{ $formIdVar }}" class="text-dark"></strong>
                            akan dihapus permanen dari database.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="forceDeleteForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">
                        <i class="bi bi-trash3-fill me-1"></i> Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
