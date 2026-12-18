@extends('layouts.frontend.template')

@section('title', 'Akreditasi — Universitas Ibnu Sina')
@section('meta_description', 'Informasi resmi status dokumen akreditasi Universitas, Fakultas, dan Program Studi (S1 & S2) Universitas Ibnu Sina (UIS) Batam oleh BAN-PT dan Lembaga Akreditasi Mandiri (LAM).')

@push('styles')
<style>
  .akr-section {
    background: #f8faf9;
    padding: 44px 0 72px;
  }

  /* Architectural Summary Strip */
  .akr-summary-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    margin-bottom: 32px;
    overflow: hidden;
  }
  .akr-summary-cell {
    padding: 20px 24px;
    border-right: 1px solid #e2e8f0;
    cursor: pointer;
    transition: background-color 0.15s ease;
    position: relative;
  }
  .akr-summary-cell:last-child {
    border-right: none;
  }
  .akr-summary-cell:hover {
    background: #f8fafc;
  }
  .akr-summary-cell.is-selected::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 3px;
    background: #046B26;
  }
  .akr-summary-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    margin-bottom: 6px;
  }
  .akr-summary-value {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.1;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
  }
  .akr-summary-cell.is-selected .akr-summary-value {
    color: #046B26;
  }
  .akr-summary-sub {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 4px;
  }

  /* Editorial Section Header */
  .akr-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 18px;
  }
  .akr-head-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: clamp(20px, 2.2vw, 25px);
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.02em;
    margin: 0 0 4px 0;
  }
  .akr-head-sub {
    font-size: 14px;
    color: #64748b;
    margin: 0;
    max-width: 660px;
  }
  .akr-head-count {
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    font-variant-numeric: tabular-nums;
  }

  /* Unified Registry Container */
  .akr-registry {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }

  /* Integrated Toolbar */
  .akr-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
  }
  .akr-segmented {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    background: #e2e8f0;
    padding: 3px;
    border-radius: 9px;
    gap: 2px;
  }
  .akr-seg-btn {
    border: 0;
    background: transparent;
    color: #475569;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 7px;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
  }
  .akr-seg-btn:hover {
    color: #0f172a;
  }
  .akr-seg-btn.active {
    background: #ffffff;
    color: #046B26;
    font-weight: 700;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
  }
  .akr-seg-count {
    font-size: 11.5px;
    opacity: 0.72;
    margin-left: 3px;
    font-variant-numeric: tabular-nums;
  }

  .akr-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .akr-select {
    height: 36px;
    padding: 0 32px 0 12px;
    font-size: 13px;
    font-weight: 500;
    color: #1e293b;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    min-width: 155px;
  }
  .akr-select:focus {
    border-color: #046B26;
    box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.1);
  }
  .akr-search {
    position: relative;
    min-width: 260px;
  }
  .akr-search-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13.5px;
    pointer-events: none;
  }
  .akr-search input {
    height: 36px;
    padding: 0 32px 0 34px;
    font-size: 13px;
    color: #0f172a;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
  }
  .akr-search input:focus {
    border-color: #046B26;
    box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.1);
  }
  .akr-search-clear {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    border: 0;
    background: transparent;
    color: #94a3b8;
    border-radius: 6px;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
  }
  .akr-search-clear:hover {
    background: #f1f5f9;
    color: #0f172a;
  }
  .akr-search-clear.is-visible {
    display: inline-flex;
  }

  /* Editorial Data Table with Sortable Headers */
  .akr-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
  }
  .akr-table thead th {
    background: #ffffff;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 13px 16px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
    user-select: none;
  }
  .akr-th-sort {
    cursor: pointer;
    transition: color 0.15s ease;
  }
  .akr-th-sort:hover {
    color: #0f172a;
  }
  .akr-th-sort.is-sorted {
    color: #046B26;
  }
  .akr-sort-arrows {
    display: inline-flex;
    flex-direction: column;
    margin-left: 5px;
    vertical-align: middle;
    line-height: 0.65;
    font-size: 8px;
    color: #cbd5e1;
  }
  .akr-th-sort.is-asc .akr-arrow-up,
  .akr-th-sort.is-desc .akr-arrow-down {
    color: #046B26;
  }

  .akr-table tbody td {
    padding: 15px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #1e293b;
    font-size: 13.5px;
  }
  .akr-table tbody tr:last-child td {
    border-bottom: none;
  }
  .akr-table tbody tr {
    transition: background-color 0.12s ease;
  }
  .akr-table tbody tr:hover {
    background: #f8fafc;
  }
  .akr-col-no {
    width: 52px;
    text-align: center;
    color: #94a3b8;
    font-weight: 600;
    font-size: 12.5px;
    font-variant-numeric: tabular-nums;
  }
  .akr-entity-name {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.35;
  }
  .akr-entity-meta {
    font-size: 12px;
    color: #64748b;
    margin-top: 3px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .akr-meta-sep {
    color: #cbd5e1;
  }
  .akr-lembaga-text {
    font-weight: 600;
    font-size: 13px;
    color: #334155;
    white-space: nowrap;
  }
  .akr-sk-num {
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
    line-height: 1.35;
  }
  .akr-sk-valid {
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
    font-variant-numeric: tabular-nums;
  }
  mark.akr-hl {
    background: #fef08a;
    color: #0f172a;
    padding: 0 2px;
    border-radius: 3px;
  }

  /* Single Refined Status Tag */
  .akr-rank {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    border: 1px solid transparent;
  }
  .akr-rank-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
  }
  .akr-rank.is-unggul {
    background: #fefce8;
    color: #854d0e;
    border-color: #fde047;
  }
  .akr-rank.is-unggul .akr-rank-dot { background: #ca8a04; }

  .akr-rank.is-baik-sekali {
    background: #f0fdf4;
    color: #046B26;
    border-color: #bbf7d0;
  }
  .akr-rank.is-baik-sekali .akr-rank-dot { background: #046B26; }

  .akr-rank.is-baik {
    background: #eff6ff;
    color: #1d4ed8;
    border-color: #bfdbfe;
  }
  .akr-rank.is-baik .akr-rank-dot { background: #2563eb; }

  .akr-rank.is-neutral {
    background: #f8fafc;
    color: #475569;
    border-color: #e2e8f0;
  }
  .akr-rank.is-neutral .akr-rank-dot { background: #64748b; }

  /* Crisp Document Action Button */
  .akr-doc-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12.5px;
    font-weight: 600;
    color: #046B26 !important;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.16s ease;
  }
  .akr-doc-btn:hover {
    background: #046B26;
    border-color: #046B26;
    color: #ffffff !important;
  }
  .akr-doc-btn i {
    font-size: 12px;
    transition: transform 0.16s ease;
  }
  .akr-doc-btn:hover i {
    transform: translate(1px, -1px);
  }
  .akr-doc-none {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
  }

  /* Registry Footer & Pagination */
  .akr-foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    font-size: 12.5px;
    color: #64748b;
  }
  .akr-foot-right {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
  }
  .akr-per-page {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    color: #64748b;
  }
  .akr-per-page select {
    height: 30px;
    padding: 0 26px 0 10px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
  }
  .akr-pagination {
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .akr-page-btn {
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .akr-page-btn:hover:not(:disabled) {
    border-color: #046B26;
    color: #046B26;
    background: #f0fdf4;
  }
  .akr-page-btn.is-active {
    background: #046B26;
    border-color: #046B26;
    color: #ffffff;
  }
  .akr-page-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
  }

  .akr-reset-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    padding: 6px 14px;
    border-radius: 7px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #0f172a;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
  }
  .akr-reset-btn:hover {
    border-color: #046B26;
    color: #046B26;
  }

  @media (max-width: 991.98px) {
    .akr-summary-bar {
      grid-template-columns: repeat(2, 1fr);
    }
    .akr-summary-cell:nth-child(2) {
      border-right: none;
    }
    .akr-summary-cell:nth-child(1),
    .akr-summary-cell:nth-child(2) {
      border-bottom: 1px solid #e2e8f0;
    }
  }
  @media (max-width: 767.98px) {
    .akr-section {
      padding: 28px 0 52px;
    }
    .akr-summary-cell {
      padding: 14px 16px;
    }
    .akr-summary-value {
      font-size: 22px;
    }
    .akr-toolbar {
      padding: 12px 14px;
    }
    .akr-segmented {
      width: 100%;
      display: grid;
      grid-template-columns: 1fr 1fr;
    }
    .akr-seg-btn {
      text-align: center;
      padding: 7px 8px;
      font-size: 12px;
    }
    .akr-controls {
      width: 100%;
    }
    .akr-select,
    .akr-search {
      width: 100%;
      min-width: 0;
    }
    .akr-foot {
      padding: 12px 14px;
      flex-direction: column;
      align-items: stretch;
    }
    .akr-foot-right {
      justify-content: space-between;
    }
  }
</style>
@endpush

@section('content')
@include('layouts.frontend.components.breadcrumb-hero', [
    'pageKey' => 'akreditasi',
    'heroClass' => 'akreditasi-hero',
    'defaultTitle' => 'Akreditasi',
    'defaultSubtitle' => 'Penjaminan mutu pendidikan tinggi dan dokumen akreditasi resmi Universitas, Fakultas, serta Program Studi Universitas Ibnu Sina.',
    'defaultActive' => 'Akreditasi'
])

@php
  $totalCount = $allAkreditasis->count();
  $univCount = $allAkreditasis->where('tingkat', 'universitas')->count();
  $fakCount = $fakultasAkreditasis->count();
  $prodiCount = $prodiAkreditasis->count();

  // Semantic Web Structured Data (JSON-LD Schema.org untuk Google Search Engine)
  $schemaItems = [];
  foreach ($allAkreditasis as $idx => $ak) {
      $akDocUrl = $ak->link_gdrive ?: ($ak->file_sertifikat ? $ak->file_url : url()->current());
      $akTingkat = match($ak->tingkat) {
          'universitas' => 'Akreditasi Universitas',
          'fakultas'    => 'Akreditasi Fakultas',
          default       => 'Akreditasi Program Studi ' . ($ak->jenjang ?: 'S1'),
      };
      $schemaItems[] = [
          '@type' => 'ListItem',
          'position' => $idx + 1,
          'item' => [
              '@type' => 'EducationalOccupationalCredential',
              'name' => $ak->nama,
              'credentialCategory' => $akTingkat,
              'identifier' => $ak->nomor_sk ?: null,
              'description' => trim('Peringkat Akreditasi: ' . ($ak->peringkat ?: '-') . ' oleh ' . ($ak->lembaga ?: 'BAN-PT') . ($ak->masa_berlaku ? ' (Masa Berlaku: ' . $ak->masa_berlaku . ')' : '')),
              'recognizedBy' => [
                  '@type' => 'Organization',
                  'name' => $ak->lembaga ?: 'BAN-PT',
              ],
              'url' => $akDocUrl,
          ],
      ];
  }

  $akreditasiJsonLd = [
      '@context' => 'https://schema.org',
      '@type' => 'WebPage',
      'name' => 'Daftar Dokumen Akreditasi Universitas Ibnu Sina (UIS) Batam',
      'description' => 'Arsip resmi status akreditasi Universitas, Fakultas, dan Program Studi (S1 & S2) Universitas Ibnu Sina oleh BAN-PT dan Lembaga Akreditasi Mandiri.',
      'url' => url()->current(),
      'about' => [
          '@type' => 'CollegeOrUniversity',
          'name' => 'Universitas Ibnu Sina',
          'alternateName' => 'UIS Batam',
          'url' => url('/'),
      ],
      'mainEntity' => [
          '@type' => 'ItemList',
          'name' => 'Daftar Status Akreditasi Universitas Ibnu Sina',
          'numberOfItems' => $totalCount,
          'itemListElement' => $schemaItems,
      ],
  ];
@endphp

<script type="application/ld+json">{!! json_encode($akreditasiJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<section class="akr-section" aria-label="Daftar Dokumen Akreditasi Universitas Ibnu Sina">
  <div class="container">

    {{-- Ringkasan Angka (Dapat Diklik untuk Filter) --}}
    <div class="akr-summary-bar" data-aos="fade-up">
      <div class="akr-summary-cell is-selected" data-summary-filter="all" onclick="filterFromSummary('all')">
        <div class="akr-summary-label">Total Dokumen</div>
        <div class="akr-summary-value">{{ $totalCount }}</div>
        <div class="akr-summary-sub">SK Akreditasi Aktif</div>
      </div>
      <div class="akr-summary-cell" data-summary-filter="universitas" onclick="filterFromSummary('universitas')">
        <div class="akr-summary-label">Universitas</div>
        <div class="akr-summary-value">{{ $univCount }}</div>
        <div class="akr-summary-sub">Akreditasi Perguruan Tinggi</div>
      </div>
      <div class="akr-summary-cell" data-summary-filter="fakultas" onclick="filterFromSummary('fakultas')">
        <div class="akr-summary-label">Fakultas</div>
        <div class="akr-summary-value">{{ $fakCount }}</div>
        <div class="akr-summary-sub">Unit Pengelola Program</div>
      </div>
      <div class="akr-summary-cell" data-summary-filter="prodi" onclick="filterFromSummary('prodi')">
        <div class="akr-summary-label">Program Studi</div>
        <div class="akr-summary-value">{{ $prodiCount }}</div>
        <div class="akr-summary-sub">Jenjang Sarjana (S1) &amp; Magister (S2)</div>
      </div>
    </div>

    {{-- Header Editorial --}}
    <div class="akr-head" data-aos="fade-up">
      <div>
        <h2 class="akr-head-title" id="tableInfoTitle">Daftar Dokumen Akreditasi</h2>
        <p class="akr-head-sub">
          Arsip resmi status akreditasi Universitas, Fakultas, dan Program Studi (S1 &amp; S2) yang ditetapkan oleh BAN-PT dan Lembaga Akreditasi Mandiri.
        </p>
      </div>
      <div class="akr-head-count" id="tableRecordCount" aria-live="polite">
        Menampilkan {{ $totalCount }} dokumen
      </div>
    </div>

    {{-- Kontainer Interactive DataTable & Smart Search --}}
    <div class="akr-registry" data-aos="fade-up">
      <div class="akr-toolbar">
        <div class="akr-segmented" id="filterTingkatGroup" role="tablist" aria-label="Filter Tingkat Akreditasi">
          <button type="button" class="akr-seg-btn btn-table-filter active" data-tingkat="all" onclick="filterTableTingkat('all', this)">
            Semua <span class="akr-seg-count">({{ $totalCount }})</span>
          </button>
          <button type="button" class="akr-seg-btn btn-table-filter" data-tingkat="universitas" onclick="filterTableTingkat('universitas', this)">
            Universitas <span class="akr-seg-count">({{ $univCount }})</span>
          </button>
          <button type="button" class="akr-seg-btn btn-table-filter" data-tingkat="fakultas" onclick="filterTableTingkat('fakultas', this)">
            Fakultas <span class="akr-seg-count">({{ $fakCount }})</span>
          </button>
          <button type="button" class="akr-seg-btn btn-table-filter" data-tingkat="prodi" onclick="filterTableTingkat('prodi', this)">
            Program Studi <span class="akr-seg-count">({{ $prodiCount }})</span>
          </button>
        </div>

        <div class="akr-controls">
          <select id="filterLembagaSelect" class="form-select akr-select" onchange="filterTableLembaga(this.value)" aria-label="Filter Lembaga Akreditasi">
            <option value="all">Semua Lembaga</option>
            @foreach($lembagaList as $lembaga)
              <option value="{{ $lembaga }}">{{ $lembaga }}</option>
            @endforeach
          </select>

          <div class="akr-search">
            <i class="bi bi-search akr-search-icon"></i>
            <input type="text" id="searchTableInput" class="form-control" autocomplete="off" placeholder="Cari prodi, TI, K3, S2, SK, BAN-PT..." oninput="handleSmartSearch(this.value)" aria-label="Cari dokumen akreditasi">
            <button type="button" id="btnClearSearch" class="akr-search-clear" onclick="clearSmartSearch()" title="Bersihkan pencarian" aria-label="Bersihkan pencarian">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="akr-table" id="mainAkreditasiTable">
          <caption class="visually-hidden">Daftar resmi dokumen akreditasi Universitas, Fakultas, dan Program Studi Universitas Ibnu Sina (UIS) Batam</caption>
          <thead>
            <tr>
              <th scope="col" class="akr-col-no">No</th>
              <th scope="col" class="akr-th-sort" data-sort="nama" aria-sort="none" onclick="sortAkreditasiTable('nama', this)" style="min-width: 240px;">
                Entitas / Program Studi
                <span class="akr-sort-arrows"><span class="akr-arrow-up">&#9650;</span><span class="akr-arrow-down">&#9660;</span></span>
              </th>
              <th scope="col" class="akr-th-sort" data-sort="unit" aria-sort="none" onclick="sortAkreditasiTable('unit', this)" style="min-width: 175px;">
                Fakultas / Unit
                <span class="akr-sort-arrows"><span class="akr-arrow-up">&#9650;</span><span class="akr-arrow-down">&#9660;</span></span>
              </th>
              <th scope="col" class="akr-th-sort" data-sort="lembaga" aria-sort="none" onclick="sortAkreditasiTable('lembaga', this)" style="min-width: 115px;">
                Lembaga
                <span class="akr-sort-arrows"><span class="akr-arrow-up">&#9650;</span><span class="akr-arrow-down">&#9660;</span></span>
              </th>
              <th scope="col" class="akr-th-sort" data-sort="peringkat" aria-sort="none" onclick="sortAkreditasiTable('peringkat', this)" style="min-width: 120px;">
                Peringkat
                <span class="akr-sort-arrows"><span class="akr-arrow-up">&#9650;</span><span class="akr-arrow-down">&#9660;</span></span>
              </th>
              <th scope="col" class="akr-th-sort" data-sort="sk" aria-sort="none" onclick="sortAkreditasiTable('sk', this)" style="min-width: 225px;">
                Nomor SK &amp; Masa Berlaku
                <span class="akr-sort-arrows"><span class="akr-arrow-up">&#9650;</span><span class="akr-arrow-down">&#9660;</span></span>
              </th>
              <th scope="col" class="text-end pe-4" style="min-width: 155px;">Dokumen</th>
            </tr>
          </thead>
          <tbody id="akreditasiTableBody">
            @forelse($allAkreditasis as $index => $item)
              @php
                $isS2 = $item->jenjang === 'S2' || str_contains($item->nama, 'S2') || str_contains($item->nama, 'Magister');
                $tingkatLabel = match($item->tingkat) {
                  'universitas' => 'Universitas',
                  'fakultas'    => 'Fakultas',
                  default       => ($isS2 ? 'Magister (S2)' : 'Sarjana (S1)')
                };
                $unitLabel = ($item->kategori_label === 'Institusi' || $item->kategori_label === 'Institusi / Universitas')
                  ? 'Universitas'
                  : ($item->kategori_label ?: 'Universitas');

                $rankLower = strtolower(trim((string) $item->peringkat));
                $rankClass = match(true) {
                  str_contains($rankLower, 'unggul') || $rankLower === 'a' => 'is-unggul',
                  str_contains($rankLower, 'baik sekali') || $rankLower === 'b' => 'is-baik-sekali',
                  str_contains($rankLower, 'baik') || $rankLower === 'c' => 'is-baik',
                  default => 'is-neutral',
                };
                $rankWeight = match($rankClass) {
                  'is-unggul' => 4,
                  'is-baik-sekali' => 3,
                  'is-baik' => 2,
                  default => 1,
                };
              @endphp
              <tr class="akreditasi-row-item"
                  data-orig-order="{{ $index }}"
                  data-tingkat="{{ $item->tingkat }}"
                  data-lembaga="{{ $item->lembaga }}"
                  data-sort-nama="{{ strtolower($item->nama) }}"
                  data-sort-unit="{{ strtolower($unitLabel) }}"
                  data-sort-lembaga="{{ strtolower($item->lembaga) }}"
                  data-sort-peringkat="{{ $rankWeight }}"
                  data-sort-sk="{{ ($item->tahun_sk ?: '0000') . ' ' . strtolower($item->nomor_sk ?: '') }}"
                  data-search="{{ strtolower($item->nama . ' ' . $unitLabel . ' ' . $item->lembaga . ' ' . $item->peringkat . ' ' . $item->nomor_sk . ' ' . $item->masa_berlaku . ' ' . $item->tahun_sk . ' ' . $item->jenjang . ' ' . $tingkatLabel) }}">

                <td class="akr-col-no row-index-number">
                  {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                </td>

                <td>
                  <div class="akr-entity-name akr-hl-target">{{ $item->nama }}</div>
                  <div class="akr-entity-meta">
                    <span>{{ $tingkatLabel }}</span>
                    @if($item->tahun_sk)
                      <span class="akr-meta-sep">&middot;</span>
                      <span>SK {{ $item->tahun_sk }}</span>
                    @endif
                  </div>
                </td>

                <td>
                  <span class="akr-hl-target" style="color: #334155; font-weight: 500;">{{ $unitLabel }}</span>
                </td>

                <td>
                  <span class="akr-lembaga-text akr-hl-target">{{ $item->lembaga }}</span>
                </td>

                <td>
                  <span class="akr-rank {{ $rankClass }}">
                    <span class="akr-rank-dot"></span>
                    <span>{{ $item->peringkat }}</span>
                  </span>
                </td>

                <td>
                  <div class="akr-sk-num akr-hl-target" title="{{ $item->nomor_sk }}">{{ $item->nomor_sk ?: '-' }}</div>
                  <div class="akr-sk-valid">
                    <time>{{ $item->masa_berlaku ?: ($item->tahun_sk ? 'Tahun ' . $item->tahun_sk : 'Masih Berlaku') }}</time>
                  </div>
                </td>

                <td class="text-end pe-4" style="white-space: nowrap;">
                  @if($item->link_gdrive)
                    <a href="{{ $item->link_gdrive }}" target="_blank" rel="noopener noreferrer" class="akr-doc-btn" title="Buka dokumen akreditasi di Google Drive">
                      <span>Lihat Dokumen</span>
                      <i class="bi bi-arrow-up-right"></i>
                    </a>
                  @elseif($item->file_sertifikat)
                    <a href="{{ $item->file_url }}" target="_blank" rel="noopener noreferrer" class="akr-doc-btn" title="Unduh berkas sertifikat akreditasi">
                      <span>Lihat Dokumen</span>
                      <i class="bi bi-arrow-up-right"></i>
                    </a>
                  @else
                    <span class="akr-doc-none">Terakreditasi</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  Belum ada data dokumen akreditasi yang tersimpan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div id="noAkreditasiMatch" class="d-none text-center py-5 bg-white">
        <div class="fw-bold text-dark mb-1">Dokumen tidak ditemukan</div>
        <div class="text-muted small">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh dokumen akreditasi.</div>
        <button type="button" class="akr-reset-btn" onclick="resetAllAkreditasiFilters()">
          <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
        </button>
      </div>

      <div class="akr-foot">
        <div id="akrFootInfo">
          Dokumen akreditasi diperbarui berkala sesuai ketetapan BAN-PT &amp; LAM terkait.
        </div>
        <div class="akr-foot-right">
          <label class="akr-per-page" for="akrPerPageSelect">
            <span>Tampilkan</span>
            <select id="akrPerPageSelect" class="form-select form-select-sm" onchange="changePerPage(this.value)">
              <option value="10" selected>10</option>
              <option value="25">25</option>
              <option value="all">Semua</option>
            </select>
          </label>
          <nav class="akr-pagination" id="akrPaginationNav" aria-label="Navigasi halaman akreditasi"></nav>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
(function() {
  let currentTingkat = 'all';
  let currentLembaga = 'all';
  let currentQuery = '';
  let currentSortKey = null;
  let currentSortDir = 'asc';
  let currentPage = 1;
  let perPage = 10;

  // Peta sinonim & singkatan kampus agar pencarian semantik seperti Google
  const semanticSynonyms = {
    'ti': ['teknik informatika', 'informatika'],
    'if': ['teknik informatika'],
    'si': ['sistem informasi'],
    'k3': ['kesehatan dan keselamatan kerja', 'k3'],
    'kesling': ['kesehatan lingkungan'],
    'kesmas': ['kesehatan masyarakat'],
    'mm': ['magister manajemen'],
    'mnj': ['manajemen'],
    'akt': ['akuntansi'],
    'fst': ['fakultas sains dan teknologi', 'fst'],
    'feb': ['fakultas ekonomi dan bisnis', 'feb'],
    'fikes': ['fakultas ilmu kesehatan', 'fikes'],
    'pasca': ['pascasarjana', 'magister', 's2'],
    's1': ['s1', 'sarjana'],
    's2': ['s2', 'magister', 'pascasarjana'],
    'uis': ['universitas ibnu sina', 'uis'],
    'banpt': ['ban-pt'],
    'lam': ['lamemba', 'lam-infokom', 'lam-ptkes', 'lam teknik']
  };

  // Simpan teks asli untuk highlight aman
  const tbody = document.getElementById('akreditasiTableBody');
  const allRows = Array.from(document.querySelectorAll('.akreditasi-row-item'));
  allRows.forEach(row => {
    row.querySelectorAll('.akr-hl-target').forEach(el => {
      el.setAttribute('data-orig-text', el.textContent);
    });
  });

  function escapeHtml(str) {
    return str.replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  }

  function escapeRegex(str) {
    return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  function rowMatchesTokens(rowSearchText, tokens) {
    if (tokens.length === 0) return true;
    return tokens.every(tok => {
      if (rowSearchText.includes(tok)) return true;
      const syns = semanticSynonyms[tok];
      if (syns) {
        return syns.some(s => rowSearchText.includes(s));
      }
      return false;
    });
  }

  function applyHighlight(row, tokens) {
    const targets = row.querySelectorAll('.akr-hl-target');
    if (tokens.length === 0) {
      targets.forEach(el => {
        el.textContent = el.getAttribute('data-orig-text') || el.textContent;
      });
      return;
    }

    const highlightTerms = [];
    tokens.forEach(tok => {
      if (tok.length >= 2) highlightTerms.push(tok);
      if (semanticSynonyms[tok]) {
        semanticSynonyms[tok].forEach(s => { if (s.length >= 2) highlightTerms.push(s); });
      }
    });

    if (highlightTerms.length === 0) return;
    const uniqueTerms = [...new Set(highlightTerms)].sort((a, b) => b.length - a.length);
    const regex = new RegExp(`(${uniqueTerms.map(escapeRegex).join('|')})`, 'gi');

    targets.forEach(el => {
      const orig = el.getAttribute('data-orig-text') || el.textContent;
      const safe = escapeHtml(orig);
      el.innerHTML = safe.replace(regex, '<mark class="akr-hl">$1</mark>');
    });
  }

  function renderTable() {
    const tokens = currentQuery.toLowerCase().trim().split(/\s+/).filter(Boolean);

    // 1. Filter
    const matched = allRows.filter(row => {
      const matchTingkat = currentTingkat === 'all' || row.getAttribute('data-tingkat') === currentTingkat;
      const matchLembaga = currentLembaga === 'all' || row.getAttribute('data-lembaga') === currentLembaga;
      const matchSearch = rowMatchesTokens(row.getAttribute('data-search') || '', tokens);
      return matchTingkat && matchLembaga && matchSearch;
    });

    // 2. Sort
    if (currentSortKey) {
      matched.sort((a, b) => {
        const va = a.getAttribute('data-sort-' + currentSortKey) || '';
        const vb = b.getAttribute('data-sort-' + currentSortKey) || '';
        let cmp;
        if (currentSortKey === 'peringkat') {
          cmp = (parseInt(va, 10) || 0) - (parseInt(vb, 10) || 0);
        } else {
          cmp = va.localeCompare(vb, 'id', { numeric: true });
        }
        return currentSortDir === 'asc' ? cmp : -cmp;
      });
    } else {
      matched.sort((a, b) => parseInt(a.getAttribute('data-orig-order'), 10) - parseInt(b.getAttribute('data-orig-order'), 10));
    }

    // 3. Reorder DOM
    const matchedSet = new Set(matched);
    matched.forEach(row => tbody.appendChild(row));
    allRows.forEach(row => {
      if (!matchedSet.has(row)) {
        row.classList.add('d-none');
        applyHighlight(row, []);
      }
    });

    // 4. Paginate
    const totalMatched = matched.length;
    const effectivePerPage = perPage === 'all' ? Math.max(totalMatched, 1) : perPage;
    const totalPages = Math.max(1, Math.ceil(totalMatched / effectivePerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const startIdx = (currentPage - 1) * effectivePerPage;
    const endIdx = Math.min(startIdx + effectivePerPage, totalMatched);

    matched.forEach((row, idx) => {
      if (idx >= startIdx && idx < endIdx) {
        row.classList.remove('d-none');
        const numCell = row.querySelector('.row-index-number');
        if (numCell) numCell.textContent = String(idx + 1).padStart(2, '0');
        applyHighlight(row, tokens);
      } else {
        row.classList.add('d-none');
      }
    });

    // 5. Update counters & empty state
    const countEl = document.getElementById('tableRecordCount');
    if (countEl) {
      countEl.textContent = totalMatched === 0
        ? '0 dokumen ditemukan'
        : (totalPages > 1
            ? `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalMatched} dokumen`
            : `Menampilkan ${totalMatched} dokumen`);
    }

    const noMatchBox = document.getElementById('noAkreditasiMatch');
    if (noMatchBox) noMatchBox.classList.toggle('d-none', totalMatched > 0);

    // 6. Render pagination buttons
    const nav = document.getElementById('akrPaginationNav');
    if (nav) {
      if (totalPages <= 1) {
        nav.innerHTML = '';
      } else {
        let html = `<button type="button" class="akr-page-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="goToAkreditasiPage(${currentPage - 1})" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></button>`;
        for (let p = 1; p <= totalPages; p++) {
          html += `<button type="button" class="akr-page-btn ${p === currentPage ? 'is-active' : ''}" onclick="goToAkreditasiPage(${p})">${p}</button>`;
        }
        html += `<button type="button" class="akr-page-btn" ${currentPage === totalPages ? 'disabled' : ''} onclick="goToAkreditasiPage(${currentPage + 1})" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right"></i></button>`;
        nav.innerHTML = html;
      }
    }
  }

  window.filterFromSummary = function(tingkat) {
    const btn = document.querySelector(`.btn-table-filter[data-tingkat="${tingkat}"]`);
    window.filterTableTingkat(tingkat, btn);
  };

  window.filterTableTingkat = function(tingkat, btn) {
    currentTingkat = tingkat;
    currentPage = 1;

    document.querySelectorAll('.btn-table-filter').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    document.querySelectorAll('.akr-summary-cell').forEach(cell => {
      cell.classList.toggle('is-selected', cell.getAttribute('data-summary-filter') === tingkat);
    });

    const titleMap = {
      'all': 'Daftar Dokumen Akreditasi',
      'universitas': 'Dokumen Akreditasi Universitas',
      'fakultas': 'Dokumen Akreditasi Tingkat Fakultas',
      'prodi': 'Dokumen Akreditasi Program Studi (S1 & S2)'
    };
    const titleEl = document.getElementById('tableInfoTitle');
    if (titleEl) titleEl.textContent = titleMap[tingkat] || 'Daftar Dokumen Akreditasi';

    renderTable();
  };

  window.filterTableLembaga = function(lembaga) {
    currentLembaga = lembaga;
    currentPage = 1;
    renderTable();
  };

  window.handleSmartSearch = function(val) {
    currentQuery = val || '';
    currentPage = 1;
    const clearBtn = document.getElementById('btnClearSearch');
    if (clearBtn) clearBtn.classList.toggle('is-visible', currentQuery.trim().length > 0);
    renderTable();
  };

  window.clearSmartSearch = function() {
    const input = document.getElementById('searchTableInput');
    if (input) {
      input.value = '';
      input.focus();
    }
    window.handleSmartSearch('');
  };

  window.sortAkreditasiTable = function(key, thEl) {
    if (currentSortKey === key) {
      if (currentSortDir === 'asc') {
        currentSortDir = 'desc';
      } else {
        currentSortKey = null;
        currentSortDir = 'asc';
      }
    } else {
      currentSortKey = key;
      currentSortDir = (key === 'peringkat' || key === 'sk') ? 'desc' : 'asc';
    }

    document.querySelectorAll('.akr-th-sort').forEach(th => {
      th.classList.remove('is-sorted', 'is-asc', 'is-desc');
      th.setAttribute('aria-sort', 'none');
    });

    if (currentSortKey && thEl) {
      thEl.classList.add('is-sorted', currentSortDir === 'asc' ? 'is-asc' : 'is-desc');
      thEl.setAttribute('aria-sort', currentSortDir === 'asc' ? 'ascending' : 'descending');
    }

    currentPage = 1;
    renderTable();
  };

  window.changePerPage = function(val) {
    perPage = val === 'all' ? 'all' : parseInt(val, 10);
    currentPage = 1;
    renderTable();
  };

  window.goToAkreditasiPage = function(page) {
    currentPage = page;
    renderTable();
  };

  window.resetAllAkreditasiFilters = function() {
    currentLembaga = 'all';
    const sel = document.getElementById('filterLembagaSelect');
    if (sel) sel.value = 'all';
    const input = document.getElementById('searchTableInput');
    if (input) input.value = '';
    currentQuery = '';
    const clearBtn = document.getElementById('btnClearSearch');
    if (clearBtn) clearBtn.classList.remove('is-visible');
    window.filterFromSummary('all');
  };

  renderTable();
})();
</script>
@endsection
