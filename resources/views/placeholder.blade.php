@extends('layouts.app')

@section('title', $title ?? 'Modul')
@section('page-title', $title ?? 'Modul')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="[$title ?? 'Modul' => null]" />

    <x-page-header :title="'Modul ' . ($title ?? 'Fitur')" :subtitle="'Pengembangan modul ' . ($title ?? 'Fitur') . ' dijadwalkan pada ' . ($sprint ?? 'Sprint Mendatang') . '.'">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="url('/')">
            Kembali ke Dashboard
        </x-action-button>
    </x-page-header>

    <div class="card-custom">
        <x-empty-state 
            :title="'Belum Ada Data ' . ($title ?? 'Fitur')"
            :message="'Halaman placeholder ini telah disiapkan untuk modul ' . ($title ?? 'Fitur') . '. Fitur CRUD lengkap akan tersedia sesuai jadwal Sprint Roadmap (' . ($sprint ?? 'Sprint Mendatang') . ').'"
            :icon="$icon ?? 'bi-box-seam-fill'"
            actionLabel="Kembali ke Dashboard"
            :actionHref="url('/')"
            actionIcon="bi-house-door-fill"
        />
    </div>
</div>
@endsection
