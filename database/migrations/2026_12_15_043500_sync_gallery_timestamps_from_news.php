<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('galleries') || ! Schema::hasTable('news') || ! Schema::hasColumn('galleries', 'news_id')) {
            return;
        }

        $linkedGalleries = DB::table('galleries')
            ->join('news', 'galleries.news_id', '=', 'news.id')
            ->select('galleries.id as gallery_id', 'news.published_at', 'news.created_at as news_created_at')
            ->get();

        foreach ($linkedGalleries as $row) {
            $publishTime = $row->published_at ?? $row->news_created_at;
            if ($publishTime) {
                DB::table('galleries')
                    ->where('id', $row->gallery_id)
                    ->update(['created_at' => $publishTime]);
            }
        }
    }

    public function down(): void
    {
        // Tidak perlu revert timestamp yang sudah diselaraskan dengan tanggal berita.
    }
};
