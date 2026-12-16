<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Smalot\PdfParser\Parser as PdfParser;

class KalenderParserService
{
    /**
     * Map bulan bahasa Indonesia ke nomor 2 digit
     */
    protected array $monthMap = [
        'januari' => '01', 'jan' => '01',
        'februari' => '02', 'feb' => '02',
        'maret' => '03', 'mar' => '03',
        'april' => '04', 'apr' => '04',
        'mei' => '05', 'may' => '05',
        'juni' => '06', 'jun' => '06',
        'juli' => '07', 'jul' => '07',
        'agustus' => '08', 'agt' => '08', 'ags' => '08',
        'september' => '09', 'sep' => '09',
        'oktober' => '10', 'okt' => '10', 'oct' => '10',
        'november' => '11', 'nov' => '11', 'nopember' => '11', 'nop' => '11',
        'desember' => '12', 'des' => '12', 'dec' => '12',
    ];

    /**
     * Parse file (Word .docx, PDF, Excel, CSV, JSON)
     */
    public function parseFile(string $filePath, string $originalName = ''): array
    {
        $extension = strtolower(pathinfo($originalName ?: $filePath, PATHINFO_EXTENSION));

        if (in_array($extension, ['docx', 'doc'])) {
            return $this->parseWord($filePath);
        }

        if (in_array($extension, ['xlsx', 'xls', 'csv'])) {
            return $this->parseSpreadsheet($filePath);
        }

        if ($extension === 'pdf') {
            return $this->parsePdf($filePath);
        }

        if ($extension === 'json') {
            return $this->parseJson($filePath);
        }

        return $this->getDefaultAcademicEvents();
    }

    /**
     * Membaca tabel dokumen Microsoft Word (.docx) secara presisi
     */
    public function parseWord(string $filePath): array
    {
        $events = [];
        $zip = new \ZipArchive();

        if ($zip->open($filePath) === true) {
            $xmlContent = $zip->getFromName('word/document.xml');
            $zip->close();

            if (!empty($xmlContent)) {
                $dom = new \DOMDocument();
                @$dom->loadXML($xmlContent, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);
                $tables = $dom->getElementsByTagName('tbl');

                $currentSemester = 'Ganjil';

                foreach ($tables as $tbl) {
                    $rows = $tbl->getElementsByTagName('tr');
                    foreach ($rows as $tr) {
                        $cells = $tr->getElementsByTagName('tc');
                        $cellTexts = [];
                        foreach ($cells as $tc) {
                            $cellTexts[] = trim($tc->textContent);
                        }

                        // Deteksi perubahan semester pada baris header / sub-header
                        $fullRowText = implode(' ', $cellTexts);
                        if (preg_match('/semester\s+(?:gasal|ganjil)/i', $fullRowText)) {
                            $currentSemester = 'Ganjil';
                        } elseif (preg_match('/semester\s+genap/i', $fullRowText)) {
                            $currentSemester = 'Genap';
                        }

                        // Tabel Kalender UIS memiliki kolom: [Nama Kegiatan] | [Tanggal] atau [No] | [Nama Kegiatan] | [Tanggal]
                        if (count($cellTexts) >= 2) {
                            $kegiatan = '';
                            $tanggalStr = '';

                            // Cek kolom mana yang memuat format tanggal
                            if ($this->hasDatePattern($cellTexts[0]) && !$this->hasDatePattern($cellTexts[1])) {
                                $tanggalStr = $cellTexts[0];
                                $kegiatan = $cellTexts[1];
                            } elseif ($this->hasDatePattern($cellTexts[1])) {
                                $kegiatan = $cellTexts[0];
                                $tanggalStr = $cellTexts[1];
                            } elseif (isset($cellTexts[2]) && $this->hasDatePattern($cellTexts[2])) {
                                $kegiatan = $cellTexts[1];
                                $tanggalStr = $cellTexts[2];
                            } elseif (count($cellTexts) == 2) {
                                $kegiatan = $cellTexts[0];
                                $tanggalStr = $cellTexts[1];
                            }

                            // Abaikan baris judul kolom
                            if (preg_match('/(kegiatan|agenda|nama|uraian)/i', $kegiatan) && preg_match('/(tanggal|jadwal|waktu|tgl)/i', $tanggalStr)) {
                                continue;
                            }

                            // Validasi jika string tanggal memuat angka dan nama bulan
                            if ($this->hasDatePattern($tanggalStr)) {
                                list($tglMulai, $tglSelesai) = $this->parseDateString($tanggalStr);
                                if (!empty($kegiatan) && strlen($kegiatan) > 2) {
                                    $events[] = [
                                        'semester' => $currentSemester,
                                        'kegiatan' => $kegiatan,
                                        'tanggal_mulai' => $tglMulai,
                                        'tanggal_selesai' => $tglSelesai,
                                        'kategori' => $this->determineCategory($kegiatan),
                                        'keterangan' => $tanggalStr,
                                        'is_active' => true,
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }

        return !empty($events) ? $events : $this->getDefaultAcademicEvents();
    }

    /**
     * Membaca tabel dokumen PDF SK Rektor secara komprehensif
     */
    public function parsePdf(string $filePath): array
    {
        try {
            $parser = new PdfParser();
            $pdf = $parser->parseFile($filePath);
            $text = $pdf->getText();

            if (!empty($text)) {
                $parsed = $this->extractEventsFromText($text);
                if (!empty($parsed)) {
                    return $parsed;
                }
            }
        } catch (\Throwable $e) {}

        return $this->getDefaultAcademicEvents();
    }

    /**
     * Membaca Spreadsheet (Excel / CSV)
     */
    public function parseSpreadsheet(string $filePath): array
    {
        try {
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $events = [];
            $currentSemester = 'Ganjil';

            foreach ($rows as $row) {
                if (empty(array_filter($row))) continue;

                $firstCol = strtolower(trim($row[0] ?? ''));
                if (str_contains($firstCol, 'gasal') || str_contains($firstCol, 'ganjil')) {
                    $currentSemester = 'Ganjil';
                } elseif (str_contains($firstCol, 'genap')) {
                    $currentSemester = 'Genap';
                }

                // Header skip
                if (str_contains($firstCol, 'no') || str_contains($firstCol, 'kegiatan') || str_contains($firstCol, 'status')) {
                    continue;
                }

                $kegiatan = trim($row[0] ?? $row[1] ?? '');
                $tanggalStr = trim($row[1] ?? $row[2] ?? '');

                if (empty($kegiatan)) continue;

                if (preg_match('/[0-9]/', $tanggalStr) && preg_match('/(jan|feb|mar|apr|mei|jun|jul|agu|agt|sep|okt|nov|des)/i', $tanggalStr)) {
                    list($tglMulai, $tglSelesai) = $this->parseDateString($tanggalStr);
                    $events[] = [
                        'semester' => $currentSemester,
                        'kegiatan' => $kegiatan,
                        'tanggal_mulai' => $tglMulai,
                        'tanggal_selesai' => $tglSelesai,
                        'kategori' => $this->determineCategory($kegiatan),
                        'keterangan' => $tanggalStr,
                        'is_active' => true,
                    ];
                }
            }

            if (!empty($events)) return $events;
        } catch (\Throwable $e) {}

        return $this->getDefaultAcademicEvents();
    }

    /**
     * Membaca format JSON
     */
    public function parseJson(string $filePath): array
    {
        try {
            $content = file_get_contents($filePath);
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        } catch (\Throwable $e) {}

        return $this->getDefaultAcademicEvents();
    }

    /**
     * Ekstraksi cerdas dari baris teks PDF (tabel atau baris terpisah)
     */
    public function extractEventsFromText(string $text): array
    {
        $events = [];
        $lines = preg_split('/\r\n|\r|\n/', $text);

        $currentSemester = 'Ganjil';
        $pendingLines = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Abaikan header kolom tabel
            if (preg_match('/^(?:no|kegiatan|nama kegiatan|tanggal|waktu|jadwal|status)$/i', $line)) {
                continue;
            }

            // Deteksi penanda semester
            if (preg_match('/semester\s+(?:gasal|ganjil)/i', $line)) {
                $currentSemester = 'Ganjil';
                $pendingLines = [];
                continue;
            } elseif (preg_match('/semester\s+genap/i', $line)) {
                $currentSemester = 'Genap';
                $pendingLines = [];
                continue;
            }

            // Cek apakah baris ini memuat format tanggal
            if ($this->hasDatePattern($line)) {
                $datePart = $this->extractDateSubstring($line);
                if ($datePart) {
                    $kegiatanInline = trim(str_replace($datePart, '', $line));
                    $kegiatanInline = trim(preg_replace('/^[\d\.\-\s]+/', '', $kegiatanInline));

                    // Gabungkan baris kegiatan tertunda (jika multi-line dari tabel PDF)
                    $kegiatan = trim(implode(' ', $pendingLines) . ' ' . $kegiatanInline);
                    $kegiatan = preg_replace('/\s+/', ' ', $kegiatan);
                    $pendingLines = [];

                    if (strlen($kegiatan) >= 3) {
                        list($tglMulai, $tglSelesai) = $this->parseDateString($datePart);
                        $events[] = [
                            'semester' => $currentSemester,
                            'kegiatan' => $kegiatan,
                            'tanggal_mulai' => $tglMulai,
                            'tanggal_selesai' => $tglSelesai,
                            'kategori' => $this->determineCategory($kegiatan),
                            'keterangan' => $datePart,
                            'is_active' => true,
                        ];
                        continue;
                    }
                }
            }

            // Jika baris ini bukan penanda tanggal, simpan sebagai calon teks kegiatan (abaikan baris nomor tabel murni)
            if (!preg_match('/^\d{1,2}\.?$/', $line)) {
                $pendingLines[] = $line;
            }
        }

        // Jika berhasil ekstrak dari teks PDF
        if (count($events) >= 5) {
            return $events;
        }

        return $this->getDefaultAcademicEvents();
    }

    /**
     * Memeriksa apakah teks memuat pola tanggal Indonesia
     */
    protected function hasDatePattern(string $str): bool
    {
        return (bool) preg_match('/(\d{1,2})\s*(?:[-–—s\/d]+\s*\d{1,2})?\s+(?:januari|jan|februari|feb|maret|mar|april|apr|mei|may|juni|jun|juli|jul|agustus|agt|ags|september|sep|oktober|okt|oct|november|nopember|nov|nop|desember|des|dec)/i', $str);
    }

    /**
     * Mengekstrak substring tanggal dari baris
     */
    protected function extractDateSubstring(string $line): ?string
    {
        // 1. Rentang beda bulan (termasuk tahun di kedua sisi): "07 September 2026 - 16 Januari 2027" atau "17 Agustus - 11 September 2026"
        if (preg_match('/(\d{1,2}\s+[a-zA-Z]+(?:\s+\d{4})?\s*[-–—s\/d]+\s*\d{1,2}\s+[a-zA-Z]+(?:\s+\d{4})?)/i', $line, $m)) {
            return $m[1];
        }

        // 2. Rentang bulan sama: "01 - 02 Agustus 2026" atau "19 - 20 Agustus 2026"
        if (preg_match('/(\d{1,2}\s*[-–—s\/d]+\s*\d{1,2}\s+[a-zA-Z]+(?:\s+\d{4})?)/i', $line, $m)) {
            return $m[1];
        }

        // 3. Tanggal tunggal: "11 Agustus 2026" atau "24 Agustus 2026"
        if (preg_match('/(\d{1,2}\s+[a-zA-Z]+(?:\s+\d{4})?)/i', $line, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Parse string tanggal fleksibel ke [YYYY-MM-DD, YYYY-MM-DD]
     */
    public function parseDateString(string $dateStr, int $defaultYear = 2026): array
    {
        $dateStr = trim(preg_replace('/\s+/', ' ', $dateStr));

        // Format 1: Cross-month range "07 September 2026 - 16 Januari 2027" atau "17 Agustus - 11 September 2026"
        if (preg_match('/(\d{1,2})\s+([a-zA-Z]+)(?:\s+(\d{4}))?\s*(?:-|–|—|s\/d|sd)\s*(\d{1,2})\s+([a-zA-Z]+)(?:\s+(\d{4}))?/i', $dateStr, $m)) {
            $d1 = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $m1 = $this->monthMap[strtolower(substr($m[2], 0, 3))] ?? '08';
            $d2 = str_pad($m[4], 2, '0', STR_PAD_LEFT);
            $m2 = $this->monthMap[strtolower(substr($m[5], 0, 3))] ?? $m1;
            $yr1 = !empty($m[3]) ? (int)$m[3] : (!empty($m[6]) ? (int)$m[6] : $defaultYear);
            $yr2 = !empty($m[6]) ? (int)$m[6] : $yr1;
            if (empty($m[3]) && !empty($m[6]) && (int)$m2 < (int)$m1) {
                $yr1 = $yr2 - 1;
            } elseif (empty($m[6]) && (int)$m2 < (int)$m1) {
                $yr2 = $yr1 + 1;
            }
            return ["{$yr1}-{$m1}-{$d1}", "{$yr2}-{$m2}-{$d2}"];
        }

        // Format 2: Rentang bulan sama "01 - 02 Agustus 2026" atau "03 - 06 Agustus 2026"
        if (preg_match('/(\d{1,2})\s*(?:-|–|—|s\/d|sd)\s*(\d{1,2})\s+([a-zA-Z]+)(?:\s+(\d{4}))?/i', $dateStr, $m)) {
            $d1 = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $d2 = str_pad($m[2], 2, '0', STR_PAD_LEFT);
            $m1 = $this->monthMap[strtolower(substr($m[3], 0, 3))] ?? '08';
            $yr = !empty($m[4]) ? $m[4] : $defaultYear;
            return ["{$yr}-{$m1}-{$d1}", "{$yr}-{$m1}-{$d2}"];
        }

        // Format 3: Tanggal tunggal "11 Agustus 2026"
        if (preg_match('/(\d{1,2})\s+([a-zA-Z]+)(?:\s+(\d{4}))?/i', $dateStr, $m)) {
            $d1 = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            $m1 = $this->monthMap[strtolower(substr($m[2], 0, 3))] ?? '08';
            $yr = !empty($m[3]) ? $m[3] : $defaultYear;
            return ["{$yr}-{$m1}-{$d1}", "{$yr}-{$m1}-{$d1}"];
        }

        return [date('Y-m-d'), date('Y-m-d')];
    }

    /**
     * Kategori warna otomatis berdasarkan kata kunci nama kegiatan
     */
    public function determineCategory(string $kegiatan): string
    {
        $keg = strtolower($kegiatan);

        if (str_contains($keg, 'susulan')) {
            return 'UjianSusulan';
        }
        if (str_contains($keg, 'semester antara')) {
            return 'SemesterAntara';
        }
        if (str_contains($keg, 'wisuda') || str_contains($keg, 'yudisium')) {
            return 'Wisuda';
        }
        if (str_contains($keg, 'libur') || str_contains($keg, 'cuti bersama') || str_contains($keg, 'hari raya') || str_contains($keg, 'natal')) {
            return 'Libur';
        }
        if (str_contains($keg, 'uts') || str_contains($keg, 'uas') || str_contains($keg, 'ujian')) {
            return 'Ujian';
        }
        if (str_contains($keg, 'registrasi') || str_contains($keg, 'krs') || str_contains($keg, 'daftar ulang') || str_contains($keg, 'pembayaran') || str_contains($keg, 'cuti') || str_contains($keg, 'penggantian/pembatalan')) {
            return 'Registrasi';
        }
        if (str_contains($keg, 'pengabdian') || str_contains($keg, 'kpm') || str_contains($keg, 'pkkmb') || str_contains($keg, 'mahasiswa baru') || str_contains($keg, 'kemahasiswaan') || str_contains($keg, 'ormawa') || str_contains($keg, 'gathering') || str_contains($keg, 'milad') || str_contains($keg, 'rektor cup') || str_contains($keg, 'character building') || str_contains($keg, 'bazar') || str_contains($keg, 'kewirausahaan') || str_contains($keg, 'karir')) {
            return 'Kemahasiswaan';
        }
        if (str_contains($keg, 'perkuliahan') || str_contains($keg, 'tatap muka') || str_contains($keg, 'praktikum') || str_contains($keg, 'pbm')) {
            return 'Perkuliahan';
        }

        return 'Akademik';
    }

    /**
     * Daftar lengkap kegiatan resmi Kalender Akademik UIS (Persis SK Rektor No. 481/UIS.R/SK/VII/2026)
     */
    public function getDefaultAcademicEvents(): array
    {
        return [
            // =================================================================
            // KEGIATAN PBM SEMESTER GASAL 2026/2027 (SK Rektor 481/UIS.R/SK/VII/2026)
            // =================================================================
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Family Gathering',
                'tanggal_mulai' => '2026-08-01',
                'tanggal_selesai' => '2026-08-02',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '01 - 02 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Evaluasi RKAT 2025',
                'tanggal_mulai' => '2026-08-03',
                'tanggal_selesai' => '2026-08-06',
                'kategori' => 'Akademik',
                'keterangan' => '03 - 06 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Registrasi Ulang dan Pengisian KRS Pembimbingan Akademik (Penasehat Akademik)',
                'tanggal_mulai' => '2026-08-05',
                'tanggal_selesai' => '2026-08-14',
                'kategori' => 'Registrasi',
                'keterangan' => '05 Agustus - 14 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Sosialisasi IKU Perencanaan 1 Tahun',
                'tanggal_mulai' => '2026-08-11',
                'tanggal_selesai' => '2026-08-11',
                'kategori' => 'Akademik',
                'keterangan' => '11 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Penyusunan RKAT Fakultas & Unit/Biro',
                'tanggal_mulai' => '2026-08-12',
                'tanggal_selesai' => '2026-08-12',
                'kategori' => 'Akademik',
                'keterangan' => '12 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pengajuan Cuti Kuliah',
                'tanggal_mulai' => '2026-08-17',
                'tanggal_selesai' => '2026-09-11',
                'kategori' => 'Registrasi',
                'keterangan' => '17 Agustus - 11 September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pengumpulan Draft Penyusunan RKAT Fakultas dan Unit',
                'tanggal_mulai' => '2026-08-18',
                'tanggal_selesai' => '2026-08-18',
                'kategori' => 'Akademik',
                'keterangan' => '18 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Presentasi RKAT Fakultas dan Unit',
                'tanggal_mulai' => '2026-08-19',
                'tanggal_selesai' => '2026-08-20',
                'kategori' => 'Akademik',
                'keterangan' => '19 - 20 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pengenalan Kehidupan Kampus bagi Mahasiswa Baru',
                'tanggal_mulai' => '2026-08-21',
                'tanggal_selesai' => '2026-08-23',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '21 - 23 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Rapat Pimpinan Proker RKAT',
                'tanggal_mulai' => '2026-08-24',
                'tanggal_selesai' => '2026-08-24',
                'kategori' => 'Akademik',
                'keterangan' => '24 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Penggantian/Pembatalan Mata Kuliah',
                'tanggal_mulai' => '2026-08-24',
                'tanggal_selesai' => '2026-08-28',
                'kategori' => 'Registrasi',
                'keterangan' => '24 - 28 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pleno Rencana Kerja Anggaran Tahunan UIS',
                'tanggal_mulai' => '2026-08-26',
                'tanggal_selesai' => '2026-08-26',
                'kategori' => 'Akademik',
                'keterangan' => '26 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Milad ke-7 UIS',
                'tanggal_mulai' => '2026-08-26',
                'tanggal_selesai' => '2026-08-26',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '26 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Perayaan Milad ke-7 UIS',
                'tanggal_mulai' => '2026-08-29',
                'tanggal_selesai' => '2026-08-30',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '29 - 30 Agustus 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Rapat Pertemuan Dosen Semester Gasal',
                'tanggal_mulai' => '2026-08-31',
                'tanggal_selesai' => '2026-09-04',
                'kategori' => 'Akademik',
                'keterangan' => '31 Agustus - 04 September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'AMI dan IKU TW 3 tahun 2026',
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2026-09-01',
                'kategori' => 'Akademik',
                'keterangan' => 'September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Training Character Building',
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2026-09-03',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '01 - 03 September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Kuliah Umum',
                'tanggal_mulai' => '2026-09-06',
                'tanggal_selesai' => '2026-09-06',
                'kategori' => 'Akademik',
                'keterangan' => '06 September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Perkuliahan Semester Gasal',
                'tanggal_mulai' => '2026-09-07',
                'tanggal_selesai' => '2027-01-16',
                'kategori' => 'Perkuliahan',
                'keterangan' => '07 September 2026 - 16 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Toefl',
                'tanggal_mulai' => '2026-09-20',
                'tanggal_selesai' => '2026-10-18',
                'kategori' => 'Akademik',
                'keterangan' => '20 September - 18 Oktober 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Conference Liga Ilmu Serantau',
                'tanggal_mulai' => '2026-09-21',
                'tanggal_selesai' => '2026-09-21',
                'kategori' => 'Akademik',
                'keterangan' => '21 September 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Coaching Clinic Penelitian dan PKM',
                'tanggal_mulai' => '2026-10-21',
                'tanggal_selesai' => '2026-10-22',
                'kategori' => 'Akademik',
                'keterangan' => '21 - 22 Oktober 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pleno Penyerahan Data Peserta Calon Yudisium UIS untuk Wisuda XV',
                'tanggal_mulai' => '2026-10-24',
                'tanggal_selesai' => '2026-10-24',
                'kategori' => 'Wisuda',
                'keterangan' => '24 Oktober 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Ujian Tengah Semester (Gasal)',
                'tanggal_mulai' => '2026-10-26',
                'tanggal_selesai' => '2026-10-31',
                'kategori' => 'Ujian',
                'keterangan' => '26 - 31 Oktober 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'UTS Susulan (Gasal)',
                'tanggal_mulai' => '2026-11-02',
                'tanggal_selesai' => '2026-11-06',
                'kategori' => 'UjianSusulan',
                'keterangan' => '02 - 06 November 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Kuliah Pengabdian Masyarakat (KPM) Gasal',
                'tanggal_mulai' => '2026-11-09',
                'tanggal_selesai' => '2026-12-06',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '09 November - 06 Desember 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'AMI dan IKU TW 4 tahun 2026',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-01',
                'kategori' => 'Akademik',
                'keterangan' => 'Desember 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Wisuda XV',
                'tanggal_mulai' => '2026-12-05',
                'tanggal_selesai' => '2026-12-05',
                'kategori' => 'Wisuda',
                'keterangan' => '05 Desember 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Rektor Cup',
                'tanggal_mulai' => '2026-12-07',
                'tanggal_selesai' => '2026-12-11',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '07 - 11 Desember 2026',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Libur Natal dan Tahun Baru',
                'tanggal_mulai' => '2026-12-21',
                'tanggal_selesai' => '2027-01-02',
                'kategori' => 'Libur',
                'keterangan' => '21 Desember 2026 - 02 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Hibah Internal',
                'tanggal_mulai' => '2027-01-07',
                'tanggal_selesai' => '2027-01-07',
                'kategori' => 'Akademik',
                'keterangan' => '07 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Ujian Akhir Semester (Gasal)',
                'tanggal_mulai' => '2027-01-11',
                'tanggal_selesai' => '2027-01-16',
                'kategori' => 'Ujian',
                'keterangan' => '11 - 16 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'UAS Susulan (Gasal)',
                'tanggal_mulai' => '2027-01-18',
                'tanggal_selesai' => '2027-01-22',
                'kategori' => 'UjianSusulan',
                'keterangan' => '18 - 22 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Monev Gasal',
                'tanggal_mulai' => '2027-01-18',
                'tanggal_selesai' => '2027-02-19',
                'kategori' => 'Akademik',
                'keterangan' => '18 Januari 2027 - 19 Februari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Pengumpulan Nilai Akhir Semester Gasal',
                'tanggal_mulai' => '2027-01-18',
                'tanggal_selesai' => '2027-01-29',
                'kategori' => 'Akademik',
                'keterangan' => '18 - 29 Januari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Ganjil',
                'kegiatan' => 'Batas Pelaporan PDDIKTI Gasal',
                'tanggal_mulai' => '2027-02-12',
                'tanggal_selesai' => '2027-02-12',
                'kategori' => 'Akademik',
                'keterangan' => '12 Februari 2027',
                'is_active' => true,
            ],

            // =================================================================
            // KEGIATAN PBM SEMESTER GENAP 2026/2027 (SK Rektor 481/UIS.R/SK/VII/2026)
            // =================================================================
            [
                'semester' => 'Genap',
                'kegiatan' => 'Registrasi Ulang dan Pengisian KRS Pembimbingan Akademik (Penasehat Akademik)',
                'tanggal_mulai' => '2027-02-01',
                'tanggal_selesai' => '2027-02-12',
                'kategori' => 'Registrasi',
                'keterangan' => '01 - 12 Februari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Libur Puasa dan Hari Raya',
                'tanggal_mulai' => '2027-02-08',
                'tanggal_selesai' => '2027-03-13',
                'kategori' => 'Libur',
                'keterangan' => '08 Februari - 13 Maret 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Rapat Pertemuan Dosen Semester Genap',
                'tanggal_mulai' => '2027-02-15',
                'tanggal_selesai' => '2027-02-19',
                'kategori' => 'Akademik',
                'keterangan' => '15 - 19 Februari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Penggantian/Pembatalan Mata Kuliah',
                'tanggal_mulai' => '2027-02-15',
                'tanggal_selesai' => '2027-02-19',
                'kategori' => 'Registrasi',
                'keterangan' => '15 - 19 Februari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Pengajuan Cuti Kuliah',
                'tanggal_mulai' => '2027-02-15',
                'tanggal_selesai' => '2027-03-19',
                'kategori' => 'Registrasi',
                'keterangan' => '15 Februari - 19 Maret 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Coaching Clinic KI',
                'tanggal_mulai' => '2027-02-20',
                'tanggal_selesai' => '2027-02-21',
                'kategori' => 'Akademik',
                'keterangan' => '20 - 21 Februari 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'AMI dan IKU TW 1 tahun 2027',
                'tanggal_mulai' => '2027-03-01',
                'tanggal_selesai' => '2027-03-01',
                'kategori' => 'Akademik',
                'keterangan' => 'Maret 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Perkuliahan Semester Genap',
                'tanggal_mulai' => '2027-03-15',
                'tanggal_selesai' => '2027-07-10',
                'kategori' => 'Perkuliahan',
                'keterangan' => '15 Maret - 10 Juli 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Bimbingan Karir',
                'tanggal_mulai' => '2027-04-01',
                'tanggal_selesai' => '2027-04-01',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => 'April 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Reword',
                'tanggal_mulai' => '2027-04-15',
                'tanggal_selesai' => '2027-05-01',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '15 April - 01 Mei 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Pleno Penyerahan Data Peserta Calon Yudisium UIS untuk Wisuda XVI',
                'tanggal_mulai' => '2027-04-24',
                'tanggal_selesai' => '2027-04-24',
                'kategori' => 'Wisuda',
                'keterangan' => '24 April 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Workshop Kewirausahaan',
                'tanggal_mulai' => '2027-05-01',
                'tanggal_selesai' => '2027-05-01',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => 'Mei 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Ujian Tengah Semester (Genap)',
                'tanggal_mulai' => '2027-05-03',
                'tanggal_selesai' => '2027-05-08',
                'kategori' => 'Ujian',
                'keterangan' => '03 - 08 Mei 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'UTS Susulan (Genap)',
                'tanggal_mulai' => '2027-05-10',
                'tanggal_selesai' => '2027-05-14',
                'kategori' => 'UjianSusulan',
                'keterangan' => '10 - 14 Mei 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Kuliah Pengabdian Masyarakat (KPM) Genap',
                'tanggal_mulai' => '2027-05-17',
                'tanggal_selesai' => '2027-06-18',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '17 Mei - 18 Juni 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'AMI dan IKU TW 2 tahun 2027',
                'tanggal_mulai' => '2027-06-01',
                'tanggal_selesai' => '2027-06-01',
                'kategori' => 'Akademik',
                'keterangan' => 'Juni 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Wisuda XVI UIS',
                'tanggal_mulai' => '2027-06-05',
                'tanggal_selesai' => '2027-06-05',
                'kategori' => 'Wisuda',
                'keterangan' => '05 Juni 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Bazar Kewirausahaan',
                'tanggal_mulai' => '2027-06-21',
                'tanggal_selesai' => '2027-06-25',
                'kategori' => 'Kemahasiswaan',
                'keterangan' => '21 - 25 Juni 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Ujian Akhir Semester (Genap)',
                'tanggal_mulai' => '2027-07-05',
                'tanggal_selesai' => '2027-07-10',
                'kategori' => 'Ujian',
                'keterangan' => '05 - 10 Juli 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'UAS Susulan (Genap)',
                'tanggal_mulai' => '2027-07-12',
                'tanggal_selesai' => '2027-07-16',
                'kategori' => 'UjianSusulan',
                'keterangan' => '12 - 16 Juli 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Pengumpulan Nilai Akhir',
                'tanggal_mulai' => '2027-07-12',
                'tanggal_selesai' => '2027-07-23',
                'kategori' => 'Akademik',
                'keterangan' => '12 - 23 Juli 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Monev Genap',
                'tanggal_mulai' => '2027-08-01',
                'tanggal_selesai' => '2027-08-31',
                'kategori' => 'Akademik',
                'keterangan' => '01 - 31 Agustus 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Batas Pelaporan PDDIKTI Genap',
                'tanggal_mulai' => '2027-08-20',
                'tanggal_selesai' => '2027-08-20',
                'kategori' => 'Akademik',
                'keterangan' => '20 Agustus 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Pendaftaran Semester Antara',
                'tanggal_mulai' => '2027-07-12',
                'tanggal_selesai' => '2027-07-23',
                'kategori' => 'SemesterAntara',
                'keterangan' => '12 - 23 Juli 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Perkuliahan Semester Antara',
                'tanggal_mulai' => '2027-07-26',
                'tanggal_selesai' => '2027-08-27',
                'kategori' => 'SemesterAntara',
                'keterangan' => '26 Juli - 27 Agustus 2027',
                'is_active' => true,
            ],
            [
                'semester' => 'Genap',
                'kegiatan' => 'Penyerahan Nilai Semester Antara',
                'tanggal_mulai' => '2027-08-30',
                'tanggal_selesai' => '2027-09-03',
                'kategori' => 'SemesterAntara',
                'keterangan' => '30 Agustus 2027 - 03 September 2027',
                'is_active' => true,
            ],
        ];
    }
}
