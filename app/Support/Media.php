<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    /**
     * Disk aktif untuk unggahan gambar, diambil dari konfigurasi.
     */
    public static function disk(): string
    {
        return config('filesystems.default');
    }

    /**
     * Ubah path tersimpan menjadi URL yang bisa dipakai di view.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Aset bawaan aplikasi (contoh data seeder) disajikan dari public/.
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        try {
            return Storage::disk(self::disk())->url($path);
        } catch (\Throwable) {
            return asset('storage/' . ltrim($path, '/'));
        }
    }
}
