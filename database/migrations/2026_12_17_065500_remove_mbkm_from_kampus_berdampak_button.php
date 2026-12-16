<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kampus_berdampaks') && Schema::hasColumn('kampus_berdampaks', 'tombol_teks')) {
            DB::table('kampus_berdampaks')
                ->where('tombol_teks', 'like', '%MBKM%')
                ->update(['tombol_teks' => 'Download Panduan']);
        }
    }

    public function down(): void
    {
        // Non-destructive data cleanup
    }
};
