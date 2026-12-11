<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news')) {
            return;
        }

        Schema::table('news', function (Blueprint $table) {
            if (! Schema::hasColumn('news', 'show_in_gallery')) {
                $table->boolean('show_in_gallery')->default(false)->after('is_featured');
            }
            if (! Schema::hasColumn('news', 'gallery_category')) {
                $table->string('gallery_category', 30)->nullable()->after('show_in_gallery');
            }
        });

        // Pertahankan berita lama yang sudah memiliki record di tabel galleries agar tidak hilang mendadak
        if (Schema::hasTable('galleries') && Schema::hasColumn('galleries', 'news_id')) {
            $syncedNewsIds = DB::table('galleries')
                ->whereNotNull('news_id')
                ->pluck('news_id')
                ->unique()
                ->filter()
                ->all();

            if (! empty($syncedNewsIds)) {
                DB::table('news')
                    ->whereIn('id', $syncedNewsIds)
                    ->update(['show_in_gallery' => true]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('news')) {
            return;
        }

        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'gallery_category')) {
                $table->dropColumn('gallery_category');
            }
            if (Schema::hasColumn('news', 'show_in_gallery')) {
                $table->dropColumn('show_in_gallery');
            }
        });
    }
};
