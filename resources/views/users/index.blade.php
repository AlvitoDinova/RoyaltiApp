@extends('layouts.app')

@section('title', 'Pengelolaan Pengguna')
@section('page-title', 'User Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['User Management' => null]" />

    {{-- Page Header --}}
    <x-page-header title="Pengelolaan Pengguna (User Management)" subtitle="Kelola akun pengguna, wewenang role (Admin/User), dan status akses aplikasi.">
        <x-action-button variant="primary" icon="bi-person-plus-fill" :href="route('users.create')">
            Tambah User Baru
        </x-action-button>
    </x-page-header>

    {{-- User List Card --}}
    <x-table-card title="Daftar Pengguna Sistem" subtitle="Kelola akun Administrator dan User Operasional Royalti App.">

        {{-- Filter & Search --}}
        <div class="mb-3">
            <form method="GET" action="{{ route('users.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-5">
                        <div class="search-box-wrapper">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" name="search" class="form-control search-box-input"
                                placeholder="Cari nama, email..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="role" class="form-select" style="height:40px;" onchange="this.form.submit()">
                            <option value="">-- Semua Role --</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="status" class="form-select" style="height:40px;" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-1">
                        @if(request()->hasAny(['search','role','status']))
                            <a href="{{ route('users.index') }}" class="btn btn-light border text-danger w-100" style="height:40px;">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap; width:50px;">No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th style="white-space:nowrap;">Role</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th style="white-space:nowrap;">Tgl Dibuat</th>
                            <th class="text-end" style="width:120px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $u)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span class="text-muted small">{{ $users->firstItem() + $index }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $u->name }}</div>
                                    @if(Auth::id() === $u->id)
                                        <small class="badge bg-success-subtle text-success border border-success" style="font-size:0.65rem;">Akun Anda</small>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $u->email }}
                                </td>
                                <td style="white-space:nowrap;">
                                    @if($u->isAdmin())
                                        <span class="badge bg-success text-white px-2 py-1"><i class="bi bi-shield-lock-fill me-1"></i> Admin</span>
                                    @else
                                        <span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-person me-1"></i> User</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <x-status-badge :status="$u->status" />
                                </td>
                                <td style="white-space:nowrap;" class="small text-muted">
                                    {{ format_indonesian_date($u->created_at, 'd M Y') }}
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-light border text-primary" title="Edit User">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if(Auth::id() !== $u->id)
                                            <button type="button" class="btn btn-sm btn-light border text-danger" title="Hapus User"
                                                    onclick="confirmDeleteUser({{ $u->id }}, '{{ addslashes($u->name) }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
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
                    Menampilkan <span class="fw-semibold text-dark">{{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}</span>
                    dari <span class="fw-semibold text-dark">{{ $users->total() }}</span> pengguna
                </small>
                <div>{{ $users->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Tidak Ada Data Pengguna"
                message="Belum ada data pengguna yang sesuai dengan pencarian Anda."
                icon="bi-people"
            />
        @endif
    </x-table-card>
</div>

{{-- Delete User Modal --}}
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Hapus Akun Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-1 text-dark">Yakin ingin menghapus akun pengguna ini secara permanen?</p>
                <small class="text-danger fw-semibold" id="deleteUserName"></small>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="deleteUserForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Hapus Permanen</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteUser(id, name) {
    const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    document.getElementById('deleteUserName').textContent = 'User: ' + name;
    document.getElementById('deleteUserForm').action = '/users/' + id;
    modal.show();
}
</script>
@endpush
