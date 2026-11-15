@extends('layouts.app')

@section('title', '403 - Akses Ditolak')
@section('page-title', 'Akses Ditolak')

@section('content')
<div class="container-fluid p-0">
    <div class="card-custom text-center py-5 shadow-sm border-0 rounded-4 my-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background-color: #FEE2E2; color: #DC2626;">
            <i class="bi bi-shield-lock-fill fs-1"></i>
        </div>
        <h3 class="fw-bold text-dark mb-2">403 - Akses Ditolak</h3>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 520px; font-size: 0.95rem;">
            {{ $exception->getMessage() ?: 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini. Halaman ini hanya dapat diakses oleh Administrator.' }}
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('reports.index') }}" class="btn btn-primary-custom d-inline-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-line"></i>
                <span>Kembali ke Laporan</span>
            </a>
            <a href="{{ route('calculator.index') }}" class="btn btn-secondary-custom border d-inline-flex align-items-center gap-2">
                <i class="bi bi-calculator"></i>
                <span>Royalty Calculator</span>
            </a>
        </div>
    </div>
</div>
@endsection
