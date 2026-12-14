<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('why_chooses')) {
            Schema::create('why_chooses', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 150);
                $table->text('deskripsi');
                $table->unsignedInteger('urutan')->default(0)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (DB::table('why_chooses')->count() === 0) {
            $now = now();
            DB::table('why_chooses')->insert([
                [
                    'judul' => 'Kurikulum Berbasis Industri',
                    'deskripsi' => 'Materi kuliah diselaraskan dengan kebutuhan kompetensi industri, Permenaker, dan standar sertifikasi internasional.',
                    'urutan' => 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'judul' => 'Dosen Ahli & Praktisi',
                    'deskripsi' => 'Diajar langsung oleh akademisi bergelar doktor (S3) dan praktisi industri berpengalaman di bidang IT, manufaktur, bisnis, dan K3.',
                    'urutan' => 2,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'judul' => 'Laboratorium Mutakhir',
                    'deskripsi' => 'Peralatan komputasi AI, laboratorium jaringan Cisco, studio teknik industri, perancangan logistik, dan pengujian K3 lingkungan.',
                    'urutan' => 3,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'judul' => '100+ Mitra Industri & Korporasi',
                    'deskripsi' => 'Kerjasama magang dan penempatan kerja luas di kawasan industri Batamindo, Panbil, BUMN, galangan kapal, dan instansi perbankan.',
                    'urutan' => 4,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'judul' => 'Karakter Imtaq & Entrepreneur',
                    'deskripsi' => 'Pembinaan karakter profesional muda yang jujur, amanah, berjiwa wirausaha mandiri, dan berlandaskan keimanan dan ketaqwaan.',
                    'urutan' => 5,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'judul' => 'Sertifikasi Kompetensi SKPI',
                    'deskripsi' => 'Kesempatan memperoleh Surat Keterangan Pendamping Ijazah (SKPI) dan sertifikasi kompetensi keahlian BNSP berstandar internasional.',
                    'urutan' => 6,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('why_chooses');
    }
};
