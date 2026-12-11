@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Post / Berita</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Post</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-10 col-md-12">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Post & Berita UIS
                </h5>
            </div>
            <div class="card-body pt-4">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Periksa kembali data Anda:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Judul Post / Berita <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $news->title) }}"
                               placeholder="Masukkan judul artikel/berita"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            Deskripsi Singkat <span class="text-danger">*</span>
                        </label>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="2"
                                  placeholder="Deskripsi singkat atau kutipan artikel"
                                  required>{{ old('description', $news->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Isi Konten (TinyMCE) --}}
                    <div class="mb-3">
                        <label for="content" class="form-label fw-semibold">
                            Konten Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea id="content"
                                  name="content"
                                  class="form-control @error('content') is-invalid @enderror"
                                  rows="10">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Baris Pengaturan: Kategori & Tanggal Publish --}}
                    <div class="row mb-3">
                        {{-- Kategori --}}
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="category" class="form-label fw-semibold">
                                Kategori Berita <span class="text-danger">*</span>
                            </label>
                            @php $cat = old('category', $news->category); @endphp
                            <select id="category"
                                    name="category"
                                    class="form-select @error('category') is-invalid @enderror"
                                    required>
                                <option value="Berita Universitas"          {{ $cat == 'Berita Universitas' ? 'selected' : '' }}>Berita Universitas</option>
                                <option value="Berita Humas"                {{ $cat == 'Berita Humas' ? 'selected' : '' }}>Berita Humas</option>
                                <option value="Prestasi Mahasiswa"          {{ $cat == 'Prestasi Mahasiswa' ? 'selected' : '' }}>Prestasi Mahasiswa</option>
                                <option value="Akademik & Kemahasiswaan"    {{ $cat == 'Akademik & Kemahasiswaan' ? 'selected' : '' }}>Akademik & Kemahasiswaan</option>
                                <option value="Teknologi & Rekayasa"        {{ $cat == 'Teknologi & Rekayasa' ? 'selected' : '' }}>Teknologi & Rekayasa</option>
                                <option value="Bisnis & Manajemen"          {{ $cat == 'Bisnis & Manajemen' ? 'selected' : '' }}>Bisnis & Manajemen</option>
                                <option value="K3 & Lingkungan Industri"    {{ $cat == 'K3 & Lingkungan Industri' ? 'selected' : '' }}>K3 & Lingkungan Industri</option>
                                <option value="Penelitian & Riset"          {{ $cat == 'Penelitian & Riset' ? 'selected' : '' }}>Penelitian & Riset</option>
                                <option value="Pengabdian Masyarakat"       {{ $cat == 'Pengabdian Masyarakat' ? 'selected' : '' }}>Pengabdian Masyarakat</option>
                                <option value="Kerjasama Industri"          {{ $cat == 'Kerjasama Industri' ? 'selected' : '' }}>Kerjasama Industri</option>
                                <option value="Pengumuman & Agenda"         {{ $cat == 'Pengumuman & Agenda' ? 'selected' : '' }}>Pengumuman & Agenda</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Publish (Timestamp) --}}
                        <div class="col-md-6">
                            <label for="published_at" class="form-label fw-semibold">
                                Edit Timestamp Waktu Publish <span class="text-muted small fw-normal">(Opsional)</span>
                            </label>
                            @php
                                $currentPublishDate = old('published_at');
                                if ($currentPublishDate === null && ($news->published_at || $news->created_at)) {
                                    $currentPublishDate = ($news->published_at ?? $news->created_at)->format('Y-m-d\TH:i:s');
                                }
                            @endphp
                            <div class="input-group">
                                <input type="datetime-local"
                                       id="published_at"
                                       name="published_at"
                                       step="1"
                                       class="form-control @error('published_at') is-invalid @enderror"
                                       value="{{ $currentPublishDate }}">
                                <button type="button" class="btn btn-outline-success btn-sm px-3 text-nowrap fw-medium" onclick="setNowTimestamp('published_at')">
                                    Waktu Sekarang
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3 text-nowrap fw-medium" onclick="document.getElementById('published_at').value = ''">
                                    Kosongkan
                                </button>
                            </div>
                            <div class="form-text text-muted small">
                                Jika <strong>tidak diisi (dikosongkan)</strong> maka otomatis memakai <strong>waktu sekarang</strong> saat disimpan. Jika <strong>diisi</strong> maka waktu yang diisi yang dipakai.
                            </div>
                            @error('published_at')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Baris: Status + Artikel Unggulan --}}
                    <div class="row mb-4">
                        {{-- Status --}}
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="status" class="form-label fw-semibold">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>Published (Terbit)</option>
                                <option value="draft"     {{ old('status', $news->status) == 'draft'     ? 'selected' : '' }}>Draft</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Artikel Unggulan --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold d-block">Artikel Unggulan</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="is_featured"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    Jadikan Berita Utama
                                </label>
                            </div>
                            <div class="form-text text-muted small">
                                <i class="bi bi-star-fill text-warning"></i> Ditampilkan di banner sorotan utama.
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail --}}
                    <div class="mb-4 p-3 rounded bg-light border">
                        <div class="row">
                            {{-- Thumbnail Saat Ini --}}
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label fw-semibold">Thumbnail Saat Ini</label>
                                <div>
                                    @if ($news->thumbnail)
                                        <img src="{{ asset('storage/' . $news->thumbnail) }}"
                                             alt="{{ $news->title }}"
                                             class="img-thumbnail rounded shadow-sm"
                                             style="max-height: 140px; object-fit: cover;">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="remove_thumbnail" id="remove_thumbnail" value="1">
                                            <label class="form-check-label text-danger small fw-semibold" for="remove_thumbnail">
                                                <i class="bi bi-trash me-1"></i> Hapus thumbnail saat ini (jadikan tanpa thumbnail)
                                            </label>
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded border shadow-sm"
                                             style="width: 180px; height: 120px; background-color: #e2e8f0; color: #64748b;">
                                            <i class="bi bi-image" style="font-size: 2.5rem; line-height: 1;"></i>
                                        </div>
                                        <small class="text-muted d-block mt-1">Belum ada thumbnail (kosong)</small>
                                    @endif
                                </div>
                            </div>

                            {{-- Ganti Thumbnail --}}
                            <div class="col-md-8">
                                <label for="thumbnail" class="form-label fw-semibold">
                                    Ganti Thumbnail <span class="text-muted small">(Opsional)</span>
                                </label>
                                <input type="file"
                                       id="thumbnail"
                                       name="thumbnail"
                                       class="form-control @error('thumbnail') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewThumbnail(this)">
                                <div class="form-text text-muted">
                                    Kosongkan jika tidak ingin mengganti. Format: JPG, JPEG, PNG, WebP. Maks: 20 MB.
                                </div>
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                {{-- Preview thumbnail baru --}}
                                <div id="thumbnailPreviewWrap" class="mt-2 d-none">
                                    <p class="small text-muted mb-1 fw-semibold">Preview Baru:</p>
                                    <img id="thumbnailPreview"
                                         src=""
                                         alt="Preview Thumbnail"
                                         class="img-thumbnail rounded"
                                         style="max-height: 120px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        {{-- Teks / Keterangan di Bawah Thumbnail (Caption) --}}
                        <div class="mt-3 pt-3 border-top">
                            <label for="thumbnail_caption" class="form-label fw-semibold">
                                <i class="bi bi-card-text me-1 text-success"></i> Teks / Keterangan di Bawah Gambar (Caption Foto) <span class="text-muted small fw-normal">(Opsional)</span>
                            </label>
                            <textarea id="thumbnail_caption"
                                      name="thumbnail_caption"
                                      class="form-control @error('thumbnail_caption') is-invalid @enderror"
                                      rows="2"
                                      placeholder="Tuliskan keterangan/caption foto yang akan tampil tepat di bawah gambar thumbnail">{{ old('thumbnail_caption', $news->thumbnail_caption) }}</textarea>
                            <div class="form-text text-muted small">
                                <i class="bi bi-info-circle me-1"></i> Teks ini akan ditampilkan sebagai keterangan/caption resmi tepat di bawah gambar thumbnail utama pada artikel berita.
                            </div>
                            @error('thumbnail_caption')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Galeri Foto Berita & Checklist Tampil di Galeri --}}
                    <div class="mb-4 p-3 rounded bg-light border">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <label class="form-label fw-semibold mb-0">
                                    <i class="bi bi-images me-1 text-success"></i> Galeri Foto Dokumentasi & Sinkronisasi Galeri
                                </label>
                                <div class="small text-muted">Kelola multi-foto dokumentasi untuk berita ini dan atur penampilannya di halaman Galeri Dokumentasi.</div>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Multi-Foto (Maks. 20)</span>
                        </div>

                        {{-- Checklist Tampilkan di Halaman Galeri --}}
                        @php
                            $showInGallery = (bool) old('show_in_gallery', $news->show_in_gallery);
                            $galCat = old('gallery_category', $news->gallery_category);
                        @endphp
                        <div class="p-3 bg-white rounded border mb-3">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="show_in_gallery"
                                       name="show_in_gallery"
                                       value="1"
                                       onchange="toggleGallerySyncOptions()"
                                       {{ $showInGallery ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark" for="show_in_gallery">
                                    Tampilkan berita ini di Halaman Galeri Dokumentasi
                                </label>
                            </div>
                            <div class="form-text text-muted small mt-1">
                                Jika <strong>dinonaktifkan</strong>, album berita ini otomatis ditarik dari halaman Galeri Dokumentasi (foto di dalam artikel tetap tersimpan).
                            </div>

                            {{-- Pengaturan Tambahan Saat Checklist Galeri Aktif --}}
                            <div id="gallerySyncOptions" class="mt-3 pt-3 border-top {{ $showInGallery ? '' : 'd-none' }}">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-6">
                                        <label for="gallery_category" class="form-label small fw-semibold mb-1">
                                            Kategori Halaman Galeri
                                        </label>
                                        <select id="gallery_category"
                                                name="gallery_category"
                                                class="form-select form-select-sm @error('gallery_category') is-invalid @enderror">
                                            <option value="" {{ $galCat == '' ? 'selected' : '' }}>Otomatis (mengikuti kategori berita)</option>
                                            <option value="universitas" {{ $galCat == 'universitas' ? 'selected' : '' }}>Galeri Universitas</option>
                                            <option value="humas" {{ $galCat == 'humas' ? 'selected' : '' }}>Galeri Humas</option>
                                        </select>
                                        @error('gallery_category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-success py-2 px-3 mb-0 small border-0">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Cover album memakai <strong>Thumbnail Berita</strong> (atau foto pertama galeri). Semua foto tampil sebagai 1 album saat status <strong>Published</strong>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Galeri Yang Sudah Ada --}}
                        @if(!empty($news->gallery) && is_array($news->gallery) && count($news->gallery) > 0)
                            <div class="mt-2 mb-3 p-3 bg-white rounded border">
                                <p class="small fw-semibold text-dark mb-2">
                                    <i class="bi bi-collection-play me-1 text-success"></i> Foto Galeri Tersimpan ({{ count($news->gallery) }} foto):
                                </p>
                                <div class="row g-2">
                                    @foreach($news->gallery as $gIndex => $imgPath)
                                        <div class="col-6 col-sm-4 col-md-3">
                                            <div class="card h-100 border p-1 position-relative shadow-sm saved-gallery-card" id="saved_card_{{ $gIndex }}" style="transition: all 0.2s ease;">
                                                <img src="{{ asset('storage/' . $imgPath) }}" class="rounded w-100" style="height: 100px; object-fit: cover;">
                                                <div class="form-check p-1 bg-white rounded border mt-1 mx-auto w-100 text-center">
                                                    <input class="form-check-input ms-1" type="checkbox" name="delete_gallery_images[]" value="{{ $imgPath }}" id="del_img_{{ $gIndex }}" onchange="toggleSavedCardDelete(this, 'saved_card_{{ $gIndex }}')">
                                                    <label class="form-check-label small text-danger fw-semibold ms-1" for="del_img_{{ $gIndex }}" style="font-size: 11px; cursor: pointer;">
                                                        Hapus Foto
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="form-text text-muted small mt-2">
                                    <i class="bi bi-info-circle"></i> Centang opsi <strong>"Hapus Foto"</strong> pada foto yang ingin dihapus saat menyimpan perubahan.
                                </div>
                            </div>
                        @endif

                        {{-- Tambah Foto Galeri Baru (Dropzone Multi-Foto) --}}
                        <div class="mt-2">
                            <label class="form-label small fw-semibold text-dark mb-2">
                                Tambah Foto Baru ke Galeri:
                            </label>
                            <div id="galleryDropzone"
                                 class="p-4 text-center bg-white rounded border border-2 border-dashed position-relative"
                                 style="border-style: dashed !important; border-color: #cbd5e1 !important; cursor: pointer; transition: all 0.2s ease;"
                                 onclick="document.getElementById('gallery').click()">
                                <i class="bi bi-cloud-arrow-up text-success" style="font-size: 2rem;"></i>
                                <div class="fw-semibold text-dark mt-1">Klik atau tarik (drag & drop) banyak foto baru ke sini</div>
                                <div class="small text-muted">Foto baru akan ditambahkan ke daftar yang sudah ada (JPG, PNG, WebP · Maks. 20 foto sekali unggah).</div>
                            </div>

                            <input type="file"
                                   id="gallery"
                                   name="gallery[]"
                                   class="d-none @error('gallery') is-invalid @enderror @error('gallery.*') is-invalid @enderror"
                                   multiple
                                   accept="image/*"
                                   onchange="handleGalleryFiles(this.files)">
                            @error('gallery')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('gallery.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- Preview Foto Baru yang Akan Diupload --}}
                            <div id="galleryPreviewContainer" class="mt-3 d-none">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="small fw-semibold text-dark" id="galleryCountText">Foto Baru Terpilih: 0</span>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="document.getElementById('gallery').click()">
                                            <i class="bi bi-plus-lg"></i> Tambah Foto Lagi
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearGallery()">
                                            <i class="bi bi-trash"></i> Hapus Semua
                                        </button>
                                    </div>
                                </div>
                                <div id="galleryGrid" class="row g-2"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('news.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary" style="background: var(--uis-purple); border-color: var(--uis-purple);">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setNowTimestamp(inputId) {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const formatted = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        document.getElementById(inputId).value = formatted;
    }

    function previewThumbnail(input) {
        const wrap = document.getElementById('thumbnailPreviewWrap');
        const img = document.getElementById('thumbnailPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            wrap.classList.add('d-none');
        }
    }

    function toggleGallerySyncOptions() {
        const checkbox = document.getElementById('show_in_gallery');
        const options = document.getElementById('gallerySyncOptions');
        if (!checkbox || !options) return;
        options.classList.toggle('d-none', !checkbox.checked);
    }

    function toggleSavedCardDelete(checkbox, cardId) {
        const card = document.getElementById(cardId);
        if (!card) return;
        if (checkbox.checked) {
            card.style.opacity = '0.45';
            card.classList.add('border-danger');
        } else {
            card.style.opacity = '1';
            card.classList.remove('border-danger');
        }
    }

    const galleryFilesStore = new DataTransfer();
    const MAX_GALLERY_FILES = 20;

    function formatFileSize(bytes) {
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(0) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function handleGalleryFiles(fileList) {
        if (!fileList || fileList.length === 0) return;

        let skippedLimit = false;
        Array.from(fileList).forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            if (galleryFilesStore.files.length >= MAX_GALLERY_FILES) {
                skippedLimit = true;
                return;
            }
            galleryFilesStore.items.add(file);
        });

        if (skippedLimit) {
            alert(`Maksimal ${MAX_GALLERY_FILES} foto baru dalam sekali unggah.`);
        }

        syncGalleryInput();
        renderGalleryPreview();
    }

    function removeGalleryFile(index) {
        const updated = new DataTransfer();
        Array.from(galleryFilesStore.files).forEach((file, i) => {
            if (i !== index) updated.items.add(file);
        });
        galleryFilesStore.items.clear();
        Array.from(updated.files).forEach((file) => galleryFilesStore.items.add(file));
        syncGalleryInput();
        renderGalleryPreview();
    }

    function syncGalleryInput() {
        const input = document.getElementById('gallery');
        if (input) input.files = galleryFilesStore.files;
    }

    function renderGalleryPreview() {
        const container = document.getElementById('galleryPreviewContainer');
        const grid = document.getElementById('galleryGrid');
        const countText = document.getElementById('galleryCountText');
        grid.innerHTML = '';

        const files = Array.from(galleryFilesStore.files);
        if (files.length === 0) {
            container.classList.add('d-none');
            return;
        }

        countText.innerText = `Foto Baru Terpilih: ${files.length} / ${MAX_GALLERY_FILES} Gambar`;
        container.classList.remove('d-none');

        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4 col-lg-3';
                col.innerHTML = `
                    <div class="card h-100 shadow-sm border p-1 position-relative">
                        <img src="${e.target.result}" class="rounded w-100" style="height: 100px; object-fit: cover;">
                        <span class="badge bg-dark position-absolute top-0 start-0 m-2 opacity-75">+${index + 1}</span>
                        <button type="button"
                                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 p-0 d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 24px; height: 24px;"
                                title="Hapus foto ini"
                                onclick="removeGalleryFile(${index})">
                            <i class="bi bi-x" style="font-size: 14px;"></i>
                        </button>
                        <div class="d-flex justify-content-between align-items-center gap-1 mt-1 px-1" style="font-size: 11px;">
                            <span class="text-truncate text-muted">${file.name}</span>
                            <span class="text-secondary text-nowrap">${formatFileSize(file.size)}</span>
                        </div>
                    </div>
                `;
                grid.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    function clearGallery() {
        galleryFilesStore.items.clear();
        syncGalleryInput();
        renderGalleryPreview();
    }

    (function initGalleryDropzone() {
        const dz = document.getElementById('galleryDropzone');
        if (!dz) return;
        ['dragenter', 'dragover'].forEach(evt => {
            dz.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dz.style.borderColor = '#046B26';
                dz.style.backgroundColor = '#f0fdf4';
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            dz.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dz.style.borderColor = '#cbd5e1';
                dz.style.backgroundColor = '#ffffff';
            });
        });
        dz.addEventListener('drop', (e) => {
            if (e.dataTransfer && e.dataTransfer.files) {
                handleGalleryFiles(e.dataTransfer.files);
            }
        });
    })();
</script>
@endpush
