@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle mb-4">
    <h1 class="mb-1">Edit Dokumen Akreditasi</h1>
    <nav>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('akreditasi.index') }}">Akreditasi</a></li>
            <li class="breadcrumb-item active">Edit Dokumen</li>
        </ol>
    </nav>
</div>

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kesalahan berikut:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('akreditasi.update', $akreditasi->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 p-4">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-4 d-flex align-items-center gap-2" style="font-size: 16px;">
                    <i class="bi bi-pencil-square text-success"></i> Edit Informasi Akreditasi: {{ $akreditasi->nama }}
                </h5>

                {{-- Baris 1: Tingkat Akreditasi & Fakultas Induk (Dinamis) --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6" id="colTingkat">
                        <label for="tingkat" class="form-label fw-semibold small text-dark">Tingkat Akreditasi <span class="text-danger">*</span></label>
                        <select id="tingkat" name="tingkat" class="form-select @error('tingkat') is-invalid @enderror" required onchange="syncAkreditasiFormFields(this.value)">
                            <option value="universitas" {{ old('tingkat', $akreditasi->tingkat) === 'universitas' ? 'selected' : '' }}>Universitas</option>
                            <option value="fakultas" {{ old('tingkat', $akreditasi->tingkat) === 'fakultas' ? 'selected' : '' }}>Fakultas</option>
                            <option value="prodi" {{ old('tingkat', $akreditasi->tingkat) === 'prodi' ? 'selected' : '' }}>Program Studi</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="wrapFakultasInduk">
                        <label for="kategori_label" class="form-label fw-semibold small text-dark">Fakultas Induk <span class="text-danger">*</span></label>
                        <input type="text" id="kategori_label" name="kategori_label" class="form-control @error('kategori_label') is-invalid @enderror" list="fakultasList" value="{{ old('kategori_label', $akreditasi->kategori_label) }}" placeholder="Pilih atau ketik nama fakultas...">
                        <datalist id="fakultasList">
                            @foreach($fakultasOptions as $key => $label)
                                @if($key !== 'Universitas')
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endif
                            @endforeach
                        </datalist>
                    </div>
                </div>

                {{-- Baris 2: Nama Entitas / Prodi & Jenjang (Dinamis) --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-8" id="colNamaEntitas">
                        <label for="nama" class="form-label fw-semibold small text-dark" id="labelNamaEntitas">Nama Program Studi <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $akreditasi->nama) }}" placeholder="Contoh: Teknik Informatika" required>
                    </div>
                    <div class="col-md-4" id="wrapJenjang">
                        <label for="jenjang" class="form-label fw-semibold small text-dark">Jenjang Pendidikan <span class="text-danger">*</span></label>
                        <select id="jenjang" name="jenjang" class="form-select @error('jenjang') is-invalid @enderror">
                            <option value="S1" {{ old('jenjang', $akreditasi->jenjang) === 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                            <option value="S2" {{ old('jenjang', $akreditasi->jenjang) === 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                        </select>
                    </div>
                </div>

                {{-- Baris 3: Lembaga & Peringkat --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="lembaga" class="form-label fw-semibold small text-dark">Lembaga Akreditasi <span class="text-danger">*</span></label>
                        <input type="text" id="lembaga" name="lembaga" class="form-control @error('lembaga') is-invalid @enderror" list="lembagaList" value="{{ old('lembaga', $akreditasi->lembaga) }}" placeholder="Contoh: BAN-PT / LAM-INFOKOM" required>
                        <datalist id="lembagaList">
                            @foreach($lembagaOptions as $lembaga)
                                <option value="{{ $lembaga }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="col-md-6">
                        <label for="peringkat" class="form-label fw-semibold small text-dark">Peringkat Akreditasi <span class="text-danger">*</span></label>
                        <select id="peringkat" name="peringkat" class="form-select @error('peringkat') is-invalid @enderror" required>
                            @foreach($peringkatOptions as $p)
                                <option value="{{ $p }}" {{ old('peringkat', $akreditasi->peringkat) === $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Baris 4: Nomor SK & Tahun SK --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="nomor_sk" class="form-label fw-semibold small text-dark">Nomor SK Akreditasi</label>
                        <input type="text" id="nomor_sk" name="nomor_sk" class="form-control @error('nomor_sk') is-invalid @enderror" value="{{ old('nomor_sk', $akreditasi->nomor_sk) }}" placeholder="Contoh: 419/SK/BAN-PT/Ak.Ppj/PT/VI/2023" oninput="autoExtractTahunSk(this.value)">
                    </div>
                    <div class="col-md-4">
                        <label for="tahun_sk" class="form-label fw-semibold small text-dark">Tahun SK</label>
                        <input type="text" id="tahun_sk" name="tahun_sk" class="form-control @error('tahun_sk') is-invalid @enderror" value="{{ old('tahun_sk', $akreditasi->tahun_sk) }}" placeholder="2023" maxlength="4">
                    </div>
                </div>

                {{-- Baris 5: Masa Berlaku Sertifikat --}}
                <div class="p-3 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="fw-semibold small text-dark mb-2">Masa Berlaku Sertifikat</div>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label for="tgl_mulai_berlaku" class="form-label text-muted mb-1" style="font-size: 12px;">Berlaku Sejak Tanggal</label>
                            <input type="date" id="tgl_mulai_berlaku" class="form-control form-control-sm" onchange="syncMasaBerlakuText()">
                        </div>
                        <div class="col-md-4">
                            <label for="tgl_akhir_berlaku" class="form-label text-muted mb-1" style="font-size: 12px;">Sampai Dengan Tanggal</label>
                            <input type="date" id="tgl_akhir_berlaku" class="form-control form-control-sm" onchange="syncMasaBerlakuText()">
                        </div>
                        <div class="col-md-4">
                            <label for="masa_berlaku" class="form-label text-muted mb-1" style="font-size: 12px;">Teks Tampil di Web</label>
                            <input type="text" id="masa_berlaku" name="masa_berlaku" class="form-control form-control-sm @error('masa_berlaku') is-invalid @enderror" value="{{ old('masa_berlaku', $akreditasi->masa_berlaku) }}" placeholder="27 Juni 2023 - 27 Juni 2028">
                        </div>
                    </div>
                </div>

                {{-- Link Google Drive --}}
                <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <label for="link_gdrive" class="form-label fw-semibold small text-dark mb-1">
                        <i class="bi bi-link-45deg text-success"></i> Link Dokumen Google Drive
                    </label>
                    <div class="text-muted mb-2" style="font-size: 12px;">
                        Pastikan akses tautan diatur ke <strong>Anyone with the link</strong> agar dapat dibuka pengunjung.
                    </div>
                    <input type="url" id="link_gdrive" name="link_gdrive" class="form-control @error('link_gdrive') is-invalid @enderror" value="{{ old('link_gdrive', $akreditasi->link_gdrive) }}" placeholder="https://drive.google.com/file/d/.../view?usp=sharing">
                    @error('link_gdrive')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Upload Berkas Fisik --}}
                <div class="p-3 rounded-3 bg-white border">
                    <label for="file_sertifikat" class="form-label fw-semibold small text-dark mb-1">
                        Upload Berkas Sertifikat Baru (Opsional)
                    </label>
                    @if($akreditasi->file_sertifikat)
                        <div class="mb-2 p-2 rounded bg-light border d-flex align-items-center justify-content-between">
                            <span class="small text-dark fw-semibold text-truncate pe-2">
                                <i class="bi bi-file-earmark-check text-success me-1"></i> {{ basename($akreditasi->file_sertifikat) }}
                            </span>
                            <a href="{{ $akreditasi->file_url }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2">Buka</a>
                        </div>
                    @endif
                    <input type="file" id="file_sertifikat" name="file_sertifikat" class="form-control @error('file_sertifikat') is-invalid @enderror" accept=".pdf,image/*">
                    <div class="form-text text-muted mt-1" style="font-size: 12px;">Format: PDF, JPG, PNG, WEBP. Maksimal 20 MB.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Pengaturan Publikasi</h6>

                <div class="mb-3">
                    <label for="urutan" class="form-label fw-semibold small text-dark">Urutan Tampilan</label>
                    <input type="number" id="urutan" name="urutan" class="form-control" value="{{ old('urutan', $akreditasi->urutan) }}" min="0">
                    <div class="form-text small">Nomor urut terkecil tampil paling atas.</div>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $akreditasi->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small text-dark" for="is_active">Status Aktif &amp; Tampil di Web</label>
                </div>

                <hr class="my-3">

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success py-2 rounded-3 fw-semibold" style="background: #046B26; border-color: #046B26;">
                        <i class="bi bi-check2 me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('akreditasi.index') }}" class="btn btn-outline-secondary py-2 rounded-3">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
const bulanIdNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function formatTanggalId(isoDate) {
    if (!isoDate) return '';
    const parts = isoDate.split('-');
    if (parts.length !== 3) return isoDate;
    const d = parseInt(parts[2], 10);
    const m = bulanIdNames[parseInt(parts[1], 10) - 1] || parts[1];
    return `${d} ${m} ${parts[0]}`;
}

function syncMasaBerlakuText() {
    const start = document.getElementById('tgl_mulai_berlaku')?.value || '';
    const end = document.getElementById('tgl_akhir_berlaku')?.value || '';
    const target = document.getElementById('masa_berlaku');
    if (!target) return;
    if (start && end) {
        target.value = `${formatTanggalId(start)} - ${formatTanggalId(end)}`;
    } else if (start) {
        target.value = formatTanggalId(start);
    } else if (end) {
        target.value = `s/d ${formatTanggalId(end)}`;
    }
}

function autoExtractTahunSk(skText) {
    const tahunInput = document.getElementById('tahun_sk');
    if (!tahunInput) return;
    const match = (skText || '').match(/(20\d{2})\s*$/);
    if (match) {
        tahunInput.value = match[1];
    }
}

function syncAkreditasiFormFields(val) {
    const wrapFakultas = document.getElementById('wrapFakultasInduk');
    const colTingkat = document.getElementById('colTingkat');
    const kategoriInput = document.getElementById('kategori_label');
    const wrapJenjang = document.getElementById('wrapJenjang');
    const jenjangSelect = document.getElementById('jenjang');
    const colNama = document.getElementById('colNamaEntitas');
    const labelNama = document.getElementById('labelNamaEntitas');
    const namaInput = document.getElementById('nama');

    if (val === 'universitas') {
        wrapFakultas.classList.add('d-none');
        colTingkat.className = 'col-12';
        kategoriInput.required = false;
        kategoriInput.value = 'Universitas';

        wrapJenjang.classList.add('d-none');
        jenjangSelect.disabled = true;
        colNama.className = 'col-12';

        labelNama.innerHTML = 'Nama Universitas / Perguruan Tinggi <span class="text-danger">*</span>';
        namaInput.placeholder = 'Contoh: Universitas Ibnu Sina, Batam';
    } else if (val === 'fakultas') {
        wrapFakultas.classList.add('d-none');
        colTingkat.className = 'col-12';
        kategoriInput.required = false;
        if (kategoriInput.value === 'Universitas') kategoriInput.value = '';

        wrapJenjang.classList.add('d-none');
        jenjangSelect.disabled = true;
        colNama.className = 'col-12';

        labelNama.innerHTML = 'Nama Fakultas <span class="text-danger">*</span>';
        namaInput.placeholder = 'Contoh: Fakultas Sains dan Teknologi';
    } else {
        wrapFakultas.classList.remove('d-none');
        colTingkat.className = 'col-md-6';
        kategoriInput.required = true;
        if (kategoriInput.value === 'Universitas') kategoriInput.value = '';

        wrapJenjang.classList.remove('d-none');
        jenjangSelect.disabled = false;
        colNama.className = 'col-md-8';

        labelNama.innerHTML = 'Nama Program Studi <span class="text-danger">*</span>';
        namaInput.placeholder = 'Contoh: Teknik Informatika';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tingkatEl = document.getElementById('tingkat');
    if (tingkatEl) syncAkreditasiFormFields(tingkatEl.value);
});
</script>
@endsection
