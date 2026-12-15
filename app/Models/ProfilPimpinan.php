<?php

namespace App\Models;

use App\Models\Concerns\HasVirtualSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfilPimpinan extends Model
{
    use HasFactory, HasVirtualSlug;

    protected $table = 'profil_pimpinans';

    protected $fillable = [
        'nama',
        'slug',
        'jabatan',
        'baris',
        'foto',
        'galeri',
        'biografi',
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

        static::saving(function (self $pimpinan) {
            if (empty($pimpinan->slug) && ! empty($pimpinan->nama)) {
                $baseSlug = Str::slug($pimpinan->nama) ?: 'pimpinan';
                $slug = $baseSlug;
                $counter = 2;

                while (static::where('slug', $slug)->where('id', '!=', $pimpinan->id ?? 0)->exists()) {
                    $slug = $baseSlug.'-'.$counter++;
                }

                $pimpinan->slug = $slug;
            }
        });
    }

    public static function resolvePhotoUrl(?string $path): string
    {
        $raw = trim((string) $path);
        if ($raw === '') {
            return asset('assets/img/logouis.png');
        }
        if (preg_match('/^https?:\/\//i', $raw)) {
            return $raw;
        }

        $clean = ltrim($raw, '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }

        // File hasil upload (termasuk assets/pimpinan/...) berada di disk public (/storage/...)
        if (Storage::disk('public')->exists($clean) || str_starts_with($clean, 'assets/pimpinan/')) {
            return asset('storage/'.$clean);
        }

        // Aset statis bawaan (seperti assets/img/logouis.png)
        if (str_starts_with($clean, 'assets/') && file_exists(public_path($clean))) {
            return asset($clean);
        }

        return asset('storage/'.$clean);
    }

    public function getFotoUrlAttribute(): string
    {
        return self::resolvePhotoUrl($this->foto);
    }

    public function getAllPhotosAttribute(): array
    {
        $photos = [];
        if (! empty($this->foto)) {
            $photos[] = $this->foto;
        }
        if (is_array($this->galeri)) {
            foreach ($this->galeri as $img) {
                if (! empty($img) && ! in_array($img, $photos, true)) {
                    $photos[] = $img;
                }
            }
        }

        return $photos;
    }

    public function getAllPhotoUrlsAttribute(): array
    {
        return array_map(
            fn ($path) => self::resolvePhotoUrl($path),
            $this->all_photos
        );
    }
}

