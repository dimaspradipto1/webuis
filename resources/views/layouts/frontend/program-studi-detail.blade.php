@extends('layouts.frontend.template')

@section('title', $prodi->nama . ' — Program Studi Universitas Ibnu Sina (UIS)')
@section('meta_description', Str::limit(strip_tags($prodi->deskripsi_singkat ?: $prodi->deskripsi), 160))
@section('meta_keywords', strtolower($prodi->nama) . ', ' . strtolower($prodi->fakultas) . ', program studi uis, universitas ibnu sina batam')

@push('styles')
<style>
  .prodi-detail-hero {
    background: linear-gradient(135deg, #062b16 0%, #0b4f26 55%, #116a34 100%);
    padding: 55px 0 45px;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    border-bottom: 3px solid #fed802 !important;
  }
  .prodi-detail-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 82% 22%, rgba(244, 196, 48, 0.16), transparent 45%);
    pointer-events: none;
  }
  .prodi-meta-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 15px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.22);
  }
  .prodi-meta-pill.gold {
    background: rgba(244, 196, 48, 0.2);
    color: #f4c430;
    border-color: rgba(244, 196, 48, 0.45);
  }
  .prodi-detail-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e4ede7;
    padding: 32px;
    box-shadow: 0 10px 30px rgba(8, 46, 22, 0.05);
    margin-bottom: 24px;
  }
  .prodi-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 19px;
    font-weight: 800;
    color: #0b2e19;
    margin-bottom: 16px;
  }
  .prodi-section-heading i {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #eaf5ee;
    color: #0b5d2a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
  }
  /* Full-Width Thumbnail Card */
  .prodi-thumbnail-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e4ede7;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(8, 46, 22, 0.06);
    margin-bottom: 24px;
    position: relative;
  }
  .prodi-thumbnail-wrap {
    width: 100%;
    position: relative;
    background: #f1f5f9;
    cursor: zoom-in;
    overflow: hidden;
  }
  .prodi-thumbnail-wrap img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.35s ease;
  }
  .prodi-thumbnail-wrap:hover img {
    transform: scale(1.015);
  }
  .prodi-zoom-badge {
    position: absolute;
    right: 14px;
    bottom: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.72);
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(4px);
    pointer-events: none;
    transition: background-color 0.2s ease;
  }
  .prodi-thumbnail-wrap:hover .prodi-zoom-badge,
  .prodi-gallery-item:hover .prodi-zoom-badge {
    background: rgba(4, 107, 38, 0.92);
  }

  /* Separate Gallery Card & Zoomable Grid */
  .prodi-gallery-item {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e4ede7;
    background: #f1f5f9;
    aspect-ratio: 4 / 3;
    cursor: zoom-in;
    display: block;
    width: 100%;
    padding: 0;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }
  .prodi-gallery-item:hover {
    transform: translateY(-3px);
    border-color: #0b5d2a;
    box-shadow: 0 12px 24px rgba(8, 46, 22, 0.12);
  }
  .prodi-gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
  }
  .prodi-gallery-item:hover img {
    transform: scale(1.05);
  }
  .prodi-gallery-overlay {
    position: absolute;
    inset: 0;
    background: rgba(6, 43, 22, 0.38);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.22s ease;
    color: #ffffff;
    font-size: 24px;
  }
  .prodi-gallery-item:hover .prodi-gallery-overlay {
    opacity: 1;
  }

  /* Lightbox Zoom Modal */
  .prodi-lightbox {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(10, 18, 14, 0.92);
    backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
  }
  .prodi-lightbox.is-open {
    display: flex;
  }
  .prodi-lightbox-stage {
    position: relative;
    max-width: 92vw;
    max-height: 88vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }
  .prodi-lightbox-img {
    max-width: 90vw;
    max-height: 80vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
    transition: transform 0.25s ease;
    cursor: zoom-in;
  }
  .prodi-lightbox-img.is-zoomed {
    transform: scale(1.45);
    cursor: zoom-out;
  }
  .prodi-lightbox-caption {
    margin-top: 12px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 13.5px;
    font-weight: 600;
    text-align: center;
  }
  .prodi-lightbox-btn {
    position: fixed;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(15, 23, 42, 0.65);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 10001;
  }
  .prodi-lightbox-btn:hover {
    background: #046B26;
    border-color: #fed802;
    color: #fed802;
  }
  .prodi-lightbox-close {
    top: 20px;
    right: 22px;
  }
  .prodi-lightbox-prev {
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
  }
  .prodi-lightbox-next {
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
  }
  .prodi-career-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 12px;
    background: #f7faf8;
    border: 1px solid #e5efe8;
    font-weight: 600;
    color: #153220;
    font-size: 14.5px;
  }
  .prodi-sidebar-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e4ede7;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(8, 46, 22, 0.05);
    margin-bottom: 24px;
  }
  .prodi-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    color: #264030;
    transition: all 0.2s ease;
  }
  .prodi-nav-link:hover {
    background: #eef6f1;
    color: #0b5d2a;
  }
  .prodi-nav-link.active {
    background: #0b5d2a;
    color: #ffffff;
  }
</style>
@endpush

@section('content')
@php
  $thumbnailUrl = $prodi->thumbnail_url;
  $galleryUrls = $prodi->gallery_photo_urls;
  $zoomItems = [];
  if (!empty($thumbnailUrl)) {
      $zoomItems[] = ['url' => $thumbnailUrl, 'caption' => $prodi->nama . ' — Thumbnail Utama'];
  }
  foreach ($galleryUrls as $gIdx => $gUrl) {
      $zoomItems[] = ['url' => $gUrl, 'caption' => $prodi->nama . ' — Galeri Foto #' . ($gIdx + 1)];
  }
  $misiItems = $prodi->misi_list;
  $prospekItems = $prodi->prospek_list;
  $pmbUrl = $pmbSetting->tombol_link_1 ?? 'https://pmb.uis.ac.id';
  if (!str_starts_with($pmbUrl, 'http') && !str_starts_with($pmbUrl, '/')) {
      $pmbUrl = 'https://' . $pmbUrl;
  }
@endphp

<!-- ═══════════════════════════════════════════════
     HERO BANNER DETAIL PRODI
═══════════════════════════════════════════════ -->
<div class="prodi-detail-hero">
  <div class="container position-relative" style="z-index: 2;">
    <div class="breadcrumb-custom mb-3">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
      <span>/</span>
      <a href="{{ route('homepage.program-studi') }}">Program Studi</a>
      <span>/</span>
      <span class="active">{{ $prodi->nama }}</span>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
      <span class="prodi-meta-pill gold">
        <i class="bi bi-mortarboard-fill"></i>
        {{ $prodi->jenjang === 'S2' ? 'Program Pascasarjana (S2)' : 'Program Sarjana (S1)' }}
      </span>
      <span class="prodi-meta-pill">
        <i class="bi bi-building"></i> {{ $prodi->fakultas }}
      </span>
      @if($prodi->akreditasi)
        <span class="prodi-meta-pill">
          <i class="bi bi-patch-check-fill text-warning"></i> Akreditasi: {{ $prodi->akreditasi }}
        </span>
      @endif
      @if($prodi->gelar)
        <span class="prodi-meta-pill">
          <i class="bi bi-award-fill text-warning"></i> Gelar Lulusan: {{ $prodi->gelar }}
        </span>
      @endif
    </div>

    <h1 class="fw-extrabold text-white mb-2" style="font-size: clamp(1.85rem, 3.6vw, 2.75rem);">
      {{ $prodi->nama }}
    </h1>
    @if($prodi->deskripsi_singkat)
      <p class="text-white-50 mb-0" style="max-width: 820px; font-size: 15.5px; line-height: 1.7;">
        {{ $prodi->deskripsi_singkat }}
      </p>
    @endif
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     MAIN DETAIL CONTENT
═══════════════════════════════════════════════ -->
<section class="py-5" style="background: #f5f8f6;">
  <div class="container py-2">
    <div class="row g-4">

      {{-- LEFT / MAIN COLUMN --}}
      <div class="col-lg-8">

        {{-- CARD 1: THUMBNAIL UTAMA FULL-WIDTH (BISA DI-ZOOM) --}}
        @if(!empty($thumbnailUrl))
          <div class="prodi-thumbnail-card" id="prodiThumbnailCard">
            <div class="prodi-thumbnail-wrap" onclick="openProdiLightbox(0)" role="button" tabindex="0" aria-label="Perbesar gambar {{ $prodi->nama }}">
              <img src="{{ $thumbnailUrl }}"
                   alt="{{ $prodi->nama }}"
                   onerror="document.getElementById('prodiThumbnailCard').style.display='none';">
              <span class="prodi-zoom-badge">
                <i class="bi bi-zoom-in"></i> Perbesar Gambar
              </span>
            </div>
          </div>
        @endif

        {{-- Profil & Deskripsi Program Studi --}}
        <div class="prodi-detail-card">
          <div class="prodi-section-heading">
            <i class="bi {{ $prodi->icon ?: 'bi-mortarboard-fill' }}"></i>
            <span>Profil Program Studi {{ $prodi->nama }}</span>
          </div>
          <div class="text-secondary" style="font-size: 15.5px; line-height: 1.85; text-align: justify; white-space: pre-line;">{{ $prodi->deskripsi ?: $prodi->deskripsi_singkat }}</div>
        </div>

        {{-- CARD TERPISAH: GALERI FOTO PROGRAM STUDI (BISA DI-ZOOM) --}}
        @if(count($galleryUrls) > 0)
          <div class="prodi-detail-card" id="prodiGalleryCard">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
              <div class="prodi-section-heading mb-0">
                <i class="bi bi-images"></i>
                <span>Galeri {{ $prodi->nama }}</span>
              </div>
              <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-semibold">
                {{ count($galleryUrls) }} Foto · Klik untuk Zoom
              </span>
            </div>

            <div class="row g-3" id="prodiGalleryGrid">
              @php $galleryOffset = !empty($thumbnailUrl) ? 1 : 0; @endphp
              @foreach($galleryUrls as $idx => $photoUrl)
                <div class="col-6 col-md-4 prodi-gallery-col">
                  <button type="button"
                          class="prodi-gallery-item"
                          onclick="openProdiLightbox({{ $galleryOffset + $idx }})"
                          aria-label="Perbesar Foto {{ $idx + 1 }}">
                    <img src="{{ $photoUrl }}"
                         alt="Galeri {{ $prodi->nama }} {{ $idx + 1 }}"
                         loading="lazy"
                         onerror="this.closest('.prodi-gallery-col').remove(); checkProdiGalleryEmpty();">
                    <span class="prodi-gallery-overlay">
                      <i class="bi bi-zoom-in"></i>
                    </span>
                  </button>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        {{-- Visi & Misi Program Studi --}}
        @if(!empty($prodi->visi) || count($misiItems) > 0)
          <div class="prodi-detail-card">
            <div class="row g-4">
              @if(!empty($prodi->visi))
                <div class="col-12">
                  <div class="p-4 rounded-4" style="background: linear-gradient(135deg, #edf7f0 0%, #f7fbf8 100%); border-left: 5px solid #0b5d2a;">
                    <div class="d-flex align-items-center gap-2 fw-bold mb-2" style="color: #0b5d2a; font-size: 16px;">
                      <i class="bi bi-bullseye fs-5"></i>
                      <span>Visi Keilmuan / Program Studi</span>
                    </div>
                    <p class="mb-0 fst-italic fw-semibold text-dark" style="font-size: 15.5px; line-height: 1.75;">
                      "{{ $prodi->visi }}"
                    </p>
                  </div>
                </div>
              @endif

              @if(count($misiItems) > 0)
                <div class="col-12">
                  <div class="prodi-section-heading mb-3">
                    <i class="bi bi-list-check"></i>
                    <span>Misi Program Studi</span>
                  </div>
                  <div class="d-flex flex-column gap-2">
                    @foreach($misiItems as $index => $misi)
                      <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: #f8fbf9; border: 1px solid #e7f0ea;">
                        <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; background: #0b5d2a; color: #fff; flex-shrink: 0;">
                          {{ $index + 1 }}
                        </span>
                        <span class="text-secondary" style="font-size: 14.5px; line-height: 1.65;">{{ $misi }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endif
            </div>
          </div>
        @endif

        {{-- Prospek Karir & Kompetensi Lulusan --}}
        @if(count($prospekItems) > 0)
          <div class="prodi-detail-card">
            <div class="prodi-section-heading">
              <i class="bi bi-briefcase-fill"></i>
              <span>Prospek Karir & Profesi Lulusan</span>
            </div>
            <p class="text-muted small mb-3">
              Lulusan {{ $prodi->nama }} Universitas Ibnu Sina memiliki peluang karir yang luas di berbagai sektor industri, korporasi, maupun instansi:
            </p>
            <div class="row g-3">
              @foreach($prospekItems as $karir)
                <div class="col-md-6">
                  <div class="prodi-career-item">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <span>{{ $karir }}</span>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

      </div>

      {{-- RIGHT / SIDEBAR COLUMN --}}
      <div class="col-lg-4">

        {{-- CTA Pendaftaran & Website Prodi --}}
        <div class="prodi-sidebar-card p-4" style="background: linear-gradient(145deg, #07371b 0%, #0d5c2b 100%); color: #fff;">
          <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1 rounded-pill">Pendaftaran Mahasiswa Baru</span>
          <h4 class="fw-bold text-white mb-2" style="font-size: 20px;">Bergabung di {{ $prodi->nama }}</h4>
          <p class="text-white-50 small mb-4" style="line-height: 1.65;">
            Siap mengembangkan potensi Anda bersama Universitas Ibnu Sina? Daftar sekarang secara online atau kunjungi halaman resmi fakultas/prodi.
          </p>

          <div class="d-grid gap-2">
            <a href="{{ $pmbUrl }}" target="_blank" rel="noopener noreferrer" class="btn fw-bold py-2.5 rounded-3" style="background: #f4c430; color: #072914;">
              <i class="bi bi-pencil-square me-1"></i> Mulai Pendaftaran (PMB)
            </a>

            @if(!empty($prodi->link_website))
              <a href="{{ $prodi->link_website }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light fw-semibold py-2.5 rounded-3">
                <i class="bi bi-globe me-1"></i> Kunjungi Website Fakultas / Prodi
              </a>
            @endif

            <a href="{{ route('homepage.program-studi') }}" class="btn btn-sm text-white-50 mt-1">
              <i class="bi bi-arrow-left me-1"></i> Lihat Semua Program Studi
            </a>
          </div>
        </div>

        {{-- Ringkasan Informasi Prodi --}}
        <div class="prodi-sidebar-card p-4">
          <h5 class="fw-bold mb-3" style="font-size: 16px; color: #0b2e19;">
            <i class="bi bi-info-circle-fill text-success me-2"></i>Informasi Akademik
          </h5>
          <div class="d-flex flex-column gap-3 small">
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="text-muted">Jenjang Pendidikan</span>
              <span class="fw-bold text-dark">{{ $prodi->jenjang === 'S2' ? 'Strata 2 (Magister)' : 'Strata 1 (Sarjana)' }}</span>
            </div>
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="text-muted">Fakultas / Unit</span>
              <span class="fw-bold text-dark text-end">{{ $prodi->fakultas }}</span>
            </div>
            @if($prodi->gelar)
              <div class="d-flex justify-content-between border-bottom pb-2">
                <span class="text-muted">Gelar Lulusan</span>
                <span class="fw-bold text-success">{{ $prodi->gelar }}</span>
              </div>
            @endif
            @if($prodi->akreditasi)
              <div class="d-flex justify-content-between">
                <span class="text-muted">Status Akreditasi</span>
                <span class="badge bg-success-subtle text-success fw-bold">{{ $prodi->akreditasi }}</span>
              </div>
            @endif
          </div>
        </div>

        {{-- Daftar Program Studi Lainnya --}}
        <div class="prodi-sidebar-card p-4">
          <h5 class="fw-bold mb-3" style="font-size: 16px; color: #0b2e19;">
            <i class="bi bi-journal-bookmark-fill text-success me-2"></i>Program Studi UIS Lainnya
          </h5>

          @foreach($groupedProdis as $fakultasName => $items)
            <div class="mb-3 last-mb-0">
              <div class="text-uppercase fw-bold text-muted mb-1 px-2" style="font-size: 11px; letter-spacing: 0.6px;">
                {{ $fakultasName }}
              </div>
              <div class="d-flex flex-column gap-1">
                @foreach($items as $item)
                  <a href="{{ route('homepage.program-studi.detail', $item->slug) }}"
                     class="prodi-nav-link {{ $item->id === $prodi->id ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                      <i class="bi {{ $item->icon ?: 'bi-mortarboard-fill' }}"></i>
                      <span>{{ $item->nama }}</span>
                    </span>
                    <i class="bi bi-chevron-right" style="font-size: 11px;"></i>
                  </a>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>

      </div>

    </div>
  </div>
</section>
{{-- LIGHTBOX MODAL ZOOM GAMBAR --}}
@if(count($zoomItems) > 0)
<div class="prodi-lightbox" id="prodiLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau Gambar" onclick="handleProdiLightboxBackdrop(event)">
  <button type="button" class="prodi-lightbox-btn prodi-lightbox-close" onclick="closeProdiLightbox()" aria-label="Tutup">
    <i class="bi bi-x-lg"></i>
  </button>
  @if(count($zoomItems) > 1)
    <button type="button" class="prodi-lightbox-btn prodi-lightbox-prev" onclick="navigateProdiLightbox(-1)" aria-label="Gambar Sebelumnya">
      <i class="bi bi-chevron-left"></i>
    </button>
    <button type="button" class="prodi-lightbox-btn prodi-lightbox-next" onclick="navigateProdiLightbox(1)" aria-label="Gambar Berikutnya">
      <i class="bi bi-chevron-right"></i>
    </button>
  @endif
  <div class="prodi-lightbox-stage">
    <img src="" alt="" id="prodiLightboxImg" class="prodi-lightbox-img" onclick="toggleProdiLightboxZoom(event)">
    <div id="prodiLightboxCaption" class="prodi-lightbox-caption"></div>
  </div>
</div>
@endif
@endsection

@push('scripts')
<script>
  const prodiZoomItems = @json($zoomItems);
  let prodiZoomIndex = 0;

  function openProdiLightbox(index) {
    if (!Array.isArray(prodiZoomItems) || prodiZoomItems.length === 0) return;
    const modal = document.getElementById('prodiLightbox');
    if (!modal) return;

    prodiZoomIndex = Math.max(0, Math.min(index, prodiZoomItems.length - 1));
    renderProdiLightbox();
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function renderProdiLightbox() {
    const img = document.getElementById('prodiLightboxImg');
    const caption = document.getElementById('prodiLightboxCaption');
    const item = prodiZoomItems[prodiZoomIndex];
    if (!img || !item) return;

    img.classList.remove('is-zoomed');
    img.src = item.url;
    img.alt = item.caption || '';
    if (caption) {
      const counter = prodiZoomItems.length > 1 ? ` (${prodiZoomIndex + 1}/${prodiZoomItems.length})` : '';
      caption.textContent = (item.caption || '') + counter + ' · Klik gambar untuk zoom in/out';
    }
  }

  function closeProdiLightbox() {
    const modal = document.getElementById('prodiLightbox');
    const img = document.getElementById('prodiLightboxImg');
    if (modal) modal.classList.remove('is-open');
    if (img) img.classList.remove('is-zoomed');
    document.body.style.overflow = '';
  }

  function navigateProdiLightbox(step) {
    if (!Array.isArray(prodiZoomItems) || prodiZoomItems.length <= 1) return;
    prodiZoomIndex = (prodiZoomIndex + step + prodiZoomItems.length) % prodiZoomItems.length;
    renderProdiLightbox();
  }

  function toggleProdiLightboxZoom(event) {
    event.stopPropagation();
    const img = document.getElementById('prodiLightboxImg');
    if (img) img.classList.toggle('is-zoomed');
  }

  function handleProdiLightboxBackdrop(event) {
    if (event.target && event.target.id === 'prodiLightbox') {
      closeProdiLightbox();
    }
  }

  function checkProdiGalleryEmpty() {
    const grid = document.getElementById('prodiGalleryGrid');
    const card = document.getElementById('prodiGalleryCard');
    if (grid && card && grid.querySelectorAll('.prodi-gallery-col').length === 0) {
      card.style.display = 'none';
    }
  }

  document.addEventListener('keydown', function (e) {
    const modal = document.getElementById('prodiLightbox');
    if (!modal || !modal.classList.contains('is-open')) return;
    if (e.key === 'Escape') closeProdiLightbox();
    if (e.key === 'ArrowRight') navigateProdiLightbox(1);
    if (e.key === 'ArrowLeft') navigateProdiLightbox(-1);
  });
</script>
@endpush

