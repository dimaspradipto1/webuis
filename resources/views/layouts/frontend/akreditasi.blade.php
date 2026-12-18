@extends('layouts.frontend.template')

@section('title', 'Akreditasi — Universitas Ibnu Sina')
@section('meta_description', 'Informasi resmi status dokumen akreditasi Universitas, Fakultas, dan Program Studi Universitas Ibnu Sina (UIS) oleh BAN-PT dan Lembaga Akreditasi Mandiri (LAM).')

@push('styles')
<style>
  .akr-section {
    background: #f8faf9;
    padding: 44px 0 72px;
  }

  /* Architectural Summary Strip (Single Unified Bar, Zero Pastel Blobs) */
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
    min-width: 165px;
  }
  .akr-select:focus {
    border-color: #046B26;
    box-shadow: 0 0 0 3px rgba(4, 107, 38, 0.1);
  }
  .akr-search {
    position: relative;
    min-width: 240px;
  }
  .akr-search i {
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
    padding-left: 34px;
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

  /* Editorial Data Table */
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

  /* Single Refined Status Tag (No Rainbow Badge Soup) */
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

  /* Registry Footer */
  .akr-foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    font-size: 12.5px;
    color: #64748b;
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
@endphp

<section class="akr-section">
  <div class="container">

    {{-- Ringkasan Angka (Satu Bar Arsitektural, Dapat Diklik untuk Filter) --}}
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
      <div class="akr-head-count" id="tableRecordCount">
        Menampilkan {{ $totalCount }} dokumen
      </div>
    </div>

    {{-- Kontainer Tabel & Filter Terpadu --}}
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
            <i class="bi bi-search"></i>
            <input type="search" id="searchTableInput" class="form-control" placeholder="Cari prodi, nomor SK, lembaga..." oninput="searchTable(this.value)">
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="akr-table" id="mainAkreditasiTable">
          <thead>
            <tr>
              <th class="akr-col-no">No</th>
              <th style="min-width: 240px;">Entitas / Program Studi</th>
              <th style="min-width: 175px;">Fakultas / Unit</th>
              <th style="min-width: 115px;">Lembaga</th>
              <th style="min-width: 120px;">Peringkat</th>
              <th style="min-width: 225px;">Nomor SK &amp; Masa Berlaku</th>
              <th class="text-end pe-4" style="min-width: 155px;">Dokumen</th>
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
              @endphp
              <tr class="akreditasi-row-item"
                  data-tingkat="{{ $item->tingkat }}"
                  data-lembaga="{{ $item->lembaga }}"
                  data-search="{{ strtolower($item->nama . ' ' . $unitLabel . ' ' . $item->lembaga . ' ' . $item->peringkat . ' ' . $item->nomor_sk . ' ' . $item->jenjang . ' ' . $tingkatLabel) }}">

                <td class="akr-col-no row-index-number">
                  {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                </td>

                <td>
                  <div class="akr-entity-name">{{ $item->nama }}</div>
                  <div class="akr-entity-meta">
                    <span>{{ $tingkatLabel }}</span>
                    @if($item->tahun_sk)
                      <span class="akr-meta-sep">&middot;</span>
                      <span>SK {{ $item->tahun_sk }}</span>
                    @endif
                  </div>
                </td>

                <td>
                  <span class="text-slate-700" style="color: #334155; font-weight: 500;">{{ $unitLabel }}</span>
                </td>

                <td>
                  <span class="akr-lembaga-text">{{ $item->lembaga }}</span>
                </td>

                <td>
                  <span class="akr-rank {{ $rankClass }}">
                    <span class="akr-rank-dot"></span>
                    <span>{{ $item->peringkat }}</span>
                  </span>
                </td>

                <td>
                  <div class="akr-sk-num" title="{{ $item->nomor_sk }}">{{ $item->nomor_sk ?: '-' }}</div>
                  <div class="akr-sk-valid">
                    {{ $item->masa_berlaku ?: ($item->tahun_sk ? 'Tahun ' . $item->tahun_sk : 'Masih Berlaku') }}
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
        <div class="text-muted small">Ubah kata kunci pencarian atau pilih filter tingkat dan lembaga yang berbeda.</div>
      </div>

      <div class="akr-foot">
        <div>Dokumen akreditasi diperbarui berkala sesuai ketetapan BAN-PT dan Lembaga Akreditasi Mandiri terkait.</div>
        <div class="fw-semibold" style="color: #334155;">Universitas Ibnu Sina (UIS) Batam</div>
      </div>
    </div>

  </div>
</section>

<script>
let currentTingkatFilter = 'all';
let currentLembagaFilter = 'all';

function filterFromSummary(tingkat) {
  const btn = document.querySelector(`.btn-table-filter[data-tingkat="${tingkat}"]`);
  filterTableTingkat(tingkat, btn);
}

function filterTableTingkat(tingkat, btn) {
  currentTingkatFilter = tingkat;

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
  if (titleEl) {
    titleEl.textContent = titleMap[tingkat] || 'Daftar Dokumen Akreditasi';
  }

  applyTableFilters();
}

function filterTableLembaga(lembaga) {
  currentLembagaFilter = lembaga;
  applyTableFilters();
}

function searchTable() {
  applyTableFilters();
}

function applyTableFilters() {
  const keyword = (document.getElementById('searchTableInput')?.value || '').toLowerCase().trim();
  const rows = document.querySelectorAll('.akreditasi-row-item');
  let visibleCount = 0;

  rows.forEach(row => {
    const rowTingkat = row.getAttribute('data-tingkat');
    const rowLembaga = row.getAttribute('data-lembaga');
    const rowSearch = row.getAttribute('data-search') || '';

    const matchTingkat = (currentTingkatFilter === 'all') || (rowTingkat === currentTingkatFilter);
    const matchLembaga = (currentLembagaFilter === 'all') || (rowLembaga === currentLembagaFilter);
    const matchSearch = (keyword === '') || rowSearch.includes(keyword);

    if (matchTingkat && matchLembaga && matchSearch) {
      row.classList.remove('d-none');
      visibleCount++;
      const indexEl = row.querySelector('.row-index-number');
      if (indexEl) {
        indexEl.textContent = String(visibleCount).padStart(2, '0');
      }
    } else {
      row.classList.add('d-none');
    }
  });

  const noMatchBox = document.getElementById('noAkreditasiMatch');
  const countBadge = document.getElementById('tableRecordCount');

  if (countBadge) {
    countBadge.textContent = 'Menampilkan ' + visibleCount + ' dokumen';
  }

  if (noMatchBox) {
    noMatchBox.classList.toggle('d-none', visibleCount > 0);
  }
}
</script>
@endsection
