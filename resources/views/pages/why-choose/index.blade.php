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

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold text-dark">Daftar Poin Keunggulan (Mengapa Memilih UIS)</h5>
                <small class="text-muted">Kartu ini tampil di halaman beranda pada bagian <strong>Mengapa Memilih Universitas Ibnu Sina?</strong>.</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('homepage') }}#keunggulan" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Beranda
                </a>
                <a href="{{ route('why-choose.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Poin
                </a>
            </div>
        </div>
        <div class="card-body pt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;" class="text-center">Urutan</th>
                            <th style="width: 260px;">Judul</th>
                            <th>Deskripsi</th>
                            <th style="width: 110px;" class="text-center">Status</th>
                            <th style="width: 120px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="text-center fw-bold">{{ $item->urutan }}</td>
                                <td class="fw-semibold text-dark">{{ $item->judul }}</td>
                                <td class="small text-muted" style="text-align: justify;">{{ $item->deskripsi }}</td>
                                <td class="text-center">
                                    @if($item->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('why-choose.edit', $item->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('why-choose.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus poin keunggulan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data. Klik <strong>Tambah Poin</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
