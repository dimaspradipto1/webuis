@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Mengapa Memilih Universitas Ibnu Sina</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Konten Beranda</li>
            <li class="breadcrumb-item active">Mengapa Memilih UIS</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-check2-square me-2 text-success"></i>Daftar Poin Keunggulan (Mengapa Memilih UIS)
            </h5>
            <small class="text-muted">Mengatur kartu keunggulan pada bagian <strong>Mengapa Memilih Universitas Ibnu Sina?</strong> di halaman Beranda.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('homepage') }}#keunggulan" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Beranda
            </a>
            <a href="{{ route('why-choose.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Poin
            </a>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-striped table-bordered align-middle',
                'style' => 'width:100%',
            ]) }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
