@extends('layouts.dashboard.template')

@push('styles')
<style>
    /* Editorial Admin Workspace — Kalender & Akademik */
    .aka-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .aka-page-header h1 {
        font-size: 22px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        letter-spacing: -0.02em;
        margin: 0 0 4px 0 !important;
        line-height: 1.25 !important;
    }
    .aka-page-header .breadcrumb {
        margin: 0 !important;
        font-size: 12.5px !important;
        color: #64748b;
    }
    .aka-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .aka-status-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        user-select: none;
    }
    .aka-status-toggle .form-check-input {
        margin: 0;
        cursor: pointer;
    }
    .aka-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
        display: inline-block;
    }
    .aka-status-dot.is-off {
        background: #94a3b8;
    }

    /* Buttons — crisp architectural radii */
    .aka-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        text-decoration: none;
        cursor: pointer;
    }
    .aka-btn-primary {
        background: #046B26;
        border: 1px solid #046B26;
        color: #ffffff;
    }
    .aka-btn-primary:hover {
        background: #03551e;
        border-color: #03551e;
        color: #ffffff;
    }
    .aka-btn-secondary {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
    }
    .aka-btn-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }
    .aka-btn-subtle {
        background: transparent;
        border: 1px solid transparent;
        color: #475569;
    }
    .aka-btn-subtle:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* Flat Architectural Panels */
    .aka-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .aka-panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .aka-panel-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.01em;
    }
    .aka-panel-meta {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 2px;
    }
    .aka-panel-body {
        padding: 18px 20px;
    }

    /* Form Controls */
    .aka-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .aka-input {
        border-radius: 8px !important;
        border-color: #cbd5e1 !important;
        font-size: 13.5px !important;
        color: #0f172a !important;
        padding: 8px 12px !important;
    }
    .aka-input:focus {
        border-color: #046B26 !important;
        box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.12) !important;
    }
    .aka-file-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        margin-top: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .aka-file-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .aka-file-icon {
        width: 34px;
        height: 34px;
        border-radius: 7px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #046B26;
        font-size: 16px;
        flex-shrink: 0;
    }

    /* Filter Toolbar */
    .aka-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .aka-segmented {
        display: inline-flex;
        align-items: center;
        background: #e2e8f0;
        padding: 3px;
        border-radius: 8px;
        gap: 2px;
    }
    .aka-seg-btn {
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .aka-seg-btn:hover {
        color: #0f172a;
    }
    .aka-seg-btn.is-active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .aka-filter-right {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .aka-search-wrap {
        position: relative;
        min-width: 230px;
    }
    .aka-search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }
    .aka-search-wrap input {
        padding-left: 30px !important;
        height: 33px;
        font-size: 12.5px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
    }
    .aka-search-wrap input:focus {
        border-color: #046B26;
        box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.1);
    }
    .aka-cat-select {
        height: 33px;
        font-size: 12.5px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        color: #334155;
        min-width: 175px;
        padding: 0 28px 0 10px;
    }

    /* Editorial Inline Table */
    .aka-table-wrap {
        max-height: 68vh;
        overflow: auto;
    }
    .aka-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 13px;
    }
    .aka-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 10px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .aka-table tbody td {
        padding: 6px 8px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .aka-table tbody tr {
        transition: background-color 0.12s ease;
    }
    .aka-table tbody tr:hover {
        background: #f8fafc;
    }
    .aka-table tbody tr.is-inactive {
        background: #fafafa;
        opacity: 0.6;
    }
    .aka-row-num {
        font-variant-numeric: tabular-nums;
        font-size: 12px;
        color: #94a3b8;
        text-align: center;
        font-weight: 600;
    }

    /* Borderless-until-focus table controls */
    .aka-cell-input,
    .aka-cell-select {
        width: 100%;
        height: 32px;
        padding: 4px 8px;
        font-size: 13px;
        color: #0f172a;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 6px;
        transition: border-color 0.12s ease, background-color 0.12s ease;
    }
    .aka-cell-select {
        padding-right: 24px;
        cursor: pointer;
    }
    .aka-table tbody tr:hover .aka-cell-input,
    .aka-table tbody tr:hover .aka-cell-select {
        border-color: #e2e8f0;
        background: #ffffff;
    }
    .aka-cell-input:focus,
    .aka-cell-select:focus {
        outline: none;
        border-color: #046B26 !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(4, 107, 38, 0.12);
    }
    .aka-cell-input.is-title {
        font-weight: 500;
    }
    .aka-cell-input.is-date {
        font-variant-numeric: tabular-nums;
        font-size: 12.5px;
    }
    .aka-cell-input.is-muted {
        color: #475569;
        font-size: 12.5px;
    }
    .aka-swatch {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        flex-shrink: 0;
        display: inline-block;
    }
    .aka-del-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: transparent;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.12s ease;
    }
    .aka-del-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* Footer Bar */
    .aka-panel-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }
    .aka-stat-inline {
        font-size: 12.5px;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }
    .aka-stat-inline strong {
        color: #0f172a;
        font-weight: 600;
    }
    .aka-switch-clean .form-check-input {
        width: 2.1em;
        height: 1.1em;
        cursor: pointer;
    }
    .aka-switch-clean .form-check-input:checked {
        background-color: #046B26;
        border-color: #046B26;
    }
</style>
@endpush

@section('content')
<form id="formAkademik" action="{{ route('akademik.update', $tipe) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Top Page Header --}}
    <div class="aka-page-header">
        <div>
            <h1>{{ $pageTitle }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">Akademik</li>
                    <li class="breadcrumb-item active">{{ $pageTitle }}</li>
                </ol>
            </nav>
        </div>

        <div class="aka-header-actions">
            <label class="aka-status-toggle aka-switch-clean" for="is_active">
                <span id="statusDotIndicator" class="aka-status-dot {{ old('is_active', $item->is_active) ? '' : 'is-off' }}"></span>
                <span id="kalenderStatusLabel">{{ old('is_active', $item->is_active) ? 'Tayang di Web' : 'Draft' }}</span>
                <span class="form-check form-switch mb-0 ms-1">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                           {{ old('is_active', $item->is_active) ? 'checked' : '' }}
                           onchange="updateKalenderStatusUI(this.checked)">
                </span>
            </label>

            @if($tipe === 'kalender')
                <a href="{{ route('homepage.kalender-akademik') }}" target="_blank" class="aka-btn aka-btn-secondary">
                    <i class="bi bi-box-arrow-up-right"></i> Pratinjau
                </a>
            @endif

            <button type="submit" class="aka-btn aka-btn-primary">
                <i class="bi bi-check2"></i> Simpan Perubahan
            </button>
        </div>
    </div>

    {{-- Flash & Validation Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3 rounded-3 border-0 shadow-sm" role="alert" style="font-size: 13.5px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3 rounded-3 border-0 shadow-sm" role="alert" style="font-size: 13.5px;">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali isian formulir:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if($tipe === 'kalender')
        <input type="hidden" name="judul" value="{{ old('judul', $item->judul ?: 'Kalender Akademik Tahun Akademik 2026/2027') }}">
    @else
        {{-- Panel Informasi Utama (Khusus Kurikulum / Pedoman / Sistem) --}}
        <div class="aka-panel">
            <div class="aka-panel-head">
                <div>
                    <h2 class="aka-panel-title">Informasi Halaman</h2>
                    <div class="aka-panel-meta">Judul, tautan portal, dan konten utama halaman {{ strtolower($pageTitle) }}.</div>
                </div>
            </div>
            <div class="aka-panel-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="judul" class="aka-label">Judul Utama <span class="text-danger">*</span></label>
                        <input type="text" id="judul" name="judul" class="form-control aka-input @error('judul') is-invalid @enderror" value="{{ old('judul', $item->judul) }}" placeholder="Contoh: {{ $pageTitle }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="subjudul" class="aka-label">Subjudul / Ringkasan</label>
                        <input type="text" id="subjudul" name="subjudul" class="form-control aka-input @error('subjudul') is-invalid @enderror" value="{{ old('subjudul', $item->subjudul) }}" placeholder="Keterangan singkat pengantar">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="link_url" class="aka-label">Tautan Portal Eksternal <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" id="link_url" name="link_url" class="form-control aka-input @error('link_url') is-invalid @enderror" value="{{ old('link_url', $item->link_url) }}" placeholder="https://siakad.uis.ac.id">
                </div>

                <div>
                    <label for="deskripsi" class="aka-label">Konten / Keterangan Lengkap</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control tinymce-editor @error('deskripsi') is-invalid @enderror" rows="10">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                </div>
            </div>
        </div>
    @endif

    {{-- Panel 1: Dokumen SK & Impor Berkas --}}
    <div class="aka-panel">
        <div class="aka-panel-head">
            <div>
                <h2 class="aka-panel-title">{{ $tipe === 'kalender' ? 'Dokumen SK & Impor Berkas' : 'Dokumen & Media' }}</h2>
                <div class="aka-panel-meta">
                    {{ $tipe === 'kalender' ? 'Unggah berkas SK (PDF, Word, Excel, CSV) untuk lampiran unduhan atau impor jadwal otomatis.' : 'Lampiran berkas unduhan dan gambar pendukung halaman.' }}
                </div>
            </div>
            @if($tipe === 'kalender' && $item->file_dokumen)
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="aka-btn aka-btn-secondary" onclick="triggerSyncDokumen()">
                        <i class="bi bi-arrow-repeat"></i> Baca Ulang Berkas
                    </button>
                </div>
            @endif
        </div>

        <div class="aka-panel-body">
            <div class="row g-4">
                <div class="{{ $tipe === 'kalender' ? 'col-12' : 'col-md-6' }}">
                    <div class="row g-3">
                        <div class="{{ $tipe === 'kalender' ? 'col-md-5' : 'col-12' }}">
                            <label for="file_nama" class="aka-label">Judul / Label Dokumen SK</label>
                            <input type="text" id="file_nama" name="file_nama" class="form-control aka-input"
                                   value="{{ old('file_nama', $item->file_nama) }}"
                                   placeholder="Contoh: SK Penetapan Kalender Akademik UIS TA 2026/2027">
                        </div>

                        <div class="{{ $tipe === 'kalender' ? 'col-md-7' : 'col-12' }}">
                            <label for="file_dokumen" class="aka-label">Unggah Berkas Baru</label>
                            <input type="file" id="file_dokumen" name="file_dokumen"
                                   class="form-control aka-input @error('file_dokumen') is-invalid @enderror"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.zip,.rar">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                                <span class="text-muted" style="font-size: 12px;">
                                    {{ $tipe === 'kalender' ? 'Format: PDF, DOCX, XLSX, XLS, CSV.' : 'Format: PDF, DOC, DOCX, XLS (Maks. 100MB).' }}
                                </span>
                                @if($tipe === 'kalender')
                                    <label class="d-inline-flex align-items-center gap-2 mb-0 aka-switch-clean" for="auto_parse_file" style="font-size: 12.5px; color: #334155; cursor: pointer;">
                                        <input type="hidden" name="auto_parse_file" value="0">
                                        <span class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch" id="auto_parse_file" name="auto_parse_file" value="1" checked>
                                        </span>
                                        <span class="fw-medium">Impor jadwal otomatis saat unggah</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($item->file_dokumen)
                        <div class="aka-file-strip">
                            <div class="aka-file-meta">
                                <span class="aka-file-icon"><i class="bi bi-file-earmark-text"></i></span>
                                <div class="text-truncate">
                                    <div class="fw-semibold text-dark text-truncate" style="font-size: 13px;">{{ $item->file_nama ?: 'Dokumen Terlampir' }}</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Berkas aktif terpasang pada halaman kalender</div>
                                </div>
                            </div>
                            <a href="{{ $item->file_dokumen_url }}" target="_blank" class="aka-btn aka-btn-secondary flex-shrink-0" style="padding: 5px 12px; font-size: 12.5px;">
                                <i class="bi bi-download"></i> Buka Berkas
                            </a>
                        </div>
                    @endif
                </div>

                @if($tipe !== 'kalender')
                    <div class="col-md-6">
                        <label for="gambar" class="aka-label">Gambar Banner / Cover <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="file" id="gambar" name="gambar" class="form-control aka-input @error('gambar') is-invalid @enderror" accept="image/*">
                        <div class="text-muted mt-1" style="font-size: 12px;">Format: JPG, PNG, WEBP (Maks. 20 MB).</div>

                        @if($item->gambar)
                            <div class="mt-3 p-2 bg-light rounded-3 border text-center">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="img-fluid rounded-2" style="max-height: 130px; object-fit: contain;">
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($tipe === 'kalender')
        @php
            $agendas = old('agenda_items', $item->agenda_items ?? []);
            if (empty($agendas)) {
                $agendas = app(\App\Services\KalenderParserService::class)->getDefaultAcademicEvents();
            }
            $countTotal = count($agendas);
            $countAktif = collect($agendas)->filter(fn($a) => ($a['is_active'] ?? true))->count();

            $katColorMap = [
                'Perkuliahan'    => ['label' => 'Perkuliahan Aktif',  'hex' => '#F9C74F'],
                'Registrasi'     => ['label' => 'Registrasi & KRS',   'hex' => '#4361EE'],
                'Ujian'          => ['label' => 'Ujian (UTS / UAS)',  'hex' => '#F3722C'],
                'UjianSusulan'   => ['label' => 'UTS / UAS Susulan',  'hex' => '#F72585'],
                'SemesterAntara' => ['label' => 'Semester Antara',    'hex' => '#8338EC'],
                'Wisuda'         => ['label' => 'Wisuda / Yudisium',  'hex' => '#3A0CA3'],
                'Akademik'       => ['label' => 'Kegiatan Akademik',  'hex' => '#2A9D8F'],
                'Kemahasiswaan'  => ['label' => 'Kemahasiswaan',      'hex' => '#168AAD'],
                'Libur'          => ['label' => 'Libur / Cuti',       'hex' => '#E63946'],
            ];
        @endphp

        {{-- Panel 2: Daftar Agenda Akademik --}}
        <div class="aka-panel">
            <div class="aka-panel-head">
                <div>
                    <h2 class="aka-panel-title">Daftar Agenda Akademik</h2>
                    <div class="aka-panel-meta">
                        <span id="statTotalAgenda" class="fw-semibold text-dark">{{ $countTotal }}</span> agenda terdaftar &middot;
                        <span id="statAktifAgenda" class="fw-semibold text-success">{{ $countAktif }}</span> aktif &middot;
                        <span id="statNonaktifAgenda">{{ $countTotal - $countAktif }}</span> nonaktif
                    </div>
                </div>
                <button type="button" class="aka-btn aka-btn-secondary" onclick="tambahBarisAgenda()">
                    <i class="bi bi-plus-lg"></i> Tambah Agenda
                </button>
            </div>

            {{-- Unified Filter Toolbar --}}
            <div class="aka-toolbar">
                <div class="aka-segmented" role="tablist" aria-label="Filter Semester">
                    <button type="button" class="aka-seg-btn is-active admin-sem-btn" data-sem="all" onclick="filterAdminAgenda('all', this)">Semua</button>
                    <button type="button" class="aka-seg-btn admin-sem-btn" data-sem="Ganjil" onclick="filterAdminAgenda('Ganjil', this)">Ganjil (Sept–Feb)</button>
                    <button type="button" class="aka-seg-btn admin-sem-btn" data-sem="Genap" onclick="filterAdminAgenda('Genap', this)">Genap (Mar–Agt)</button>
                </div>

                <div class="aka-filter-right">
                    <select id="adminKatFilter" class="form-select aka-cat-select" onchange="applyAdminAgendaFilters()" aria-label="Filter Kategori">
                        <option value="all">Semua Kategori</option>
                        @foreach($katColorMap as $kVal => $kMeta)
                            <option value="{{ $kVal }}">{{ $kMeta['label'] }}</option>
                        @endforeach
                    </select>

                    <div class="aka-search-wrap">
                        <i class="bi bi-search"></i>
                        <input type="search" id="adminAgendaSearch" class="form-control" placeholder="Cari kegiatan atau keterangan..." oninput="applyAdminAgendaFilters()">
                    </div>
                </div>
            </div>

            {{-- Editorial Table --}}
            <div class="aka-table-wrap">
                <table class="aka-table" id="tabelAgendaKalender">
                    <thead>
                        <tr>
                            <th style="width: 38px;" class="text-center">#</th>
                            <th style="width: 58px;" class="text-center">Aktif</th>
                            <th style="width: 96px;">Semester</th>
                            <th style="min-width: 240px;">Nama Kegiatan</th>
                            <th style="width: 136px;">Mulai</th>
                            <th style="width: 136px;">Selesai</th>
                            <th style="width: 196px;">Kategori</th>
                            <th style="min-width: 190px;">Keterangan</th>
                            <th style="width: 44px;" class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAgenda">
                        @forelse($agendas as $i => $ag)
                            @php
                                $isRowActive = ($ag['is_active'] ?? true) == true;
                                $rowKat = array_key_exists(($ag['kategori'] ?? ''), $katColorMap) ? $ag['kategori'] : 'Akademik';
                                $rowHex = $katColorMap[$rowKat]['hex'];
                            @endphp
                            <tr class="{{ $isRowActive ? '' : 'is-inactive' }}" data-semester="{{ $ag['semester'] ?? 'Ganjil' }}" data-kategori="{{ $rowKat }}">
                                <td class="aka-row-num">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block mb-0 aka-switch-clean">
                                        <input type="hidden" name="agenda_items[{{ $i }}][is_active]" value="0">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               name="agenda_items[{{ $i }}][is_active]" value="1"
                                               {{ $isRowActive ? 'checked' : '' }}
                                               onchange="toggleRowActive(this)"
                                               aria-label="Aktifkan agenda">
                                    </div>
                                </td>
                                <td>
                                    <select name="agenda_items[{{ $i }}][semester]" class="aka-cell-select"
                                            onchange="this.closest('tr').setAttribute('data-semester', this.value); applyAdminAgendaFilters();">
                                        <option value="Ganjil" {{ ($ag['semester'] ?? '') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap" {{ ($ag['semester'] ?? '') === 'Genap' ? 'selected' : '' }}>Genap</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="agenda_items[{{ $i }}][kegiatan]"
                                           class="aka-cell-input is-title agenda-kegiatan-input"
                                           value="{{ $ag['kegiatan'] ?? '' }}"
                                           placeholder="Nama kegiatan akademik" required>
                                </td>
                                <td>
                                    <input type="date" name="agenda_items[{{ $i }}][tanggal_mulai]"
                                           class="aka-cell-input is-date"
                                           value="{{ $ag['tanggal_mulai'] ?? '' }}" required>
                                </td>
                                <td>
                                    <input type="date" name="agenda_items[{{ $i }}][tanggal_selesai]"
                                           class="aka-cell-input is-date"
                                           value="{{ $ag['tanggal_selesai'] ?? '' }}">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="aka-swatch kat-color-dot" style="background: {{ $rowHex }};"></span>
                                        <select name="agenda_items[{{ $i }}][kategori]" class="aka-cell-select" onchange="updateRowColorDot(this)">
                                            @foreach($katColorMap as $kVal => $kMeta)
                                                <option value="{{ $kVal }}" {{ $rowKat === $kVal ? 'selected' : '' }}>{{ $kMeta['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="agenda_items[{{ $i }}][keterangan]"
                                           class="aka-cell-input is-muted agenda-ket-input"
                                           value="{{ $ag['keterangan'] ?? '' }}"
                                           placeholder="Catatan singkat">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="aka-del-btn" onclick="hapusBarisAgenda(this)" title="Hapus baris" aria-label="Hapus baris">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRowAgenda">
                                <td colspan="9" class="text-center py-4 text-muted" style="font-size: 13px;">
                                    Belum ada agenda. Unggah berkas kalender atau klik <strong>Tambah Agenda</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="aka-panel-foot">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="aka-btn aka-btn-subtle" style="padding-left: 6px;">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <span class="aka-stat-inline">
                        Menampilkan <strong id="statVisibleAgenda">{{ $countTotal }}</strong> dari <strong id="statFootTotal">{{ $countTotal }}</strong> agenda
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="aka-btn aka-btn-secondary" onclick="tambahBarisAgenda()">
                        <i class="bi bi-plus-lg"></i> Tambah Agenda
                    </button>
                    <button type="submit" class="aka-btn aka-btn-primary">
                        <i class="bi bi-check2"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mt-2">
            <a href="{{ route('dashboard') }}" class="aka-btn aka-btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            <button type="submit" class="aka-btn aka-btn-primary">
                <i class="bi bi-check2"></i> Simpan Perubahan
            </button>
        </div>
    @endif
</form>

@if($tipe === 'kalender')
    <form id="formHiddenSyncDokumen" action="{{ route('akademik.kalender.sync') }}" method="POST" class="d-none">
        @csrf
    </form>
@endif

<script>
function updateKalenderStatusUI(checked) {
    const label = document.getElementById('kalenderStatusLabel');
    const dot = document.getElementById('statusDotIndicator');
    if (label) label.textContent = checked ? 'Tayang di Web' : 'Draft';
    if (dot) dot.classList.toggle('is-off', !checked);
}

@if($tipe === 'kalender')
let agendaIndex = {{ count($agendas) }};
let activeAdminSem = 'all';

const adminKatColors = {
    'Perkuliahan': '#F9C74F',
    'Registrasi': '#4361EE',
    'Ujian': '#F3722C',
    'UjianSusulan': '#F72585',
    'SemesterAntara': '#8338EC',
    'Wisuda': '#3A0CA3',
    'Akademik': '#2A9D8F',
    'Kemahasiswaan': '#168AAD',
    'Libur': '#E63946'
};

function updateRowColorDot(selectEl) {
    const tr = selectEl.closest('tr');
    if (tr) tr.setAttribute('data-kategori', selectEl.value);
    const dot = selectEl.closest('td')?.querySelector('.kat-color-dot');
    if (dot) {
        dot.style.background = adminKatColors[selectEl.value] || '#2A9D8F';
    }
    applyAdminAgendaFilters();
}

function filterAdminAgenda(sem, btn) {
    activeAdminSem = sem;
    document.querySelectorAll('.admin-sem-btn').forEach(b => b.classList.remove('is-active'));
    if (btn) btn.classList.add('is-active');
    applyAdminAgendaFilters();
}

function applyAdminAgendaFilters() {
    const q = (document.getElementById('adminAgendaSearch')?.value || '').trim().toLowerCase();
    const kat = document.getElementById('adminKatFilter')?.value || 'all';
    const rows = document.querySelectorAll('#tbodyAgenda tr:not(#emptyRowAgenda)');
    let visible = 0;

    rows.forEach((tr) => {
        const rowSem = tr.getAttribute('data-semester') || 'Ganjil';
        const rowKat = tr.getAttribute('data-kategori') || 'Akademik';
        const keg = (tr.querySelector('.agenda-kegiatan-input')?.value || '').toLowerCase();
        const ket = (tr.querySelector('.agenda-ket-input')?.value || '').toLowerCase();

        const semMatch = activeAdminSem === 'all' || rowSem === activeAdminSem;
        const katMatch = kat === 'all' || rowKat === kat;
        const textMatch = q === '' || keg.includes(q) || ket.includes(q);
        const show = semMatch && katMatch && textMatch;

        tr.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    const visEl = document.getElementById('statVisibleAgenda');
    if (visEl) visEl.textContent = visible;
}

function renumberRows() {
    const rows = document.querySelectorAll('#tbodyAgenda tr:not(#emptyRowAgenda)');
    rows.forEach((tr, idx) => {
        const numCell = tr.querySelector('.aka-row-num');
        if (numCell) numCell.textContent = idx + 1;
    });
}

function toggleRowActive(switchEl) {
    const tr = switchEl.closest('tr');
    if (tr) tr.classList.toggle('is-inactive', !switchEl.checked);
    recountStats();
}

function recountStats() {
    const rows = document.querySelectorAll('#tbodyAgenda tr:not(#emptyRowAgenda)');
    const total = rows.length;
    let aktif = 0;
    rows.forEach(r => {
        const sw = r.querySelector('input[type="checkbox"]');
        if (sw && sw.checked) aktif++;
    });

    const statTotal = document.getElementById('statTotalAgenda');
    const statAktif = document.getElementById('statAktifAgenda');
    const statNonaktif = document.getElementById('statNonaktifAgenda');
    const statFootTotal = document.getElementById('statFootTotal');

    if (statTotal) statTotal.textContent = total;
    if (statAktif) statAktif.textContent = aktif;
    if (statNonaktif) statNonaktif.textContent = total - aktif;
    if (statFootTotal) statFootTotal.textContent = total;
    renumberRows();
    applyAdminAgendaFilters();
}

function tambahBarisAgenda() {
    const emptyRow = document.getElementById('emptyRowAgenda');
    if (emptyRow) emptyRow.remove();

    const defaultSem = activeAdminSem === 'Genap' ? 'Genap' : 'Ganjil';
    const tbody = document.getElementById('tbodyAgenda');
    const tr = document.createElement('tr');
    tr.setAttribute('data-semester', defaultSem);
    tr.setAttribute('data-kategori', 'Akademik');
    tr.innerHTML = `
        <td class="aka-row-num"></td>
        <td class="text-center">
            <div class="form-check form-switch d-inline-block mb-0 aka-switch-clean">
                <input type="hidden" name="agenda_items[${agendaIndex}][is_active]" value="0">
                <input class="form-check-input" type="checkbox" role="switch" name="agenda_items[${agendaIndex}][is_active]" value="1" checked onchange="toggleRowActive(this)" aria-label="Aktifkan agenda">
            </div>
        </td>
        <td>
            <select name="agenda_items[${agendaIndex}][semester]" class="aka-cell-select" onchange="this.closest('tr').setAttribute('data-semester', this.value); applyAdminAgendaFilters();">
                <option value="Ganjil" ${defaultSem === 'Ganjil' ? 'selected' : ''}>Ganjil</option>
                <option value="Genap" ${defaultSem === 'Genap' ? 'selected' : ''}>Genap</option>
            </select>
        </td>
        <td>
            <input type="text" name="agenda_items[${agendaIndex}][kegiatan]" class="aka-cell-input is-title agenda-kegiatan-input" placeholder="Nama kegiatan akademik" required>
        </td>
        <td>
            <input type="date" name="agenda_items[${agendaIndex}][tanggal_mulai]" class="aka-cell-input is-date" required>
        </td>
        <td>
            <input type="date" name="agenda_items[${agendaIndex}][tanggal_selesai]" class="aka-cell-input is-date">
        </td>
        <td>
            <div class="d-flex align-items-center gap-2">
                <span class="aka-swatch kat-color-dot" style="background: #2A9D8F;"></span>
                <select name="agenda_items[${agendaIndex}][kategori]" class="aka-cell-select" onchange="updateRowColorDot(this)">
                    <option value="Perkuliahan">Perkuliahan Aktif</option>
                    <option value="Registrasi">Registrasi & KRS</option>
                    <option value="Ujian">Ujian (UTS / UAS)</option>
                    <option value="UjianSusulan">UTS / UAS Susulan</option>
                    <option value="SemesterAntara">Semester Antara</option>
                    <option value="Wisuda">Wisuda / Yudisium</option>
                    <option value="Akademik" selected>Kegiatan Akademik</option>
                    <option value="Kemahasiswaan">Kemahasiswaan</option>
                    <option value="Libur">Libur / Cuti</option>
                </select>
            </div>
        </td>
        <td>
            <input type="text" name="agenda_items[${agendaIndex}][keterangan]" class="aka-cell-input is-muted agenda-ket-input" placeholder="Catatan singkat">
        </td>
        <td class="text-center">
            <button type="button" class="aka-del-btn" onclick="hapusBarisAgenda(this)" title="Hapus baris" aria-label="Hapus baris">
                <i class="bi bi-trash3"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    agendaIndex++;
    recountStats();
    tr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    tr.querySelector('.agenda-kegiatan-input')?.focus();
}

function hapusBarisAgenda(btn) {
    const tr = btn.closest('tr');
    const title = tr?.querySelector('.agenda-kegiatan-input')?.value?.trim() || 'agenda ini';

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus Agenda?',
            text: `Baris "${title}" akan dihapus dari tabel.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                tr?.remove();
                recountStats();
            }
        });
    } else {
        tr?.remove();
        recountStats();
    }
}

function triggerSyncDokumen() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Baca Ulang Berkas Kalender?',
            text: 'Sistem akan membaca ulang berkas yang tersimpan dan menyinkronkan daftar jadwal ke tabel.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#046B26',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Baca Ulang',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formHiddenSyncDokumen').submit();
            }
        });
    } else if (confirm('Baca ulang berkas kalender yang tersimpan ke tabel?')) {
        document.getElementById('formHiddenSyncDokumen').submit();
    }
}
@endif
</script>
@endsection
