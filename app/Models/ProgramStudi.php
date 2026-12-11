<?php

namespace App\Models;

use App\Models\Concerns\HasVirtualSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProgramStudi extends Model
{
    use HasFactory, HasVirtualSlug;

    protected $table = 'program_studis';

    protected $fillable = [
        'nama',
        'slug',
        'jenjang',
        'fakultas',
        'icon',
        'akreditasi',
        'gelar',
        'deskripsi_singkat',
        'deskripsi',
        'visi',
        'misi',
        'prospek_karir',
        'thumbnail',
        'foto',
        'galeri',
        'link_website',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'galeri' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function (self $prodi) {
            if (empty($prodi->slug) && ! empty($prodi->nama)) {
                $baseSlug = Str::slug($prodi->nama) ?: 'program-studi';
                $slug = $baseSlug;
                $counter = 2;

                while (static::where('slug', $slug)->where('id', '!=', $prodi->id ?? 0)->exists()) {
                    $slug = $baseSlug.'-'.$counter++;
                }

                $prodi->slug = $slug;
            }
        });
    }

    public static function resolvePhotoUrl(?string $path): ?string
    {
        $raw = trim((string) $path);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $raw)) {
            return $raw;
        }

        $clean = ltrim($raw, '/');
        if (str_starts_with($clean, 'assets/')) {
            return asset($clean);
        }
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }

        return asset('storage/'.$clean);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        $thumb = $this->thumbnail ?: $this->foto;

        return self::resolvePhotoUrl($thumb);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->thumbnail_url ?: self::resolvePhotoUrl($this->foto);
    }

    public function getGalleryPhotosAttribute(): array
    {
        $photos = [];
        $thumbPath = trim((string) ($this->thumbnail ?? ''));

        if (! empty($this->foto) && trim((string) $this->foto) !== $thumbPath) {
            $photos[] = trim((string) $this->foto);
        }
        if (is_array($this->galeri)) {
            foreach ($this->galeri as $img) {
                $cleanImg = trim((string) $img);
                if ($cleanImg !== '' && $cleanImg !== $thumbPath && ! in_array($cleanImg, $photos, true)) {
                    $photos[] = $cleanImg;
                }
            }
        }

        return $photos;
    }

    public function getGalleryPhotoUrlsAttribute(): array
    {
        return array_values(array_filter(array_map(
            fn ($path) => self::resolvePhotoUrl($path),
            $this->gallery_photos
        )));
    }

    public function getAllPhotosAttribute(): array
    {
        $photos = [];
        if (! empty($this->thumbnail)) {
            $photos[] = trim((string) $this->thumbnail);
        }
        if (! empty($this->foto) && ! in_array(trim((string) $this->foto), $photos, true)) {
            $photos[] = trim((string) $this->foto);
        }
        if (is_array($this->galeri)) {
            foreach ($this->galeri as $img) {
                $cleanImg = trim((string) $img);
                if ($cleanImg !== '' && ! in_array($cleanImg, $photos, true)) {
                    $photos[] = $cleanImg;
                }
            }
        }

        return $photos;
    }

    public function getAllPhotoUrlsAttribute(): array
    {
        return array_values(array_filter(array_map(
            fn ($path) => self::resolvePhotoUrl($path),
            $this->all_photos
        )));
    }

    public function getMisiListAttribute(): array
    {
        if (empty($this->misi)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->misi))));
    }

    public function getProspekListAttribute(): array
    {
        if (empty($this->prospek_karir)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->prospek_karir))));
    }
}

