@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kelola {{ $pageTitle }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item">Akademik</li>
            <li class="breadcrumb-item active">{{ $pageTitle }}</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan pada input form:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('akademik.update', $tipe) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            @php
                                $icons = [
                                    'kurikulum' => 'bi-journal-text text-primary',
                                    'kalender'  => 'bi-calendar-check text-warning',
                                    'pedoman'   => 'bi-book text-success',
                                    'sistem'    => 'bi-laptop text-info',
                                ];
                                $iconClass = $icons[$tipe] ?? 'bi-mortarboard text-primary';
                            @endphp
                            <i class="bi {{ $iconClass }} fs-4"></i>
                            <h5 class="card-title mb-0 p-0 fw-bold text-dark">Formulir Informasi {{ $pageTitle }}</h5>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} onchange="updateKalenderStatusBadge(this.checked)">
                            </div>
                            <span id="kalenderStatusBadge" class="badge rounded-pill px-3 py-1.5 {{ old('is_active', $item->is_active) ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                                <i class="bi {{ old('is_active', $item->is_active) ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                                {{ old('is_active', $item->is_active) ? 'Status: Aktif di Web' : 'Status: Nonaktif' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        @if($tipe === 'kalender')
                            <input type="hidden" name="judul" value="{{ old('judul', $item->judul ?: 'Kalender Akademik Tahun Akademik 2026/2027') }}">
                        @else
                            {{-- Judul & Subjudul --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="judul" class="form-label fw-semibold small text-dark">Judul Utama <span class="text-danger">*</span></label>
                                    <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $item->judul) }}" placeholder="Contoh: {{ $pageTitle }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="subjudul" class="form-label fw-semibold small text-dark">Subjudul / Ringkasan</label>
                                    <input type="text" id="subjudul" name="subjudul" class="form-control @error('subjudul') is-invalid @enderror" value="{{ old('subjudul', $item->subjudul) }}" placeholder="Keterangan singkat pengantar...">
                                </div>
                            </div>

                            {{-- Link URL / Portal Eksternal (Opsional) --}}
                            <div class="mb-3">
                                <label for="link_url" class="form-label fw-semibold small text-dark">
                                    <i class="bi bi-link-45deg text-primary"></i> Link Eksternal / Portal URL <span class="text-muted fw-normal">(Opsional - Terutama untuk SIAKAD/E-Learning)</span>
                                </label>
                                <input type="text" id="link_url" name="link_url" class="form-control @error('link_url') is-invalid @enderror" value="{{ old('link_url', $item->link_url) }}" placeholder="https://siakad.uis.ac.id">
                                <div class="form-text small text-muted">Jika diisi, pengunjung yang mengklik menu dapat langsung diarahkan ke portal tersebut.</div>
                            </div>

                            {{-- Deskripsi Konten Lengkap --}}
                            <div class="mb-4">
                                <label for="deskripsi" class="form-label fw-semibold small text-dark">Konten / Keterangan Lengkap</label>
                                <textarea id="deskripsi" name="deskripsi" class="form-control tinymce-editor @error('deskripsi') is-invalid @enderror" rows="10" placeholder="Tuliskan detail informasi, panduan, jadwal, atau instruksi akademik di sini...">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                            </div>

                            <hr class="my-4 text-muted opacity-25">
                        @endif

                        {{-- Upload Dokumen & Banner --}}
                        <div class="row g-4 mb-4">
                            {{-- Dokumen PDF/Doc/Spreadsheet --}}
                            <div class="{{ $tipe === 'kalender' ? 'col-12' : 'col-md-6' }}">
                                <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                        <h6 class="fw-bold text-dark mb-0">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                                            {{ $tipe === 'kalender' ? 'File Berkas Kalender (PDF / Word / Excel / CSV)' : 'File Dokumen Unduhan' }}
                                        </h6>
                                        @if($tipe === 'kalender')
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">Auto-Read &amp; Edit Manual</span>
                                                <a href="{{ route('homepage.kalender-akademik') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold shadow-none">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Frontend
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="row g-3">
                                        <div class="{{ $tipe === 'kalender' ? 'col-md-6' : 'col-12' }}">
                                            <label for="file_nama" class="form-label fw-semibold small text-dark">Nama Label File / Judul SK (Tampil di Daftar PDF Terbaru)</label>
                                            <input type="text" id="file_nama" name="file_nama" class="form-control rounded-3" value="{{ old('file_nama', $item->file_nama) }}" placeholder="Contoh: SK Penetapan Kalender Akademik UIS TA 2026/2027">
                                        </div>

                                        <div class="{{ $tipe === 'kalender' ? 'col-md-6' : 'col-12' }}">
                                            <label for="file_dokumen" class="form-label fw-semibold small text-dark">Upload Berkas Kalender Baru</label>
                                            <input type="file" id="file_dokumen" name="file_dokumen" class="form-control rounded-3 @error('file_dokumen') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.zip,.rar">
                                            <div class="form-text small text-muted">
                                                @if($tipe === 'kalender')
                                                    <i class="bi bi-info-circle text-success me-1"></i>Mendukung <strong>PDF, Word (.docx), Excel (.xlsx/.xls), dan CSV</strong>.
                                                @else
                                                    Format: PDF, DOC, DOCX, XLS (Maks. 100MB).
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @if($tipe === 'kalender')
                                        <div class="mt-3 p-2.5 bg-white rounded-3 border">
                                            <div class="form-check form-switch mb-0">
                                                <input type="hidden" name="auto_parse_file" value="0">
                                                <input class="form-check-input" type="checkbox" role="switch" id="auto_parse_file" name="auto_parse_file" value="1" checked>
                                                <label class="form-check-label small fw-semibold text-dark" for="auto_parse_file">
                                                    Otomatis baca &amp; impor jadwal dari berkas baru yang diunggah ke tabel kalender di bawah
                                                </label>
                                            </div>
                                            <div class="text-muted mt-1" style="font-size: 11.5px;">
                                                Nonaktifkan opsi ini jika Anda hanya ingin mengganti lampiran PDF unduhan tanpa menimpa perubahan manual di tabel agenda di bawah.
                                            </div>
                                        </div>
                                    @endif

                                    @if($item->file_dokumen)
                                        <div class="mt-3 p-2.5 bg-white rounded-3 border d-flex align-items-center justify-content-between shadow-xs">
                                            <div class="d-flex align-items-center gap-2 text-truncate pe-2">
                                                <i class="bi bi-file-earmark-check-fill text-success fs-4"></i>
                                                <div class="text-truncate">
                                                    <span class="small fw-bold text-dark text-truncate d-block">{{ $item->file_nama ?: 'Dokumen Terlampir' }}</span>
                                                    <span class="text-muted" style="font-size: 11px;">Aktif di bagian FILE PDF TERBARU &amp; dapat dibaca ulang ke kalender</span>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1.5">
                                                <a href="{{ $item->file_dokumen_url }}" target="_blank" class="btn btn-sm btn-outline-success px-3 rounded-pill fw-semibold shadow-none">
                                                    <i class="bi bi-eye me-1"></i> Unduh / Buka
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Gambar Banner / Cover (Khusus Kurikulum / Pedoman / Sistem) --}}
                            @if($tipe !== 'kalender')
                            <div class="col-md-6">
                                <div class="p-3 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="fw-bold text-dark mb-0">
                                            <i class="bi bi-image-fill text-primary me-1"></i> Gambar Banner / Infografis Cover
                                        </h6>
                                        <span class="badge bg-light text-muted border rounded-pill small">Opsional</span>
                                    </div>

                                    <div class="mb-2">
                                        <label for="gambar" class="form-label fw-semibold small text-dark">Upload Gambar Baru</label>
                                        <input type="file" id="gambar" name="gambar" class="form-control rounded-3 @error('gambar') is-invalid @enderror" accept="image/*">
                                        <div class="form-text small text-muted">Format: JPEG, PNG, JPG, WEBP (Maks. 20 MB). Ditampilkan pada frontend.</div>
                                    </div>

                                    @if($item->gambar)
                                        <div class="mt-3 text-center p-2.5 bg-white rounded-3 border shadow-xs">
                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="img-fluid rounded-2" style="max-height: 130px; object-fit: contain;">
                                            <div class="small text-muted mt-1 fw-semibold"><i class="bi bi-check-circle text-success me-1"></i>Gambar saat ini terpasang</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>

                        @if($tipe === 'kalender')
                        {{-- Linimasa Agenda Kalender (Hasil Ekstraksi Dokumen & Pengelola Interaktif) --}}
                        @php
                            $agendas = old('agenda_items', $item->agenda_items ?? []);
                            if (empty($agendas)) {
                                $agendas = app(\App\Services\KalenderParserService::class)->getDefaultAcademicEvents();
                            }
                            $countTotal = count($agendas);
                            $countAktif = collect($agendas)->filter(fn($a) => ($a['is_active'] ?? true))->count();
                            $countNonaktif = $countTotal - $countAktif;
                        @endphp

                        @php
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

                        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: #fbfdfc; border: 1px solid #d4edda !important;">
                            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                            <i class="bi bi-calendar-week-fill text-success"></i>
                                            Linimasa Agenda Kalender (Sinkron 9 Warna Frontend)
                                        </h6>
                                    </div>
                                    <div class="small text-muted">
                                        Anda dapat <strong>mengunggah berkas</strong> untuk impor otomatis atau <strong>edit manual langsung</strong> di tabel ini (status, semester, tanggal, dan 9 kategori warna sama persis dengan frontend).
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 small fw-semibold">
                                        Total: <strong id="statTotalAgenda">{{ $countTotal }}</strong>
                                    </span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 small fw-semibold">
                                        Aktif: <strong id="statAktifAgenda">{{ $countAktif }}</strong>
                                    </span>
                                    <span class="badge bg-secondary-subtle text-muted rounded-pill px-2.5 py-1 small fw-semibold">
                                        Nonaktif: <strong id="statNonaktifAgenda">{{ $countNonaktif }}</strong>
                                    </span>

                                    @if($item->file_dokumen)
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" onclick="triggerSyncDokumen()" title="Baca ulang tanggal dan kegiatan dari berkas kalender terunggah">
                                        <i class="bi bi-arrow-repeat me-1"></i> Baca Ulang Berkas
                                    </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 ms-1 fw-bold" onclick="tambahBarisAgenda()" style="background: #046B26; border-color: #046B26;">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Agenda
                                    </button>
                                </div>
                            </div>

                            {{-- Panduan 9 Warna Frontend + Filter Semester & Pencarian Cepat --}}
                            <div class="px-3 pt-3 pb-2 bg-white border-bottom">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    @foreach($katColorMap as $kKey => $kInfo)
                                        <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded border bg-light" style="font-size: 11px; font-weight: 600;">
                                            <span style="width:11px;height:11px;border-radius:3px;background:{{ $kInfo['hex'] }};display:inline-block;"></span>
                                            <span>{{ $kInfo['label'] }}</span>
                                        </span>
                                    @endforeach
                                </div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Filter Semester Admin">
                                        <button type="button" class="btn btn-success active fw-semibold admin-sem-btn" data-sem="all" onclick="filterAdminAgenda('all', this)">Semua</button>
                                        <button type="button" class="btn btn-outline-secondary fw-semibold admin-sem-btn" data-sem="Ganjil" onclick="filterAdminAgenda('Ganjil', this)">Ganjil (Sept - Feb)</button>
                                        <button type="button" class="btn btn-outline-secondary fw-semibold admin-sem-btn" data-sem="Genap" onclick="filterAdminAgenda('Genap', this)">Genap (Mar - Agt)</button>
                                    </div>
                                    <div style="min-width: 240px;">
                                        <input type="search" id="adminAgendaSearch" class="form-control form-control-sm" placeholder="Cari nama kegiatan atau keterangan..." oninput="applyAdminAgendaFilters()">
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-3">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle mb-0" id="tabelAgendaKalender">
                                        <thead class="table-light text-muted small text-uppercase">
                                            <tr>
                                                <th class="text-center" style="width: 75px;">Status</th>
                                                <th style="width: 105px;">Semester</th>
                                                <th>Nama Kegiatan Akademik</th>
                                                <th style="width: 135px;">Tgl Mulai</th>
                                                <th style="width: 135px;">Tgl Selesai</th>
                                                <th style="width: 205px;">Kategori Warna</th>
                                                <th>Keterangan / Lokasi</th>
                                                <th class="text-center" style="width: 50px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyAgenda">
                                            @forelse($agendas as $i => $ag)
                                                @php
                                                    $isRowActive = ($ag['is_active'] ?? true) == true;
                                                    $rowKat = array_key_exists(($ag['kategori'] ?? ''), $katColorMap) ? $ag['kategori'] : 'Akademik';
                                                    $rowHex = $katColorMap[$rowKat]['hex'];
                                                @endphp
                                                <tr class="{{ $isRowActive ? '' : 'table-light opacity-75' }}" data-semester="{{ $ag['semester'] ?? 'Ganjil' }}">
                                                    <td class="text-center">
                                                        <div class="form-check form-switch d-inline-block mb-0">
                                                            <input type="hidden" name="agenda_items[{{ $i }}][is_active]" value="0">
                                                            <input class="form-check-input" type="checkbox" role="switch" name="agenda_items[{{ $i }}][is_active]" value="1" {{ $isRowActive ? 'checked' : '' }} onchange="toggleRowActive(this)" title="Aktifkan / Nonaktifkan Agenda Ini">
                                                        </div>
                                                        <div class="small fw-semibold status-row-label" style="font-size: 10px; color: {{ $isRowActive ? '#046B26' : '#6c757d' }};">
                                                            {{ $isRowActive ? 'Aktif' : 'Nonaktif' }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <select name="agenda_items[{{ $i }}][semester]" class="form-select form-select-sm" onchange="this.closest('tr').setAttribute('data-semester', this.value)">
                                                            <option value="Ganjil" {{ ($ag['semester'] ?? '') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                                            <option value="Genap" {{ ($ag['semester'] ?? '') === 'Genap' ? 'selected' : '' }}>Genap</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="agenda_items[{{ $i }}][kegiatan]" class="form-control form-control-sm agenda-kegiatan-input" value="{{ $ag['kegiatan'] ?? '' }}" placeholder="Contoh: Registrasi Ulang & KRS" required>
                                                    </td>
                                                    <td>
                                                        <input type="date" name="agenda_items[{{ $i }}][tanggal_mulai]" class="form-control form-control-sm" value="{{ $ag['tanggal_mulai'] ?? '' }}" required>
                                                    </td>
                                                    <td>
                                                        <input type="date" name="agenda_items[{{ $i }}][tanggal_selesai]" class="form-control form-control-sm" value="{{ $ag['tanggal_selesai'] ?? '' }}">
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-1.5">
                                                            <span class="kat-color-dot flex-shrink-0" style="width:16px;height:16px;border-radius:4px;background:{{ $rowHex }};border:1px solid rgba(0,0,0,0.18);"></span>
                                                            <select name="agenda_items[{{ $i }}][kategori]" class="form-select form-select-sm" onchange="updateRowColorDot(this)">
                                                                @foreach($katColorMap as $kVal => $kMeta)
                                                                    <option value="{{ $kVal }}" {{ $rowKat === $kVal ? 'selected' : '' }}>{{ $kMeta['label'] }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="agenda_items[{{ $i }}][keterangan]" class="form-control form-control-sm agenda-ket-input" value="{{ $ag['keterangan'] ?? '' }}" placeholder="Catatan / Info portal">
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-outline-danger p-1 rounded-2" onclick="hapusBarisAgenda(this)" title="Hapus baris">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr id="emptyRowAgenda">
                                                    <td colspan="8" class="text-center py-3 text-muted small">
                                                        Belum ada linimasa agenda. Unggah berkas kalender di atas atau klik "Tambah Agenda".
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <script>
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
                            const dot = selectEl.closest('td')?.querySelector('.kat-color-dot');
                            if (dot) {
                                dot.style.background = adminKatColors[selectEl.value] || '#2A9D8F';
                            }
                        }

                        function filterAdminAgenda(sem, btn) {
                            activeAdminSem = sem;
                            document.querySelectorAll('.admin-sem-btn').forEach(b => {
                                b.classList.remove('btn-success', 'active');
                                b.classList.add('btn-outline-secondary');
                            });
                            if (btn) {
                                btn.classList.remove('btn-outline-secondary');
                                btn.classList.add('btn-success', 'active');
                            }
                            applyAdminAgendaFilters();
                        }

                        function applyAdminAgendaFilters() {
                            const q = (document.getElementById('adminAgendaSearch')?.value || '').trim().toLowerCase();
                            const rows = document.querySelectorAll('#tbodyAgenda tr:not(#emptyRowAgenda)');
                            rows.forEach(tr => {
                                const rowSem = tr.getAttribute('data-semester') || 'Ganjil';
                                const keg = (tr.querySelector('.agenda-kegiatan-input')?.value || '').toLowerCase();
                                const ket = (tr.querySelector('.agenda-ket-input')?.value || '').toLowerCase();
                                const semMatch = activeAdminSem === 'all' || rowSem === activeAdminSem;
                                const textMatch = q === '' || keg.includes(q) || ket.includes(q);
                                tr.style.display = (semMatch && textMatch) ? '' : 'none';
                            });
                        }

                        function toggleRowActive(switchEl) {
                            const tr = switchEl.closest('tr');
                            const label = tr.querySelector('.status-row-label');
                            if (switchEl.checked) {
                                tr.classList.remove('table-light', 'opacity-75');
                                if (label) {
                                    label.innerText = 'Aktif';
                                    label.style.color = '#046B26';
                                }
                            } else {
                                tr.classList.add('table-light', 'opacity-75');
                                if (label) {
                                    label.innerText = 'Nonaktif';
                                    label.style.color = '#6c757d';
                                }
                            }
                            recountStats();
                        }

                        function recountStats() {
                            const rows = document.querySelectorAll('#tbodyAgenda tr:not(#emptyRowAgenda)');
                            let total = rows.length;
                            let aktif = 0;
                            rows.forEach(r => {
                                const sw = r.querySelector('input[type="checkbox"]');
                                if (sw && sw.checked) aktif++;
                            });
                            const statTotal = document.getElementById('statTotalAgenda');
                            const statAktif = document.getElementById('statAktifAgenda');
                            const statNonaktif = document.getElementById('statNonaktifAgenda');
                            if (statTotal) statTotal.innerText = total;
                            if (statAktif) statAktif.innerText = aktif;
                            if (statNonaktif) statNonaktif.innerText = (total - aktif);
                        }

                        function tambahBarisAgenda() {
                            const emptyRow = document.getElementById('emptyRowAgenda');
                            if (emptyRow) emptyRow.remove();

                            const defaultSem = activeAdminSem === 'Genap' ? 'Genap' : 'Ganjil';
                            const tbody = document.getElementById('tbodyAgenda');
                            const tr = document.createElement('tr');
                            tr.setAttribute('data-semester', defaultSem);
                            tr.innerHTML = `
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block mb-0">
                                        <input type="hidden" name="agenda_items[${agendaIndex}][is_active]" value="0">
                                        <input class="form-check-input" type="checkbox" role="switch" name="agenda_items[${agendaIndex}][is_active]" value="1" checked onchange="toggleRowActive(this)" title="Aktifkan / Nonaktifkan Agenda Ini">
                                    </div>
                                    <div class="small fw-semibold status-row-label" style="font-size: 10px; color: #046B26;">Aktif</div>
                                </td>
                                <td>
                                    <select name="agenda_items[${agendaIndex}][semester]" class="form-select form-select-sm" onchange="this.closest('tr').setAttribute('data-semester', this.value)">
                                        <option value="Ganjil" ${defaultSem === 'Ganjil' ? 'selected' : ''}>Ganjil</option>
                                        <option value="Genap" ${defaultSem === 'Genap' ? 'selected' : ''}>Genap</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="agenda_items[${agendaIndex}][kegiatan]" class="form-control form-control-sm agenda-kegiatan-input" placeholder="Nama kegiatan akademik" required>
                                </td>
                                <td>
                                    <input type="date" name="agenda_items[${agendaIndex}][tanggal_mulai]" class="form-control form-control-sm" required>
                                </td>
                                <td>
                                    <input type="date" name="agenda_items[${agendaIndex}][tanggal_selesai]" class="form-control form-control-sm">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="kat-color-dot flex-shrink-0" style="width:16px;height:16px;border-radius:4px;background:#2A9D8F;border:1px solid rgba(0,0,0,0.18);"></span>
                                        <select name="agenda_items[${agendaIndex}][kategori]" class="form-select form-select-sm" onchange="updateRowColorDot(this)">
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
                                    <input type="text" name="agenda_items[${agendaIndex}][keterangan]" class="form-control form-control-sm agenda-ket-input" placeholder="Catatan / Info portal">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger p-1 rounded-2" onclick="hapusBarisAgenda(this)" title="Hapus baris">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            `;
                            tbody.appendChild(tr);
                            agendaIndex++;
                            recountStats();
                            tr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }

                        function hapusBarisAgenda(btn) {
                            btn.closest('tr').remove();
                            recountStats();
                        }

                        function triggerSyncDokumen() {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    title: 'Baca Ulang Berkas Kalender?',
                                    text: 'Sistem akan membaca ulang berkas kalender yang tersimpan dan menyinkronkan daftar tanggal ke tabel kalender.',
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#046B26',
                                    cancelButtonColor: '#6c757d',
                                    confirmButtonText: 'Ya, Baca Ulang',
                                    cancelButtonText: 'Batal',
                                    reverseButtons: true
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById('formHiddenSyncDokumen').submit();
                                    }
                                });
                            } else if (confirm('Sistem akan membaca ulang berkas kalender yang tersimpan dan menyinkronkan daftar tanggal ke tabel kalender. Lanjutkan?')) {
                                document.getElementById('formHiddenSyncDokumen').submit();
                            }
                        }
                        </script>
                        @endif

                    </div>

                    <script>
                    function updateKalenderStatusBadge(checked) {
                        const badge = document.getElementById('kalenderStatusBadge');
                        if (!badge) return;
                        if (checked) {
                            badge.className = 'badge rounded-pill px-3 py-1.5 bg-success text-white';
                            badge.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Status: Aktif di Web';
                        } else {
                            badge.className = 'badge rounded-pill px-3 py-1.5 bg-secondary text-white';
                            badge.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Status: Nonaktif';
                        }
                    }
                    </script>

                    <div class="card-footer bg-light py-3 d-flex justify-content-between align-items-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 rounded-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold" style="background: #046B26; border-color: #046B26;">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Data {{ $pageTitle }}
                        </button>
                    </div>
                </div>
            </form>

            @if($tipe === 'kalender')
            <form id="formHiddenSyncDokumen" action="{{ route('akademik.kalender.sync') }}" method="POST" class="d-none">
                @csrf
            </form>
            @endif

        </div>
    </div>
</section>
@endsection
