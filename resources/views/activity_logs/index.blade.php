@extends('layouts.app')

@section('title', 'Activity Log')
@section('page-title', 'Activity Log')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Activity Log' => null]" />

    {{-- Page Header --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Activity Log</h4>
            <p class="text-secondary small mb-0">Catatan &amp; jejak audit seluruh aktivitas pengguna dalam sistem.</p>
        </div>
    </div>

    {{-- Search & Filter Bar --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('activity-logs.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Aktivitas</label>
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-box-input"
                            placeholder="Deskripsi, Modul, IP Address..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Modul</label>
                    <select name="module" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Modul --</option>
                        @foreach($modules as $m)
                            <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Aksi</label>
                    <select name="action" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Aksi --</option>
                        @foreach($actions as $a)
                            <option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Rentang Tanggal</label>
                    <div class="input-group">
                        <input type="date" name="date_start" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('date_start') }}" title="Mulai Tanggal" onchange="this.form.submit()">
                        <input type="date" name="date_end" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('date_end') }}" title="Sampai Tanggal" onchange="this.form.submit()">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-2 d-flex align-items-end">
                    @if(request()->hasAny(['search','module','action','date_start','date_end']))
                        <a href="{{ route('activity-logs.index') }}"
                           class="btn btn-light border text-danger d-flex align-items-center justify-content-center w-100"
                           style="height:40px;" title="Reset Filter">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    @else
                        <button type="submit"
                            class="btn btn-primary-custom d-flex align-items-center justify-content-center w-100"
                            style="height:40px;">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <x-table-card title="Riwayat Activity Log"
        :subtitle="'Menampilkan ' . ($logs->firstItem() ?? 0) . '–' . ($logs->lastItem() ?? 0) . ' dari ' . $logs->total() . ' catatan aktivitas'">

        @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap; width:170px;">Waktu</th>
                            <th style="white-space:nowrap;">Modul</th>
                            <th style="white-space:nowrap;">Aksi</th>
                            <th>Deskripsi Aktivitas</th>
                            <th style="white-space:nowrap;">User / IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <div class="small fw-semibold text-dark">{{ format_indonesian_date($log->created_at, 'd M Y H:i') }}</div>
                                    <small class="text-muted" style="font-size:0.72rem;">
                                        <i class="bi bi-clock me-1"></i>{{ $log->created_at->diffForHumans() }}
                                    </small>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size:0.75rem;">
                                        <i class="bi bi-folder2-open me-1 text-success"></i>{{ $log->module }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    @php
                                        $actBadge = match(strtolower($log->action)) {
                                            'create'       => 'bg-success text-white',
                                            'update'       => 'bg-primary text-white',
                                            'delete'       => 'bg-danger text-white',
                                            'restore'      => 'bg-warning text-dark',
                                            'export pdf',
                                            'download pdf' => 'bg-info text-white',
                                            default        => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $actBadge }} px-2 py-1" style="font-size:0.75rem;">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small text-dark fw-medium">{{ $log->description }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-dark font-monospace">
                                        <i class="bi bi-shield-check me-1 text-muted"></i>
                                        {{ $log->user?->name ?? 'Admin User' }}
                                    </div>
                                    @if($log->ip_address)
                                        <small class="text-muted font-monospace" style="font-size:0.72rem;" title="{{ $log->user_agent }}">
                                            IP: {{ $log->ip_address }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <div class="text-muted small text-center text-md-start">
                    Showing <span class="fw-semibold text-dark">{{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}</span>
                    of <span class="fw-semibold text-dark">{{ $logs->total() }}</span> aktivitas
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}
                    </span>
                </div>
                <div>{{ $logs->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Belum Ada Activity Log"
                message="Belum ada aktivitas terrekam atau tidak ada data yang cocok dengan filter."
                icon="bi-clock-history"
            />
        @endif
    </x-table-card>
</div>
@endsection
