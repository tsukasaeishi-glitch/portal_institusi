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
        return (string) config('filesystems.default');
    }

    /**
     * Ubah path tersimpan menjadi URL yang bisa dipakai di view.
     *
     * Mendukung disk lokal (`public`), disk privat (`local`), dan disk `s3`
     * (mis. Supabase Storage) berdasarkan konfigurasi `filesystems`.
     */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = trim($path);

        if ($path === '') {
            return null;
        }

        // URL absolut / protocol-relative / data URI sudah siap dipakai.
        if (preg_match('#^(https?:)?//#i', $path) === 1 || str_starts_with($path, 'data:')) {
            return $path;
        }

        $path = ltrim($path, '/');

        // Aset bawaan aplikasi (contoh data seeder) disajikan dari public/.
        if (str_starts_with($path, 'images/') && is_file(public_path($path))) {
            return asset($path);
        }

        $disk = self::disk();

        try {
            $url = Storage::disk($disk)->url($path);

            if (is_string($url) && self::isAbsoluteUrl($url)) {
                return $url;
            }
        } catch (\Throwable) {
            // Lanjut ke fallback berbasis konfigurasi disk di bawah.
        }

        return self::fallbackUrl($disk, $path);
    }

    protected static function isAbsoluteUrl(string $url): bool
    {
        return preg_match('#^(https?:)?//#i', $url) === 1 || str_starts_with($url, 'data:');
    }

    /**
     * Bangun URL cadangan bila adapter disk tidak dapat menghasilkan URL.
     */
    protected static function fallbackUrl(string $disk, string $path): ?string
    {
        $config = (array) config("filesystems.disks.{$disk}", []);
        $baseUrl = $config['url'] ?? null;

        if (is_string($baseUrl) && trim($baseUrl) !== '') {
            return rtrim($baseUrl, '/') . '/' . $path;
        }

        if (($config['driver'] ?? null) === 's3') {
            $bucket = $config['bucket'] ?? null;

            if (! is_string($bucket) || $bucket === '') {
                return null;
            }

            $endpoint = $config['endpoint'] ?? null;

            if (is_string($endpoint) && trim($endpoint) !== '') {
                return rtrim($endpoint, '/') . '/' . $bucket . '/' . $path;
            }

            $region = $config['region'] ?? 'us-east-1';

            return "https://{$bucket}.s3.{$region}.amazonaws.com/{$path}";
        }

        if (in_array($config['driver'] ?? null, ['local', null], true) && ($config['visibility'] ?? null) === 'public') {
            return asset('storage/' . $path);
        }

        return null;
    }
}
