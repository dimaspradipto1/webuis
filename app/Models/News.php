<?php

namespace App\Models;

use App\Models\Concerns\HasVirtualSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class News extends Model
{
    use HasVirtualSlug;

    protected $table = 'news';

    protected $fillable = [
        'user_id',
        'thumbnail',
        'thumbnail_caption',
        'gallery',
        'title',
        'description',
        'content',
        'status',
        'category',
        'is_featured',
        'show_in_gallery',
        'gallery_category',
        'published_at',
        'created_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'show_in_gallery' => 'boolean',
        'gallery' => 'array',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::saving(function ($news) {
            // Default tanggal publish ke now() jika tidak diisi
            if (empty($news->published_at)) {
                $news->published_at = now();
            }

            // Selaraskan created_at dengan published_at agar kompatibel dengan seluruh view frontend
            if (! empty($news->published_at)) {
                $news->created_at = $news->published_at;
            }
        });

        static::saved(function ($news) {
            $news->syncToGallery();
        });

        static::deleted(function ($news) {
            Gallery::where('news_id', $news->id)->delete();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function galleryRecord(): HasOne
    {
        return $this->hasOne(Gallery::class, 'news_id');
    }

    /**
     * Resolve URL thumbnail berita secara aman (mendukung path storage, URL eksternal,
     * fallback ke foto pertama galeri, hingga fallback ke gambar pertama di dalam konten).
     */
    public function getResolvedThumbnailUrlAttribute(): ?string
    {
        $candidates = [];

        if (! empty($this->thumbnail)) {
            $candidates[] = trim((string) $this->thumbnail);
        }

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $img) {
                if (! empty($img)) {
                    $candidates[] = trim((string) $img);
                }
            }
        }

        $fallbackLocalUrl = null;

        foreach ($candidates as $rawPath) {
            if (preg_match('/^https?:\/\//i', $rawPath)) {
                return $rawPath;
            }

            $cleanPath = ltrim($rawPath, '/');
            if (str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = substr($cleanPath, strlen('storage/'));
            }

            if (Storage::disk('public')->exists($cleanPath) || file_exists(public_path('storage/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }

            if ($fallbackLocalUrl === null) {
                $fallbackLocalUrl = asset('storage/' . $cleanPath);
            }
        }

        // Fallback: ambil gambar pertama dari konten HTML jika thumbnail & galeri tidak tersedia di disk
        if (! empty($this->content) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $this->content, $match)) {
            $src = trim($match[1]);
            if ($src !== '') {
                return $src;
            }
        }

        return $fallbackLocalUrl;
    }

    /**
     * Sinkronisasi gambar/galeri berita ke tabel Galeri Dokumentasi
     * hanya jika checklist `show_in_gallery` aktif, berita published, dan memiliki minimal 1 foto.
     */
    public function syncToGallery(): void
    {
        $allPhotos = [];
        if (! empty($this->thumbnail)) {
            $allPhotos[] = $this->thumbnail;
        }
        if (is_array($this->gallery)) {
            foreach ($this->gallery as $p) {
                if (! empty($p) && ! in_array($p, $allPhotos, true)) {
                    $allPhotos[] = $p;
                }
            }
        }

        // Sinkronkan hanya jika dicentang tampil di galeri, memiliki foto, dan berstatus published
        if ($this->show_in_gallery && ! empty($allPhotos) && $this->status === 'published') {
            $kategoriGaleri = in_array($this->gallery_category, ['universitas', 'humas'], true)
                ? $this->gallery_category
                : (str_contains(strtolower($this->category ?? ''), 'humas') ? 'humas' : 'universitas');

            $mainUrl = $this->thumbnail ?: ($allPhotos[0] ?? null);

            $publishTime = $this->published_at ?: ($this->created_at ?: now());

            $gallery = Gallery::firstOrNew(['news_id' => $this->id]);
            $gallery->fill([
                'judul' => $this->title,
                'kategori' => $kategoriGaleri,
                'kategori_berita' => $this->category,
                'deskripsi' => $this->description ?: Str::limit(strip_tags($this->content ?? ''), 150),
                'url' => $mainUrl,
                'galeri' => $allPhotos,
            ]);
            $gallery->timestamps = false;
            $gallery->created_at = $publishTime;
            $gallery->updated_at = $this->updated_at ?: $publishTime;
            $gallery->save();
        } else {
            Gallery::where('news_id', $this->id)->delete();
        }
    }
}
