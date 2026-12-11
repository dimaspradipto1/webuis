<?php

use App\Models\Feature;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('features')) {
            return;
        }

        $kerjasama = DB::table('features')
            ->whereRaw('LOWER(TRIM(judul)) = ?', ['kerjasama'])
            ->first();

        $hasKampusBerdampak = DB::table('features')
            ->whereRaw('LOWER(judul) LIKE ?', ['%kampus berdampak%'])
            ->exists();

        if ($kerjasama && ! $hasKampusBerdampak) {
            DB::table('features')
                ->where('id', $kerjasama->id)
                ->update([
                    'judul' => 'Kampus Berdampak',
                    'deskripsi' => 'Mendorong inovasi dan kontribusi nyata bagi masyarakat',
                    'icon' => Feature::packIconAndBadge('bi-house-door', 'AKTIF 2024'),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Tidak perlu revert otomatis agar data yang sudah disesuaikan di admin tidak tertimpa.
    }
};
