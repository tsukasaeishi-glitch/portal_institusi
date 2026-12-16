# Deploy ke Vercel

Aplikasi ini dideploy sebagai satu Vercel Function (`api/index.php`) dengan runtime
`vercel-php@0.8.0` (PHP 8.4). PHP 8.4 dipilih karena lock proyek
(`symfony/http-foundation` v8.2) mensyaratkan PHP >= 8.4.1.

## Berkas konfigurasi

- `vercel.json`
  - `framework: null` (preset "Other").
  - `installCommand: npm ci` dan `buildCommand: npm run build` untuk membangun aset
    Vite ke `public/build` sebelum output statis dikumpulkan.
  - `outputDirectory: public` agar `public/build`, `public/images`, favicon, dan
    aset publik lain dilayani langsung oleh CDN Vercel.
  - `functions["api/index.php"].runtime: vercel-php@0.8.0`.
  - `rewrites` mengarahkan semua request non-berkas ke `/api/index.php`. Rewrite
    Vercel memeriksa filesystem lebih dulu, sehingga aset statis tidak masuk ke PHP.
- `api/index.php`
  - Meneruskan request ke `public/index.php`.
  - Mengisi default aman untuk filesystem read-only Vercel bila environment
    variable belum diset di dashboard: `VIEW_COMPILED_PATH=/tmp/views`, cache
    config/route/event/package/service di `/tmp`, `SESSION_DRIVER=cookie`,
    `CACHE_STORE=database`, `LOG_CHANNEL=stderr`, `QUEUE_CONNECTION=sync`,
    `SESSION_SECURE_COOKIE=true`, `FILESYSTEM_DISK=s3`, `APP_ENV=production`,
    `APP_DEBUG=false`.
  - Nilai yang diset di Project Settings Vercel tetap menang atas default tersebut.
- `composer.json` script `vercel: "npm ci && npm run build"` dijalankan otomatis oleh
  runtime `vercel-php` di dalam bundel function, sehingga
  `public/build/manifest.json` tersedia saat Laravel merender `@vite` di serverless
  function (aset statisnya sendiri tetap dilayani dari `outputDirectory: public`).
- `bootstrap/app.php` memanggil `$middleware->trustProxies(at: '*')` agar header
  `X-Forwarded-Proto`/`X-Forwarded-Host` dari proxy Vercel dipercaya; URL HTTPS,
  cookie `Secure`, dan redirect login menjadi benar.
- `.vercelignore` mencegah `.env`, `vendor`, `node_modules`, dan cache lokal ikut
  terunggah. `/public/build` tidak di-ignore karena dibangun saat build Vercel.
- `package.json` mengunci Node `22.x` sesuai dukungan `vercel-php@0.8.0`.

## Root Directory

Jika repo Git mencakup seluruh workspace dan folder aplikasi berada di `portal/`,
set **Root Directory** proyek Vercel ke `portal`. Jika yang dihubungkan adalah repo
`portal/` itu sendiri, biarkan Root Directory `.`.

## Environment Variables (Project Settings Vercel)

Jangan menaruh rahasia di `vercel.json`. Tambahkan variabel berikut untuk
Production (dan Preview bila perlu):

| Variabel | Nilai |
| --- | --- |
| `APP_KEY` | hasil `php artisan key:generate --show` (base64:...) |
| `APP_URL` | `https://<domain-vercel-anda>` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `DB_CONNECTION` | `pgsql` (atau `mysql`) |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | kredensial database Supabase/host lain |
| `DB_SSLMODE` | `require` untuk Supabase |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | kredensial admin untuk seeder |
| `FILESYSTEM_DISK` | `s3` |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | kredensial Supabase Storage (S3) |
| `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL` | konfigurasi bucket Supabase Storage |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` untuk Supabase |

`SESSION_DRIVER`, `CACHE_STORE`, `LOG_CHANNEL`, `VIEW_COMPILED_PATH`, dan path cache
`/tmp` sudah diberi default di `api/index.php`; tidak wajib diisi di dashboard.

## Migrasi database & deploy

Jalankan migrasi dari mesin lokal/CI yang diarahkan ke database produksi
(env Vercel tidak dapat menjalankan `artisan migrate` saat request):

```bash
php artisan migrate --force
# opsional bila database masih kosong:
php artisan db:seed --force
```

Lalu deploy:

```bash
vercel --prod
```

atau hubungkan repo Git ke proyek Vercel. Vercel akan menjalankan `npm ci`,
`npm run build`, lalu builder `vercel-php` (composer install + script `vercel`).

## Catatan operasional

- Database eksternal (Supabase/MySQL) wajib karena filesystem Vercel tidak persisten.
- Upload gambar harus memakai disk `s3` (bukan `public`/`local`), karena hanya `/tmp`
  yang dapat ditulis dan isinya tidak bertahan antar-instance.
- Cache memakai tabel `cache` (migrasi Laravel standar) dan session memakai cookie
  terenkripsi, sehingga tidak ada penulisan ke `storage/` proyek.
