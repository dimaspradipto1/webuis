<?php

use App\Models\Akademik;
use App\Services\KalenderParserService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('akademiks')) {
            return;
        }

        $parser = app(KalenderParserService::class);
        $officialEvents = $parser->getDefaultAcademicEvents();

        $kalender = Akademik::firstOrCreate(['tipe' => 'kalender'], [
            'judul' => 'Kalender Akademik Tahun Akademik 2026/2027',
            'subjudul' => 'Keputusan Rektor UIS Nomor: 481/UIS.R/SK/VII/2026 tentang Penetapan Kalender Akademik TA 2026/2027.',
            'deskripsi' => '<p>Kalender Akademik Universitas Ibnu Sina Tahun Akademik 2026/2027 berdasarkan Keputusan Rektor Nomor 481/UIS.R/SK/VII/2026.</p>',
            'file_nama' => 'SK Rektor No. 481/UIS.R/SK/VII/2026 — Kalender Akademik UIS TA 2026/2027',
            'link_url' => '',
            'is_active' => true,
        ]);

        $kalender->agenda_items = $officialEvents;
        if (empty($kalender->file_nama) || str_contains(strtolower($kalender->file_nama), 'sk penetapan kalender akademik uis ta 2026')) {
            $kalender->file_nama = 'SK Rektor No. 481/UIS.R/SK/VII/2026 — Kalender Akademik UIS TA 2026/2027';
        }
        $kalender->is_active = true;
        $kalender->save();
    }

    public function down(): void
    {
        // Data sync migration — no destructive rollback
    }
};
