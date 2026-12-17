@extends('layouts.frontend.template')

@section('title', ($item->judul ?? 'Kalender Akademik') . ' — Universitas Ibnu Sina')
@section('meta_description', Str::limit(strip_tags($item->subjudul ?? $item->deskripsi), 160))

@section('content')
<section class="py-4 py-md-5 kalender-page-section">
  <div class="container-xxl" style="max-width: 1340px;">

    @if(!$item->is_active)
      <div class="alert alert-warning border-0 rounded-3 shadow-sm p-3 mb-4 d-flex align-items-center gap-3">
        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
        <div class="small">
          <strong class="text-dark d-block">Kalender Akademik Dalam Proses Penyesuaian</strong>
          <span class="text-muted">Jadwal sedang dalam peninjauan resmi oleh Biro Administrasi Akademik Universitas Ibnu Sina.</span>
        </div>
      </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         FRAME UTAMA POSTER KALENDER AKADEMIK (ACUAN 12 BULAN)
    ═══════════════════════════════════════════════ --}}
    <div class="ka-poster-shell position-relative">

      {{-- Kop Header Kalender (Identitas UIS) --}}
      <div class="ka-kop-header">
        <div class="ka-kop-brand">
          <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo Universitas Ibnu Sina" class="ka-kop-logo">
          <div>
            <div class="ka-kop-univ-name">UNIVERSITAS IBNU SINA</div>
            <div class="ka-kop-univ-city">BATAM · KEPULAUAN RIAU</div>
          </div>
        </div>
        <div class="ka-kop-right text-md-end">
          <div class="ka-kop-title">KALENDER AKADEMIK</div>
          <div class="ka-kop-sub">KAMPUSNYA PROFESIONAL MUDA</div>
          <div class="ka-kop-address">Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau · info@uis.ac.id</div>
        </div>
      </div>

      {{-- Toolbar 2 Baris Persis Acuan: Baris 1 (Tab Kiri + Semester Kanan), Baris 2 (Banner Tahun Akademik) --}}
      <div class="ka-subtoolbar">
        <div class="ka-subtoolbar-top">
          {{-- Kapsul Tab Kiri --}}
          <div class="ka-tab-group" role="tablist">
            <button type="button" class="ka-tab-pill active" id="btnTabGrid" onclick="switchKaMode('grid')">
              <i class="bi bi-calendar3 me-1"></i> Pascasarjana (S2) &amp; Sarjana (S1)
            </button>
            <button type="button" class="ka-tab-pill" id="btnTabList" onclick="switchKaMode('list')">
              <i class="bi bi-list-ul me-1"></i> Daftar Jadwal Lengkap
            </button>
          </div>

          {{-- Kapsul Filter Semester Kanan --}}
          <div class="ka-semester-switcher" role="group" aria-label="Filter Semester">
            <span class="ka-semester-label">Semester:</span>
            <button type="button" class="ka-semester-btn active" data-semester="ganjil" onclick="switchKaSemester('ganjil')">
              Gasal (Sept - Feb)
            </button>
            <button type="button" class="ka-semester-btn" data-semester="genap" onclick="switchKaSemester('genap')">
              Genap (Mar - Agt)
            </button>
          </div>
        </div>

        {{-- Baris 2: Strip Tahun Akademik dengan Garis Aksen Emas Kiri --}}
        <div class="ka-subtoolbar-bottom">
          <div class="ka-year-badge" id="kaYearBadge">TAHUN AKADEMIK 2026 - 2027</div>
        </div>
      </div>

      {{-- MODE 1: GRID 12 BULAN (3 KOLOM x 4 BARIS, SEPTEMBER - AGUSTUS) --}}
      <div id="kaModeGrid" class="ka-grid-body">
        <div class="row g-3" id="kaTwelveMonthsGrid">
          {{-- Di-render otomatis via JS --}}
        </div>

        {{-- CARD KETERANGAN AKADEMIK (KIRI: LEGENDA WARNA VERTIKAL, KANAN: DETAIL JADWAL) --}}
        <div class="ka-keterangan-card mt-4" id="kaKeteranganSection">
          <div class="ka-keterangan-heading">KETERANGAN:</div>
          <div class="row g-3 align-items-start">
            {{-- Sisi Kiri: Daftar Keterangan Warna --}}
            <div class="col-12 col-lg-3">
              <div class="ka-color-legend-box" id="kaColorLegendList">
                {{-- Di-render otomatis via JS --}}
              </div>
            </div>
            {{-- Sisi Kanan: Kartu Rincian Jadwal per Kategori --}}
            <div class="col-12 col-lg-9">
              <div class="row g-3" id="kaKeteranganGrid">
                {{-- Di-render otomatis dari data agenda akademik aktif via JS --}}
              </div>
            </div>
          </div>
          <div class="ka-keterangan-footer">
            <div class="fw-bold text-dark">Catatan: Kalender akademik dapat berubah sewaktu-waktu dengan menyesuaikan situasi &amp; kondisi</div>
            <div class="text-muted mt-1">Biro Administrasi Akademik dan Kemahasiswaan (BAAK) · Universitas Ibnu Sina</div>
          </div>
        </div>
      </div>

      {{-- MODE 2: DAFTAR JADWAL LENGKAP (TABEL RAPI) --}}
      <div id="kaModeList" class="ka-grid-body d-none">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0 ka-list-table">
            <thead>
              <tr>
                <th style="width: 55px;" class="text-center">No</th>
                <th style="width: 190px;">Tanggal</th>
                <th>Kegiatan Akademik</th>
                <th style="width: 150px;">Kategori</th>
                <th style="width: 130px;">Semester</th>
              </tr>
            </thead>
            <tbody id="kaScheduleTableBody">
              {{-- Di-render via JS --}}
            </tbody>
          </table>
        </div>
      </div>

      {{-- Tombol Cepat Mengambang (Download Poster Kalender 12 Bulan PDF) di Pojok Kanan Bawah Frame --}}
      <div class="ka-floating-actions no-print">
        <button type="button" id="btnDownloadPosterPdf" class="ka-float-btn ka-float-download" onclick="downloadKalenderPosterPdf()" title="Unduh Poster Kalender Akademik 12 Bulan (PDF)">
          <i class="bi bi-download"></i>
        </button>
      </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         FILE PDF TERBARU & ARSIP (PERSIS ACUAN)
    ═══════════════════════════════════════════════ --}}
    <div class="ka-pdf-archive-box mt-4">
      <div class="row g-4">
        <div class="col-lg-6">
          <h6 class="ka-archive-heading">FILE PDF TERBARU :</h6>
          <ol class="ka-archive-list">
            @if($item->file_dokumen_url)
              <li>
                <a href="{{ $item->file_dokumen_url }}" target="_blank" rel="noopener noreferrer">
                  {{ $item->file_nama ?: ($item->judul ?: 'Kalender Akademik Tahun Akademik 2026/2027') }}
                </a>
                <span class="badge bg-success-subtle text-success ms-1" style="font-size: 10.5px;">Terbaru</span>
              </li>
            @endif

            @if(isset($kalenderPdfs) && $kalenderPdfs->count() > 0)
              @foreach($kalenderPdfs->take(3) as $pdf)
                <li>
                  <a href="{{ $pdf->download_url }}" target="_blank" rel="noopener noreferrer">
                    {{ $pdf->judul }}
                  </a>
                  @if($pdf->file_size)
                    <span class="text-muted small">({{ $pdf->file_size }})</span>
                  @endif
                </li>
              @endforeach
            @elseif(!$item->file_dokumen_url)
              <li class="text-muted">Dokumen PDF Kalender Akademik resmi sedang disiapkan oleh BAAK Universitas Ibnu Sina.</li>
            @endif
          </ol>
        </div>

        <div class="col-lg-6">
          <h6 class="ka-archive-heading">ARSIP &amp; KETERANGAN :</h6>
          @if(isset($kalenderPdfs) && $kalenderPdfs->count() > 3)
            <ol class="ka-archive-list">
              @foreach($kalenderPdfs->slice(3) as $arsip)
                <li>
                  <a href="{{ $arsip->download_url }}" target="_blank" rel="noopener noreferrer">
                    {{ $arsip->judul }}
                  </a>
                </li>
              @endforeach
            </ol>
          @elseif(!empty($item->deskripsi))
            <div class="text-secondary small" style="line-height: 1.75;">
              {!! $item->deskripsi !!}
            </div>
          @else
            <p class="text-muted small mb-0">
              Kalender Akademik ini memuat jadwal resmi perkuliahan, registrasi ulang, pengisian KRS, UTS, UAS, yudisium, dan wisuda di lingkungan Universitas Ibnu Sina.
            </p>
          @endif

          @if(!empty($item->link_url))
            <div class="mt-2">
              <a href="{{ $item->link_url }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-success text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Tautan Resmi BAAK UIS
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</section>

{{-- MODAL DETAIL KEGIATAN TANGGAL --}}
<div class="modal fade" id="kaEventModal" tabindex="-1" aria-labelledby="kaEventModalLabel" aria-hidden="true" style="z-index: 1065;">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 border-0 shadow-lg">
      <div class="modal-header border-bottom py-3 px-4" style="background: #046B26; color: #fff;">
        <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="kaEventModalLabel">
          <i class="bi bi-calendar-event text-warning"></i>
          <span id="kaModalDateTitle">Detail Kegiatan Akademik</span>
        </h6>
        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4 bg-white" id="kaModalBody">
        {{-- Diisi via JS --}}
      </div>
      <div class="modal-footer border-top py-2 px-4 bg-light">
        <button type="button" class="btn btn-sm btn-outline-secondary px-3 fw-semibold" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<style>
.kalender-page-section {
  background-color: #f4f6f8;
  min-height: 80vh;
}
.ka-top-label {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: 0.4px;
  color: #1e293b;
  text-transform: uppercase;
}

/* Poster Shell */
.ka-poster-shell {
  background: #ffffff;
  border: 1px solid #d8e2dc;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 12px 34px rgba(15, 23, 42, 0.08);
}

/* Kop Header UIS */
.ka-kop-header {
  background: linear-gradient(135deg, #034e1c 0%, #046B26 60%, #0a7d30 100%);
  border-bottom: 5px solid #FED802;
  padding: 32px 36px;
  min-height: 136px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  color: #ffffff;
}
.ka-kop-brand {
  display: flex;
  align-items: center;
  gap: 18px;
}
.ka-kop-logo {
  width: 82px;
  height: 82px;
  object-fit: contain;
  background: #ffffff;
  padding: 6px;
  border-radius: 14px;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
}
.ka-kop-univ-sub {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
  color: #FED802;
  line-height: 1.1;
}
.ka-kop-univ-name {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: clamp(22px, 2.4vw, 28px);
  font-weight: 800;
  letter-spacing: 0.5px;
  color: #ffffff;
  line-height: 1.15;
}
.ka-kop-univ-city {
  font-size: 11.5px;
  letter-spacing: 1.6px;
  color: rgba(255, 255, 255, 0.88);
  margin-top: 4px;
}
.ka-kop-title {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: clamp(24px, 2.8vw, 32px);
  font-weight: 800;
  color: #FED802;
  letter-spacing: 0.8px;
  line-height: 1.1;
}
.ka-kop-sub {
  font-size: 13px;
  font-weight: 700;
  color: #ffffff;
  letter-spacing: 0.5px;
  margin-top: 5px;
}
.ka-kop-address {
  font-size: 12px;
  color: rgba(255, 255, 255, 0.85);
  margin-top: 3px;
}

/* Sub Toolbar (2 Baris Persis Acuan) */
.ka-subtoolbar {
  background: #f8faf9;
  border-bottom: 1px solid #e2e8f0;
  padding: 16px 24px 14px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.ka-subtoolbar-top {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.ka-subtoolbar-bottom {
  display: flex;
  align-items: center;
}
.ka-tab-group {
  display: inline-flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 4px;
  background: #ffffff;
  border: 1px solid #d1d5db;
  border-radius: 999px;
  padding: 4px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
}
.ka-tab-pill {
  border: none;
  background: transparent;
  color: #334155;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13px;
  font-weight: 700;
  padding: 7px 16px;
  border-radius: 999px;
  cursor: pointer;
  transition: all 0.2s ease;
}
.ka-tab-pill:hover {
  color: #046B26;
  background: #f0fdf4;
}
.ka-tab-pill.active {
  background: #046B26;
  color: #ffffff;
  box-shadow: 0 3px 10px rgba(4, 107, 38, 0.22);
}
.ka-year-badge {
  background: #046B26;
  color: #ffffff;
  border-left: 4px solid #FED802;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: 0.7px;
  padding: 9px 22px;
  border-radius: 6px;
  box-shadow: 0 4px 12px rgba(4, 107, 38, 0.18);
  text-transform: uppercase;
}

/* Semester Switcher Pill */
.ka-semester-switcher {
  display: inline-flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 4px;
  background: #ffffff;
  border: 1px solid #fde68a;
  border-radius: 999px;
  padding: 4px 6px 4px 14px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
}
.ka-semester-label {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 12.5px;
  font-weight: 800;
  color: #046B26;
  margin-right: 4px;
}
.ka-semester-btn {
  border: none;
  background: transparent;
  color: #334155;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 12.5px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 999px;
  cursor: pointer;
  transition: all 0.2s ease;
}
.ka-semester-btn:hover {
  color: #046B26;
  background: #f0fdf4;
}
.ka-semester-btn.active {
  background: #FED802;
  color: #034e1c;
  font-weight: 800;
}

/* Legend Bar */
.ka-legend-bar {
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 10px 24px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
}
.ka-legend-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 6px;
  border: 1px solid #e2e8f0;
  background: #ffffff;
  font-size: 11.5px;
  font-weight: 600;
  color: #1e293b;
  cursor: pointer;
  user-select: none;
  transition: all 0.15s ease;
}
.ka-legend-chip.is-dimmed {
  opacity: 0.4;
  text-decoration: line-through;
}
.ka-legend-swatch {
  width: 12px;
  height: 12px;
  border-radius: 3px;
  display: inline-block;
  border: 1px solid rgba(0, 0, 0, 0.12);
}

/* 12-Month Grid Body */
.ka-grid-body {
  padding: 20px 22px 26px;
  background: #ffffff;
}

/* Month Card (Desain Persis Acuan Leaf-Corner & Bingkai Hijau) */
.ka-month-card {
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  overflow: hidden;
  background: #ffffff;
  height: 100%;
  display: flex;
  flex-direction: column;
  padding: 10px 10px 8px;
  box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
}
.ka-month-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 2px 2px 8px;
  background: #ffffff;
}
.ka-month-title-group {
  display: flex;
  align-items: center;
  gap: 7px;
}
.ka-month-num-badge {
  background: #dc2626;
  color: #ffffff;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 12px;
  font-weight: 800;
  padding: 3px 7px;
  border-radius: 5px;
  line-height: 1.1;
}
.ka-month-name {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 16px;
  font-weight: 900;
  color: #046B26;
  letter-spacing: 0.6px;
  text-transform: uppercase;
}
.ka-month-year {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 16px;
  font-weight: 900;
  color: #046B26;
}

/* 7 Kotak Nama Hari Terpisah dengan Garis Atas */
.ka-weekdays-row {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 3px;
  margin-bottom: 5px;
}
.ka-weekdays-row div {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-top: 3px solid #046B26;
  border-radius: 4px;
  color: #046B26;
  text-align: center;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 8px;
  font-weight: 800;
  padding: 4px 1px;
  letter-spacing: 0.2px;
  text-transform: uppercase;
}
.ka-weekdays-row div:first-child,
.ka-weekdays-row div:last-child {
  border-top-color: #dc2626;
  color: #dc2626;
}

/* Bingkai Hijau Grid Tanggal & Sel Sudut Daun */
.ka-days-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  background: #8cc63f;
  padding: 5px;
  gap: 4px;
  border-radius: 9px;
}
.ka-day-cell {
  background: #ffffff;
  aspect-ratio: 1 / 0.92;
  min-height: 36px;
  border-radius: 12px 0 12px 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 16px;
  font-weight: 900;
  color: #0f172a;
  position: relative;
  transition: transform 0.15s ease, filter 0.15s ease;
}
.ka-day-cell.is-other-month {
  color: #9ca3af;
  background: #e9ecef;
  font-weight: 800;
}
.ka-day-cell.is-sunday:not(.is-other-month) {
  background: #ffffff;
  color: #dc2626;
}
.ka-day-cell.is-saturday:not(.is-other-month) {
  background: #ef0000;
  color: #ffffff;
}
.ka-day-cell.has-event {
  cursor: pointer;
}
.ka-day-cell.has-event:hover {
  transform: scale(1.06);
  filter: brightness(0.95);
  z-index: 2;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
}
.ka-day-cell.is-today {
  box-shadow: inset 0 0 0 2.5px #034e1c;
}
.ka-day-multi-dot {
  position: absolute;
  bottom: 2px;
  left: 4px;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: rgba(15, 23, 42, 0.7);
}
.ka-day-toga-icon {
  position: absolute;
  top: 2px;
  right: 3px;
  font-size: 10px;
  line-height: 1;
  color: #FED802;
  filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.35));
  pointer-events: none;
}
.ka-color-legend-square {
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Footnotes 2-Kolom Kotak Putih di Bawah Tiap Bulan (Persis Acuan) */
.ka-month-notes {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 4px;
  margin-top: 7px;
  flex-grow: 1;
  align-content: start;
}
.ka-note-item {
  background: #ffffff;
  border: 1px solid #eef2f6;
  border-radius: 5px;
  padding: 4px 6px;
  font-size: 9.5px;
  line-height: 1.35;
  color: #b91c1c;
  font-weight: 600;
  display: flex;
  align-items: flex-start;
  gap: 4px;
  cursor: pointer;
  transition: background-color 0.15s ease, border-color 0.15s ease;
}
.ka-note-item:hover {
  background: #f0fdf4;
  border-color: #8cc63f;
}
.ka-note-dot {
  width: 6px;
  height: 6px;
  border-radius: 2px;
  margin-top: 3px;
  flex-shrink: 0;
}
.ka-note-empty {
  grid-column: 1 / -1;
  color: #94a3b8;
  font-style: italic;
  font-size: 10px;
  padding: 3px 2px;
}

/* Card Keterangan Akademik di Bawah Grid Kalender (Persis Acuan) */
.ka-keterangan-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 20px 22px 18px;
  box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
}
.ka-keterangan-heading {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: 0.6px;
  color: #046B26;
  margin-bottom: 14px;
  text-transform: uppercase;
}
.ka-color-legend-box {
  background: #fafcfb;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 14px 16px;
  display: flex;
  flex-direction: column;
  gap: 11px;
}
.ka-color-legend-row {
  display: flex;
  align-items: center;
  gap: 12px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 12.5px;
  font-weight: 600;
  color: #1e293b;
}
.ka-color-legend-square {
  width: 24px;
  height: 24px;
  border-radius: 5px;
  flex-shrink: 0;
  border: 1px solid rgba(15, 23, 42, 0.16);
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
}
.ka-ket-box {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-left-width: 4px;
  border-radius: 8px;
  padding: 12px 14px;
  height: 100%;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
}
.ka-ket-box-head {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 8px;
}
.ka-ket-swatch {
  width: 15px;
  height: 15px;
  border-radius: 4px;
  flex-shrink: 0;
  border: 1px solid rgba(15, 23, 42, 0.14);
}
.ka-ket-title {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13px;
  font-weight: 800;
  color: #0f172a;
}
.ka-ket-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 5px;
}
.ka-ket-list li {
  font-size: 12px;
  line-height: 1.5;
  color: #334155;
  padding-left: 12px;
  position: relative;
  cursor: pointer;
}
.ka-ket-list li::before {
  content: "▪";
  position: absolute;
  left: 0;
  top: 0;
  color: #046B26;
  font-weight: 700;
}
.ka-ket-list li:hover {
  color: #046B26;
}
.ka-keterangan-footer {
  margin-top: 18px;
  padding-top: 14px;
  border-top: 1px solid #e2e8f0;
  text-align: center;
  font-size: 12px;
}

/* Table List Mode */
.ka-list-table thead th {
  background: #046B26;
  color: #ffffff;
  font-size: 12.5px;
  font-weight: 700;
}
.ka-list-table tbody td {
  font-size: 13px;
}

/* Floating Actions */
.ka-floating-actions {
  position: absolute;
  right: 16px;
  bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  z-index: 10;
}
.ka-float-btn {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  border: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  color: #ffffff;
  box-shadow: 0 6px 18px rgba(15, 23, 42, 0.25);
  cursor: pointer;
  text-decoration: none;
  transition: transform 0.2s ease, opacity 0.2s ease;
}
.ka-float-btn:hover {
  transform: scale(1.08);
  color: #ffffff;
}
.ka-float-print {
  background: #046B26;
}
.ka-float-download {
  background: #dc2626;
}

/* File PDF Terbaru & Arsip Section */
.ka-pdf-archive-box {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 24px 28px;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.ka-archive-heading {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 12.5px;
  font-weight: 800;
  letter-spacing: 0.5px;
  color: #0f172a;
  margin-bottom: 10px;
}
.ka-archive-list {
  padding-left: 18px;
  margin-bottom: 0;
  font-size: 13.5px;
  line-height: 1.9;
}
.ka-archive-list a {
  color: #046B26;
  font-weight: 600;
  text-decoration: none;
}
.ka-archive-list a:hover {
  text-decoration: underline;
}

@media (max-width: 767.98px) {
  .ka-poster-shell {
    border-radius: 12px;
  }
  .ka-kop-header {
    padding: 18px 16px;
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }
  .ka-kop-logo {
    width: 60px;
    height: 60px;
    padding: 5px;
  }
  .ka-kop-univ-name {
    font-size: 17px;
  }
  .ka-kop-univ-city {
    font-size: 10.5px;
  }
  .ka-kop-right {
    width: 100%;
    text-align: left !important;
    border-top: 1px solid rgba(255, 255, 255, 0.16);
    padding-top: 10px;
  }
  .ka-kop-title {
    font-size: 19px;
  }
  .ka-kop-sub {
    font-size: 11px;
  }
  .ka-kop-address {
    font-size: 10.5px;
    line-height: 1.45;
  }
  .ka-subtoolbar {
    padding: 12px 14px;
    gap: 10px;
  }
  .ka-subtoolbar-top {
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }
  .ka-tab-group {
    width: 100%;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 4px;
    padding: 5px;
  }
  .ka-tab-pill {
    width: 100%;
    text-align: center;
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 12.5px;
  }
  .ka-semester-switcher {
    width: 100%;
    border-radius: 12px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
    padding: 6px;
  }
  .ka-semester-label {
    grid-column: 1 / -1;
    text-align: center;
    margin-right: 0;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding-top: 2px;
  }
  .ka-semester-btn {
    width: 100%;
    text-align: center;
    border-radius: 8px;
    padding: 8px 6px;
    font-size: 12px;
  }
  .ka-subtoolbar-bottom {
    width: 100%;
  }
  .ka-year-badge {
    width: 100%;
    text-align: center;
    font-size: 11.5px;
    letter-spacing: 0.4px;
    padding: 9px 12px;
    line-height: 1.4;
  }
  .ka-grid-body {
    padding: 14px 12px 22px;
  }
  .ka-keterangan-card {
    padding: 14px 12px;
  }
  .ka-pdf-archive-box {
    padding: 14px 16px;
  }
  .ka-floating-download {
    width: 44px;
    height: 44px;
    right: 12px;
    bottom: 12px;
    font-size: 18px;
  }
}

@media print {
  .no-print, header, footer, .kalender-hero, .ka-subtoolbar, .ka-pdf-archive-box {
    display: none !important;
  }
  .ka-poster-shell {
    border: none;
    box-shadow: none;
  }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js" defer></script>
<script>
const rawAgendaData = @json($agendaItems);

// Palet 9 warna dengan karakter berbeda dan kontras yang jelas
const categoryConfigs = {
  'Perkuliahan':    { bg: '#F9C74F', solidBg: '#F9C74F', text: '#0F172A', badgeBg: '#D99B00', label: 'Perkuliahan Aktif' },
  'Registrasi':     { bg: '#4361EE', solidBg: '#4361EE', text: '#FFFFFF', badgeBg: '#4361EE', label: 'Registrasi & KRS' },
  'Ujian':          { bg: '#F3722C', solidBg: '#F3722C', text: '#FFFFFF', badgeBg: '#F3722C', label: 'Ujian (UTS / UAS)' },
  'UjianSusulan':   { bg: '#F72585', solidBg: '#F72585', text: '#FFFFFF', badgeBg: '#F72585', label: 'UTS / UAS Susulan' },
  'SemesterAntara': { bg: '#8338EC', solidBg: '#8338EC', text: '#FFFFFF', badgeBg: '#8338EC', label: 'Semester Antara' },
  'Wisuda':         { bg: '#3A0CA3', solidBg: '#3A0CA3', text: '#FFFFFF', badgeBg: '#3A0CA3', label: 'Wisuda / Yudisium' },
  'Akademik':       { bg: '#2A9D8F', solidBg: '#2A9D8F', text: '#FFFFFF', badgeBg: '#2A9D8F', label: 'Kegiatan Akademik' },
  'Kemahasiswaan':  { bg: '#168AAD', solidBg: '#168AAD', text: '#FFFFFF', badgeBg: '#168AAD', label: 'Kemahasiswaan' },
  'Libur':          { bg: '#E63946', solidBg: '#E63946', text: '#FFFFFF', badgeBg: '#E63946', label: 'Libur / Cuti' }
};

function resolveEventCategory(ev) {
  const title = (ev && ev.kegiatan ? ev.kegiatan : '').toLowerCase();
  if (title.includes('susulan')) return 'UjianSusulan';
  if (title.includes('semester antara')) return 'SemesterAntara';
  if (title.includes('wisuda') || title.includes('yudisium')) return 'Wisuda';
  return (ev && categoryConfigs[ev.kategori]) ? ev.kategori : 'Akademik';
}

const monthNamesUpper = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
const monthNamesId = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const shortDays = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];

let selectedStartYear = 2026;
let selectedSemester = 'ganjil'; // 'ganjil' | 'genap'
let activeCategories = new Set(Object.keys(categoryConfigs));

function detectDefaultAcademicYear() {
  if (!Array.isArray(rawAgendaData) || rawAgendaData.length === 0) return 2026;
  const years = rawAgendaData
    .map(ev => parseInt((ev.tanggal_mulai || '').substring(0, 4), 10))
    .filter(y => !isNaN(y) && y >= 2024 && y <= 2030);
  if (years.length === 0) return 2026;
  const minY = Math.min(...years);
  return minY;
}

function formatDateKey(year, monthIndex, day) {
  return `${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}

function formatIdDate(dateStr) {
  if (!dateStr) return '-';
  const parts = dateStr.split('-');
  if (parts.length !== 3) return dateStr;
  const d = parseInt(parts[2], 10);
  const m = parseInt(parts[1], 10) - 1;
  const y = parts[0];
  return `${d} ${monthNamesId[m] || ''} ${y}`;
}

function getFilteredEvents() {
  return (rawAgendaData || []).filter(ev => {
    const cat = resolveEventCategory(ev);
    return activeCategories.has(cat);
  });
}

function getEventsOnDate(dateKey, events) {
  return events.filter(ev => {
    const start = ev.tanggal_mulai || '';
    const end = ev.tanggal_selesai || start;
    return dateKey >= start && dateKey <= end;
  });
}

function renderLegendBar() {
  const bar = document.getElementById('kaLegendBar');
  if (!bar) return;
  bar.innerHTML = '';

  Object.keys(categoryConfigs).forEach(key => {
    const conf = categoryConfigs[key];
    const active = activeCategories.has(key);
    const chip = document.createElement('button');
    chip.type = 'button';
    chip.className = `ka-legend-chip ${active ? '' : 'is-dimmed'}`;
    chip.onclick = () => {
      if (activeCategories.has(key) && activeCategories.size > 1) {
        activeCategories.delete(key);
      } else {
        activeCategories.add(key);
      }
      renderLegendBar();
      renderTwelveMonths();
      renderScheduleTable();
    };
    chip.innerHTML = `<span class="ka-legend-swatch" style="background:${conf.bg};"></span><span>${conf.label}</span>`;
    bar.appendChild(chip);
  });

  if (activeCategories.size < Object.keys(categoryConfigs).length) {
    const resetBtn = document.createElement('button');
    resetBtn.type = 'button';
    resetBtn.className = 'btn btn-link btn-sm text-success fw-bold text-decoration-none p-0 ms-1';
    resetBtn.style.fontSize = '11.5px';
    resetBtn.textContent = 'Tampilkan Semua';
    resetBtn.onclick = () => {
      activeCategories = new Set(Object.keys(categoryConfigs));
      renderLegendBar();
      renderTwelveMonths();
      renderScheduleTable();
    };
    bar.appendChild(resetBtn);
  }
}

function renderTwelveMonths() {
  const grid = document.getElementById('kaTwelveMonthsGrid');
  if (!grid) return;
  grid.innerHTML = '';

  const events = getFilteredEvents();
  const today = new Date();
  const todayKey = formatDateKey(today.getFullYear(), today.getMonth(), today.getDate());

  // Urutan Tahun Akademik: September (01) -> Agustus (12)
  const ganjilMonths = [
    { year: selectedStartYear, month: 8, orderNum: '01' },
    { year: selectedStartYear, month: 9, orderNum: '02' },
    { year: selectedStartYear, month: 10, orderNum: '03' },
    { year: selectedStartYear, month: 11, orderNum: '04' },
    { year: selectedStartYear + 1, month: 0, orderNum: '05' },
    { year: selectedStartYear + 1, month: 1, orderNum: '06' },
  ];
  const genapMonths = [
    { year: selectedStartYear + 1, month: 2, orderNum: '07' },
    { year: selectedStartYear + 1, month: 3, orderNum: '08' },
    { year: selectedStartYear + 1, month: 4, orderNum: '09' },
    { year: selectedStartYear + 1, month: 5, orderNum: '10' },
    { year: selectedStartYear + 1, month: 6, orderNum: '11' },
    { year: selectedStartYear + 1, month: 7, orderNum: '12' },
  ];
  const monthsSequence = selectedSemester === 'ganjil'
    ? ganjilMonths
    : (selectedSemester === 'genap' ? genapMonths : [...ganjilMonths, ...genapMonths]);

  const topLabel = document.getElementById('kaTopLabel');
  const yearBadge = document.getElementById('kaYearBadge');
  const semSuffix = selectedSemester === 'ganjil'
    ? ' — SEMESTER GASAL (SEPT - FEB)'
    : (selectedSemester === 'genap' ? ' — SEMESTER GENAP (MAR - AGT)' : '');
  if (topLabel) topLabel.textContent = `KALENDER AKADEMIK ${selectedStartYear}/${selectedStartYear + 1}:`;
  if (yearBadge) yearBadge.textContent = `TAHUN AKADEMIK ${selectedStartYear} - ${selectedStartYear + 1}${semSuffix}`;

  monthsSequence.forEach(({ year, month, orderNum }) => {
    const col = document.createElement('div');
    col.className = 'col-12 col-md-6 col-lg-4';

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const prevMonthDays = new Date(year, month, 0).getDate();
    const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

    let daysHtml = '';
    const monthEventsMap = new Map();

    for (let cell = 0; cell < totalCells; cell++) {
      let dayNum, cellYear = year, cellMonth = month, isOther = false;

      if (cell < firstDay) {
        dayNum = prevMonthDays - firstDay + cell + 1;
        cellMonth = month - 1;
        if (cellMonth < 0) { cellMonth = 11; cellYear = year - 1; }
        isOther = true;
      } else if (cell >= firstDay + daysInMonth) {
        dayNum = cell - (firstDay + daysInMonth) + 1;
        cellMonth = month + 1;
        if (cellMonth > 11) { cellMonth = 0; cellYear = year + 1; }
        isOther = true;
      } else {
        dayNum = cell - firstDay + 1;
      }

      const dateKey = formatDateKey(cellYear, cellMonth, dayNum);
      const dayOfWeek = cell % 7;
      const dayEvents = isOther ? [] : getEventsOnDate(dateKey, events);

      dayEvents.forEach(ev => {
        const uniqKey = `${ev.tanggal_mulai}|${ev.kegiatan}`;
        if (!monthEventsMap.has(uniqKey)) monthEventsMap.set(uniqKey, ev);
      });

      let styleAttr = '';
      let classes = ['ka-day-cell'];
      if (isOther) classes.push('is-other-month');
      if (dayOfWeek === 0) classes.push('is-sunday');
      if (dayOfWeek === 6) classes.push('is-saturday');
      if (!isOther && dateKey === todayKey) classes.push('is-today');

      let multiDot = '';
      let togaIcon = '';
      let titleAttr = '';
      let onclickAttr = '';

      if (dayEvents.length > 0) {
        classes.push('has-event');
        const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);

        // Prioritaskan event 1 hari / khusus (mis. Wisuda, Libur, Ujian) agar tidak tenggelam oleh rentang panjang
        const sortedDayEvents = [...dayEvents].sort((a, b) => {
          const spanA = (a.tanggal_selesai || a.tanggal_mulai || '') === (a.tanggal_mulai || '') ? 0 : 1;
          const spanB = (b.tanggal_selesai || b.tanggal_mulai || '') === (b.tanggal_mulai || '') ? 0 : 1;
          return spanA - spanB;
        });

        const hasWisuda = sortedDayEvents.some(ev => {
          const cat = (ev.kategori || '').toLowerCase();
          const title = (ev.kegiatan || '').toLowerCase();
          return cat === 'wisuda' || title.includes('wisuda') || title.includes('yudisium');
        });
        if (hasWisuda) {
          togaIcon = '<i class="bi bi-mortarboard-fill ka-day-toga-icon" aria-hidden="true"></i>';
        }

        const primaryEv = sortedDayEvents[0];
        const isSingleDaySpecial = (primaryEv.tanggal_selesai || primaryEv.tanggal_mulai) === primaryEv.tanggal_mulai
          || primaryEv.kategori === 'Wisuda'
          || primaryEv.kategori === 'Libur';

        // Pertahankan ritme warna weekend (Minggu putih-merah, Sabtu merah-putih) seperti acuan AMIKOM
        // kecuali untuk agenda khusus 1 hari / Wisuda
        if (!isWeekend || isSingleDaySpecial || hasWisuda) {
          const cat1 = resolveEventCategory(primaryEv);
          const conf1 = categoryConfigs[cat1] || categoryConfigs['Akademik'];
          const cat2 = sortedDayEvents.length > 1 ? resolveEventCategory(sortedDayEvents[1]) : null;
          if (cat2 && cat2 !== cat1) {
            const conf2 = categoryConfigs[cat2] || categoryConfigs['Akademik'];
            const c1 = conf1.solidBg || (conf1.bg.startsWith('#') ? conf1.bg : '#FFD600');
            const c2 = conf2.solidBg || (conf2.bg.startsWith('#') ? conf2.bg : '#EA580C');
            styleAttr = `style="background:linear-gradient(135deg, ${c1} 50%, ${c2} 50%);color:${conf1.text};"`;
          } else {
            const bgProp = conf1.bg.includes('gradient') ? `background:${conf1.bg}` : `background-color:${conf1.bg}`;
            styleAttr = `style="${bgProp};color:${conf1.text};"`;
          }
        }

        titleAttr = `title="${sortedDayEvents.map(e => e.kegiatan).join(' · ').replace(/"/g, '&quot;')}"`;
        onclickAttr = `onclick="openKaDateModal('${dateKey}')"`;
        if (dayEvents.length > 1) {
          multiDot = '<span class="ka-day-multi-dot"></span>';
        }
      }

      daysHtml += `<div class="${classes.join(' ')}" ${styleAttr} ${titleAttr} ${onclickAttr}>${dayNum}${togaIcon}${multiDot}</div>`;
    }

    // Catatan di bawah kalender bulan HANYA untuk hari libur nasional / kalender pemerintah
    const holidayNotes = Array.from(monthEventsMap.values())
      .filter(ev => {
        const cat = (ev.kategori || '').toLowerCase();
        const title = (ev.kegiatan || '').toLowerCase();
        return cat === 'libur'
          || title.includes('libur')
          || title.includes('cuti bersama')
          || title.includes('hari raya')
          || title.includes('natal')
          || title.includes('tahun baru')
          || title.includes('idul')
          || title.includes('nyepi')
          || title.includes('waisak')
          || title.includes('kemerdekaan');
      })
      .sort((a, b) => (a.tanggal_mulai || '').localeCompare(b.tanggal_mulai || ''));

    let notesHtml = '';
    if (holidayNotes.length > 0) {
      notesHtml = `<div class="ka-month-notes">` + holidayNotes.map(ev => {
        const startDay = parseInt((ev.tanggal_mulai || '').split('-')[2] || '1', 10);
        const endStr = ev.tanggal_selesai || ev.tanggal_mulai;
        const endDay = parseInt((endStr || '').split('-')[2] || startDay, 10);
        const dateLabel = ev.tanggal_mulai === endStr
          ? `${startDay} ${monthNamesId[month]}`
          : `${startDay}–${endDay} ${monthNamesId[month]}`;
        const safeKey = (ev.tanggal_mulai || '').replace(/'/g, '');
        return `
          <div class="ka-note-item" onclick="openKaDateModal('${safeKey}')">
            <span><strong>${dateLabel}:</strong> ${ev.kegiatan}</span>
          </div>`;
      }).join('') + `</div>`;
    }

    col.innerHTML = `
      <div class="ka-month-card">
        <div class="ka-month-header">
          <div class="ka-month-title-group">
            <span class="ka-month-num-badge">${orderNum}</span>
            <span class="ka-month-name">${monthNamesUpper[month]}</span>
          </div>
          <span class="ka-month-year">${year}</span>
        </div>
        <div class="ka-weekdays-row">
          ${shortDays.map(d => `<div>${d}</div>`).join('')}
        </div>
        <div class="ka-days-grid">
          ${daysHtml}
        </div>
        ${notesHtml}
      </div>
    `;

    grid.appendChild(col);
  });

  renderKeteranganCards();
}

function renderKeteranganCards() {
  const legendBox = document.getElementById('kaColorLegendList');
  if (legendBox) {
    const legendOrder = ['Perkuliahan', 'Registrasi', 'Ujian', 'UjianSusulan', 'SemesterAntara', 'Wisuda', 'Akademik', 'Kemahasiswaan', 'Libur'];
    legendBox.innerHTML = legendOrder.map(key => {
      const conf = categoryConfigs[key];
      if (!conf) return '';
      const swatchStyle = key === 'Libur'
        ? 'background-color:#E63946;'
        : (conf.bg.includes('gradient') ? `background:${conf.bg};` : `background-color:${conf.bg};`);
      const innerIcon = key === 'Wisuda'
        ? '<i class="bi bi-mortarboard-fill" style="font-size:13px;color:#FED802;"></i>'
        : '';
      return `
        <div class="ka-color-legend-row">
          <span class="ka-color-legend-square" style="${swatchStyle}">${innerIcon}</span>
          <span>${conf.label}</span>
        </div>
      `;
    }).join('');
  }

  const container = document.getElementById('kaKeteranganGrid');
  if (!container) return;
  container.innerHTML = '';

  let startBound = `${selectedStartYear}-09-01`;
  let endBound = `${selectedStartYear + 1}-08-31`;
  if (selectedSemester === 'ganjil') {
    endBound = `${selectedStartYear + 1}-02-29`;
  } else if (selectedSemester === 'genap') {
    startBound = `${selectedStartYear + 1}-03-01`;
  }

  const events = getFilteredEvents()
    .filter(ev => {
      const s = ev.tanggal_mulai || '';
      const e = ev.tanggal_selesai || s;
      return e >= startBound && s <= endBound;
    })
    .sort((a, b) => (a.tanggal_mulai || '').localeCompare(b.tanggal_mulai || ''));

  const categoryOrder = ['Perkuliahan', 'Registrasi', 'Ujian', 'UjianSusulan', 'SemesterAntara', 'Wisuda', 'Akademik', 'Kemahasiswaan', 'Libur'];
  const grouped = {};
  categoryOrder.forEach(k => { grouped[k] = []; });

  events.forEach(ev => {
    const key = resolveEventCategory(ev);
    if (!grouped[key]) grouped[key] = [];
    grouped[key].push(ev);
  });

  let renderedCount = 0;

  categoryOrder.forEach(catKey => {
    const list = grouped[catKey] || [];
    if (list.length === 0) return;

    renderedCount++;
    const conf = categoryConfigs[catKey];
    const borderColor = conf.solidBg || conf.badgeBg || '#046B26';
    const swatchBg = conf.bg.includes('gradient') ? `background:${conf.bg}` : `background-color:${conf.bg}`;

    const itemsHtml = list.map(ev => {
      const rangeStr = ev.tanggal_selesai && ev.tanggal_selesai !== ev.tanggal_mulai
        ? `${formatIdDate(ev.tanggal_mulai)} - ${formatIdDate(ev.tanggal_selesai)}`
        : formatIdDate(ev.tanggal_mulai);
      const safeKey = (ev.tanggal_mulai || '').replace(/'/g, '');
      return `<li onclick="openKaDateModal('${safeKey}')"><strong>${ev.kegiatan}</strong> &rarr; ${rangeStr}</li>`;
    }).join('');

    const titleIcon = catKey === 'Wisuda' ? '<i class="bi bi-mortarboard-fill me-1" style="color:#3A0CA3;"></i>' : '';
    const col = document.createElement('div');
    col.className = 'col-12 col-md-6';
    col.innerHTML = `
      <div class="ka-ket-box" style="border-left-color: ${borderColor};">
        <div class="ka-ket-box-head">
          <span class="ka-ket-swatch" style="${swatchBg};"></span>
          <span class="ka-ket-title">${titleIcon}${conf.label}</span>
        </div>
        <ul class="ka-ket-list">
          ${itemsHtml}
        </ul>
      </div>
    `;
    container.appendChild(col);
  });

  if (renderedCount === 0) {
    container.innerHTML = `<div class="col-12 text-center text-muted small py-2">Belum ada keterangan kegiatan akademik untuk semester ini.</div>`;
  }
}

function renderScheduleTable() {
  const tbody = document.getElementById('kaScheduleTableBody');
  if (!tbody) return;

  let startBound = `${selectedStartYear}-09-01`;
  let endBound = `${selectedStartYear + 1}-08-31`;
  if (selectedSemester === 'ganjil') {
    endBound = `${selectedStartYear + 1}-02-29`;
  } else if (selectedSemester === 'genap') {
    startBound = `${selectedStartYear + 1}-03-01`;
  }
  const events = getFilteredEvents()
    .filter(ev => {
      const s = ev.tanggal_mulai || '';
      const e = ev.tanggal_selesai || s;
      return e >= startBound && s <= endBound;
    })
    .sort((a, b) => (a.tanggal_mulai || '').localeCompare(b.tanggal_mulai || ''));

  if (events.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal kegiatan untuk Tahun Akademik ${selectedStartYear}/${selectedStartYear + 1}.</td></tr>`;
    return;
  }

  tbody.innerHTML = events.map((ev, i) => {
    const conf = categoryConfigs[resolveEventCategory(ev)] || categoryConfigs['Akademik'];
    const tgl = ev.tanggal_selesai && ev.tanggal_selesai !== ev.tanggal_mulai
      ? `${formatIdDate(ev.tanggal_mulai)} – ${formatIdDate(ev.tanggal_selesai)}`
      : formatIdDate(ev.tanggal_mulai);
    return `
      <tr style="cursor:pointer;" onclick="openKaDateModal('${ev.tanggal_mulai}')">
        <td class="text-center fw-semibold">${i + 1}</td>
        <td class="fw-semibold text-nowrap">${tgl}</td>
        <td>
          <div class="fw-bold text-dark">${ev.kegiatan}</div>
          ${ev.keterangan ? `<div class="small text-muted">${ev.keterangan}</div>` : ''}
        </td>
        <td><span class="badge" style="background:${conf.badgeBg};">${conf.label}</span></td>
        <td class="small text-muted">${(ev.semester === 'Ganjil' ? 'Gasal' : (ev.semester || '-'))}</td>
      </tr>
    `;
  }).join('');
}

function openKaDateModal(dateKey) {
  const events = getEventsOnDate(dateKey, getFilteredEvents());
  if (events.length === 0) return;

  const titleEl = document.getElementById('kaModalDateTitle');
  const bodyEl = document.getElementById('kaModalBody');
  if (titleEl) titleEl.textContent = `Kegiatan Tanggal ${formatIdDate(dateKey)}`;

  if (bodyEl) {
    bodyEl.innerHTML = events.map(ev => {
      const conf = categoryConfigs[resolveEventCategory(ev)] || categoryConfigs['Akademik'];
      const rangeText = ev.tanggal_selesai && ev.tanggal_selesai !== ev.tanggal_mulai
        ? `${formatIdDate(ev.tanggal_mulai)} – ${formatIdDate(ev.tanggal_selesai)}`
        : formatIdDate(ev.tanggal_mulai);
      return `
        <div class="p-3 rounded-3 border mb-2" style="background:#f8faf9; border-left: 4px solid ${conf.badgeBg} !important;">
          <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
            <span class="badge" style="background:${conf.badgeBg};">${conf.label}</span>
            ${ev.semester ? `<span class="small text-muted fw-semibold">${ev.semester}</span>` : ''}
          </div>
          <div class="fw-bold text-dark mb-1">${ev.kegiatan}</div>
          <div class="small text-muted"><i class="bi bi-calendar-range me-1 text-success"></i>${rangeText}</div>
          ${ev.keterangan ? `<div class="small text-secondary mt-1">${ev.keterangan}</div>` : ''}
        </div>
      `;
    }).join('');
  }

  const modalEl = document.getElementById('kaEventModal');
  if (modalEl) {
    // Pastikan modal selalu menjadi anak langsung document.body agar tidak tertutup backdrop
    if (modalEl.parentElement !== document.body) {
      document.body.appendChild(modalEl);
    }
    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  }
}

function changeAcademicYear(yearVal) {
  selectedStartYear = parseInt(yearVal, 10) || 2026;
  renderTwelveMonths();
  renderScheduleTable();
}

function switchKaSemester(semester) {
  selectedSemester = semester || 'all';
  document.querySelectorAll('.ka-semester-btn').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-semester') === selectedSemester);
  });
  renderTwelveMonths();
  renderScheduleTable();
}

function switchKaMode(mode) {
  ['grid', 'list'].forEach(m => {
    const pane = document.getElementById('kaMode' + m.charAt(0).toUpperCase() + m.slice(1));
    const btn = document.getElementById('btnTab' + m.charAt(0).toUpperCase() + m.slice(1));
    if (pane) pane.classList.toggle('d-none', m !== mode);
    if (btn) btn.classList.toggle('active', m === mode);
  });
}

function buildMonthCardHtml(year, month, orderNum, events, todayKey) {
  const firstDay = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const prevMonthDays = new Date(year, month, 0).getDate();
  const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

  let daysHtml = '';
  const monthEventsMap = new Map();

  for (let cell = 0; cell < totalCells; cell++) {
    let dayNum, cellYear = year, cellMonth = month, isOther = false;

    if (cell < firstDay) {
      dayNum = prevMonthDays - firstDay + cell + 1;
      cellMonth = month - 1;
      if (cellMonth < 0) { cellMonth = 11; cellYear = year - 1; }
      isOther = true;
    } else if (cell >= firstDay + daysInMonth) {
      dayNum = cell - (firstDay + daysInMonth) + 1;
      cellMonth = month + 1;
      if (cellMonth > 11) { cellMonth = 0; cellYear = year + 1; }
      isOther = true;
    } else {
      dayNum = cell - firstDay + 1;
    }

    const dateKey = formatDateKey(cellYear, cellMonth, dayNum);
    const dayOfWeek = cell % 7;
    const dayEvents = isOther ? [] : getEventsOnDate(dateKey, events);

    dayEvents.forEach(ev => {
      const uniqKey = `${ev.tanggal_mulai}|${ev.kegiatan}`;
      if (!monthEventsMap.has(uniqKey)) monthEventsMap.set(uniqKey, ev);
    });

    let styleAttr = '';
    let classes = ['ka-day-cell'];
    if (isOther) classes.push('is-other-month');
    if (dayOfWeek === 0) classes.push('is-sunday');
    if (dayOfWeek === 6) classes.push('is-saturday');
    if (!isOther && dateKey === todayKey) classes.push('is-today');

    let multiDot = '';
    let togaIcon = '';
    let titleAttr = '';
    let onclickAttr = '';

    if (dayEvents.length > 0) {
      classes.push('has-event');
      const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);

      const sortedDayEvents = [...dayEvents].sort((a, b) => {
        const spanA = (a.tanggal_selesai || a.tanggal_mulai || '') === (a.tanggal_mulai || '') ? 0 : 1;
        const spanB = (b.tanggal_selesai || b.tanggal_mulai || '') === (b.tanggal_mulai || '') ? 0 : 1;
        return spanA - spanB;
      });

      const hasWisuda = sortedDayEvents.some(ev => {
        const cat = (ev.kategori || '').toLowerCase();
        const title = (ev.kegiatan || '').toLowerCase();
        return cat === 'wisuda' || title.includes('wisuda') || title.includes('yudisium');
      });
      if (hasWisuda) {
        togaIcon = '<i class="bi bi-mortarboard-fill ka-day-toga-icon" aria-hidden="true"></i>';
      }

      const primaryEv = sortedDayEvents[0];
      const isSingleDaySpecial = (primaryEv.tanggal_selesai || primaryEv.tanggal_mulai) === primaryEv.tanggal_mulai
        || primaryEv.kategori === 'Wisuda'
        || primaryEv.kategori === 'Libur';

      if (!isWeekend || isSingleDaySpecial || hasWisuda) {
        const cat1 = resolveEventCategory(primaryEv);
        const conf1 = categoryConfigs[cat1] || categoryConfigs['Akademik'];
        const cat2 = sortedDayEvents.length > 1 ? resolveEventCategory(sortedDayEvents[1]) : null;
        if (cat2 && cat2 !== cat1) {
          const conf2 = categoryConfigs[cat2] || categoryConfigs['Akademik'];
          const c1 = conf1.solidBg || (conf1.bg.startsWith('#') ? conf1.bg : '#FFD600');
          const c2 = conf2.solidBg || (conf2.bg.startsWith('#') ? conf2.bg : '#EA580C');
          styleAttr = `style="background:linear-gradient(135deg, ${c1} 50%, ${c2} 50%);color:${conf1.text};"`;
        } else {
          const bgProp = conf1.bg.includes('gradient') ? `background:${conf1.bg}` : `background-color:${conf1.bg}`;
          styleAttr = `style="${bgProp};color:${conf1.text};"`;
        }
      }

      titleAttr = `title="${sortedDayEvents.map(e => e.kegiatan).join(' · ').replace(/"/g, '&quot;')}"`;
      onclickAttr = `onclick="openKaDateModal('${dateKey}')"`;
      if (dayEvents.length > 1) {
        multiDot = '<span class="ka-day-multi-dot"></span>';
      }
    }

    daysHtml += `<div class="${classes.join(' ')}" ${styleAttr} ${titleAttr} ${onclickAttr}>${dayNum}${togaIcon}${multiDot}</div>`;
  }

  const holidayNotes = Array.from(monthEventsMap.values())
    .filter(ev => {
      const cat = (ev.kategori || '').toLowerCase();
      const title = (ev.kegiatan || '').toLowerCase();
      return cat === 'libur'
        || title.includes('libur')
        || title.includes('cuti bersama')
        || title.includes('hari raya')
        || title.includes('natal')
        || title.includes('tahun baru')
        || title.includes('idul')
        || title.includes('nyepi')
        || title.includes('waisak')
        || title.includes('kemerdekaan');
    })
    .sort((a, b) => (a.tanggal_mulai || '').localeCompare(b.tanggal_mulai || ''));

  let notesHtml = '';
  if (holidayNotes.length > 0) {
    notesHtml = `<div class="ka-month-notes">` + holidayNotes.map(ev => {
      const startDay = parseInt((ev.tanggal_mulai || '').split('-')[2] || '1', 10);
      const endStr = ev.tanggal_selesai || ev.tanggal_mulai;
      const endDay = parseInt((endStr || '').split('-')[2] || startDay, 10);
      const dateLabel = ev.tanggal_mulai === endStr
        ? `${startDay} ${monthNamesId[month]}`
        : `${startDay}–${endDay} ${monthNamesId[month]}`;
      return `<div class="ka-note-item"><span><strong>${dateLabel}:</strong> ${ev.kegiatan}</span></div>`;
    }).join('') + `</div>`;
  }

  return `
    <div class="ka-month-card" style="padding:8px;">
      <div class="ka-month-header" style="padding:0 2px 6px;">
        <div class="ka-month-title-group">
          <span class="ka-month-num-badge">${orderNum}</span>
          <span class="ka-month-name" style="font-size:15px;">${monthNamesUpper[month]}</span>
        </div>
        <span class="ka-month-year" style="font-size:15px;">${year}</span>
      </div>
      <div class="ka-weekdays-row">${shortDays.map(d => `<div>${d}</div>`).join('')}</div>
      <div class="ka-days-grid">${daysHtml}</div>
      ${notesHtml}
    </div>
  `;
}

async function downloadKalenderPosterPdf() {
  const btn = document.getElementById('btnDownloadPosterPdf');
  const origHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  }

  let exportRoot = null;
  try {
    if (typeof window.html2canvas !== 'function' || !window.jspdf || !window.jspdf.jsPDF) {
      window.print();
      return;
    }

    const events = getFilteredEvents();
    const today = new Date();
    const todayKey = formatDateKey(today.getFullYear(), today.getMonth(), today.getDate());

    const isGenap = selectedSemester === 'genap';
    const semesterLabel = isGenap ? 'SEMESTER GENAP (MARET - AGUSTUS)' : 'SEMESTER GASAL (SEPTEMBER - FEBRUARI)';
    const semesterSlug = isGenap ? 'Genap' : 'Gasal';

    const targetMonths = isGenap
      ? [
          { year: selectedStartYear + 1, month: 2, orderNum: '07' },
          { year: selectedStartYear + 1, month: 3, orderNum: '08' },
          { year: selectedStartYear + 1, month: 4, orderNum: '09' },
          { year: selectedStartYear + 1, month: 5, orderNum: '10' },
          { year: selectedStartYear + 1, month: 6, orderNum: '11' },
          { year: selectedStartYear + 1, month: 7, orderNum: '12' },
        ]
      : [
          { year: selectedStartYear, month: 8, orderNum: '01' },
          { year: selectedStartYear, month: 9, orderNum: '02' },
          { year: selectedStartYear, month: 10, orderNum: '03' },
          { year: selectedStartYear, month: 11, orderNum: '04' },
          { year: selectedStartYear + 1, month: 0, orderNum: '05' },
          { year: selectedStartYear + 1, month: 1, orderNum: '06' },
        ];

    const monthsHtml = targetMonths
      .map(m => `<div>${buildMonthCardHtml(m.year, m.month, m.orderNum, events, todayKey)}</div>`)
      .join('');

    // Siapkan blok keterangan sesuai semester yang sedang aktif (Ganjil / Genap)
    const startBound = isGenap ? `${selectedStartYear + 1}-03-01` : `${selectedStartYear}-09-01`;
    const endBound = isGenap ? `${selectedStartYear + 1}-08-31` : `${selectedStartYear + 1}-02-29`;
    const yearEvents = events
      .filter(ev => {
        const s = ev.tanggal_mulai || '';
        const e = ev.tanggal_selesai || s;
        return e >= startBound && s <= endBound;
      })
      .sort((a, b) => (a.tanggal_mulai || '').localeCompare(b.tanggal_mulai || ''));

    const legendOrder = ['Perkuliahan', 'Registrasi', 'Ujian', 'UjianSusulan', 'SemesterAntara', 'Wisuda', 'Akademik', 'Kemahasiswaan', 'Libur'];
    const legendHtml = legendOrder.map(key => {
      const conf = categoryConfigs[key];
      const swStyle = key === 'Libur' ? 'background-color:#E63946;' : `background-color:${conf.solidBg || conf.bg};`;
      const icon = key === 'Wisuda' ? '<i class="bi bi-mortarboard-fill" style="font-size:11px;color:#FED802;"></i>' : '';
      return `<div style="display:flex;align-items:center;gap:8px;font-size:11px;font-weight:700;color:#1e293b;margin-bottom:6px;">
        <span style="width:18px;height:18px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;border:1px solid rgba(0,0,0,0.15);flex-shrink:0;${swStyle}">${icon}</span>
        <span>${conf.label}</span>
      </div>`;
    }).join('');

    const grouped = {};
    legendOrder.forEach(k => { grouped[k] = []; });
    yearEvents.forEach(ev => {
      const k = resolveEventCategory(ev);
      grouped[k].push(ev);
    });

    const detailColsHtml = legendOrder
      .filter(k => k !== 'Libur' && grouped[k].length > 0)
      .map(k => {
        const conf = categoryConfigs[k];
        const items = grouped[k].map(ev => {
          const r = ev.tanggal_selesai && ev.tanggal_selesai !== ev.tanggal_mulai
            ? `${formatIdDate(ev.tanggal_mulai)} - ${formatIdDate(ev.tanggal_selesai)}`
            : formatIdDate(ev.tanggal_mulai);
          return `<div style="font-size:10.5px;line-height:1.4;color:#334155;margin-bottom:3px;">▪ <strong>${ev.kegiatan}</strong> &rarr; ${r}</div>`;
        }).join('');
        return `<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid ${conf.badgeBg};border-radius:6px;padding:8px 10px;">
          <div style="font-size:11.5px;font-weight:800;color:#0f172a;margin-bottom:5px;">${conf.label}</div>
          ${items}
        </div>`;
      }).join('');

    exportRoot = document.createElement('div');
    exportRoot.style.cssText = 'position:fixed;left:-99999px;top:0;width:1240px;background:#ffffff;z-index:-1;font-family:"Plus Jakarta Sans",sans-serif;';
    exportRoot.innerHTML = `
      <div style="background:linear-gradient(135deg,#034e1c 0%,#046B26 60%,#0a7d30 100%);border-bottom:5px solid #FED802;padding:26px 32px;display:flex;align-items:center;justify-content:space-between;color:#ffffff;">
        <div style="display:flex;align-items:center;gap:16px;">
          <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo UIS" style="width:76px;height:76px;object-fit:contain;background:#ffffff;padding:6px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.22);">
          <div>
            <div style="font-size:25px;font-weight:800;color:#ffffff;line-height:1.15;letter-spacing:0.4px;">UNIVERSITAS IBNU SINA</div>
            <div style="font-size:11.5px;letter-spacing:1.5px;color:rgba(255,255,255,0.88);margin-top:4px;">BATAM · KEPULAUAN RIAU</div>
          </div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:25px;font-weight:900;color:#FED802;letter-spacing:0.6px;line-height:1.1;">KALENDER AKADEMIK T.A. ${selectedStartYear}-${selectedStartYear + 1}</div>
          <div style="font-size:12px;font-weight:700;color:#ffffff;margin-top:4px;">${semesterLabel} — KAMPUSNYA PROFESIONAL MUDA</div>
          <div style="font-size:10.5px;color:rgba(255,255,255,0.85);margin-top:2px;">Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau · Website: uis.ac.id · Email: info@uis.ac.id</div>
        </div>
      </div>

      <div style="padding:16px 20px 14px;background:#ffffff;">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
          ${monthsHtml}
        </div>

        <div style="margin-top:14px;padding:14px 16px;background:#f8faf9;border:1px solid #d8e2dc;border-radius:10px;display:grid;grid-template-columns:210px 1fr;gap:14px;align-items:start;">
          <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;">
            <div style="font-size:11.5px;font-weight:800;color:#046B26;margin-bottom:8px;letter-spacing:0.4px;">KETERANGAN WARNA:</div>
            ${legendHtml}
          </div>
          <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;">
            ${detailColsHtml}
          </div>
        </div>
      </div>

      <div style="background:#046B26;border-top:4px solid #FED802;padding:12px 24px;text-align:center;color:#ffffff;">
        <div style="font-size:11.5px;font-weight:700;color:#FED802;">Catatan: Kalender Akademik dapat berubah sewaktu-waktu dengan menyesuaikan situasi &amp; kondisi</div>
        <div style="font-size:11px;margin-top:3px;color:rgba(255,255,255,0.92);">Biro Administrasi Akademik dan Kemahasiswaan (BAAK) · <strong>UNIVERSITAS IBNU SINA BATAM</strong></div>
      </div>
    `;

    document.body.appendChild(exportRoot);

    // Tunggu sebentar agar gambar logo & font siap dirender
    await new Promise(resolve => setTimeout(resolve, 180));

    const canvas = await window.html2canvas(exportRoot, {
      scale: 2,
      useCORS: true,
      backgroundColor: '#ffffff',
      logging: false,
      windowWidth: 1240,
    });

    const imgData = canvas.toDataURL('image/jpeg', 0.94);
    const { jsPDF } = window.jspdf;
    const pdfWidth = 210; // A4 width (mm)
    const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

    const pdf = new jsPDF({
      orientation: 'portrait',
      unit: 'mm',
      format: [pdfWidth, pdfHeight],
    });
    pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight);
    pdf.save(`Kalender-Akademik-UIS-${semesterSlug}-${selectedStartYear}-${selectedStartYear + 1}.pdf`);
  } catch (err) {
    console.error('Download poster kalender gagal:', err);
    window.print();
  } finally {
    if (exportRoot && exportRoot.parentNode) {
      exportRoot.parentNode.removeChild(exportRoot);
    }
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const detectedYear = detectDefaultAcademicYear();
  const selectEl = document.getElementById('kaAcademicYearSelect');
  if (selectEl) {
    const hasOpt = Array.from(selectEl.options).some(o => parseInt(o.value, 10) === detectedYear);
    selectedStartYear = hasOpt ? detectedYear : 2026;
    selectEl.value = String(selectedStartYear);
  }
  renderTwelveMonths();
  renderScheduleTable();
});
</script>
@endsection
