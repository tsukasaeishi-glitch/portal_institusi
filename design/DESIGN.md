# Design System — Portal Institusi (Institut Negeri Grifin)

- **Proyek Stitch:** `portal -institusi` (`projects/1427779918442972846`)
- **Design System Stitch:** `Institut Negeri Grifin — Academic Portal Design System`
- **Karakter Visual:** Resmi, modern, dan bersih (*Corporate / Modern* dengan sentuhan *Editorial*), menggabungkan warna **Biru Tua Akademis** dan **Kuning Emas** untuk portal publik dan panel administrasi.

---

## 1. Daftar Berkas Ekspor (`design/`)

| Halaman | HTML | Tangkapan Layar | Ukuran Desain |
| :--- | :--- | :--- | :--- |
| Beranda | `design/beranda.html` | `design/beranda.png` | `1280 x 3958` |
| Daftar & Detail Berita | `design/berita.html` | `design/berita.png` | `1280 x 1617` |
| Login Admin | `design/login-admin.html` | `design/login-admin.png` | `1280 x 1024` |
| Dashboard Admin | `design/dashboard-admin.html` | `design/dashboard-admin.png` | `1280 x 1024` |
| Kelola Berita (Tabel & Form) | `design/kelola-berita.html` | `design/kelola-berita.png` | `1280 x 1024` |

Referensi komponen kanonik (sticker sheet) tersedia pada folder `design/components/`:
- `design/components/badge.html`
- `design/components/button.html`
- `design/components/card.html`
- `design/components/input-field.html`
- `design/components/table.html`

---

## 2. Warna (Colors)

Palet utama memakai **Biru Tua Akademis** untuk otoritas institusi dan **Kuning Emas** untuk aksen serta CTA penting di atas permukaan terang yang bersih (`#FAF9FC` dan `#FFFFFF`).

### 2.1 Warna Merek & Status

| Token | Hex | Penggunaan |
| :--- | :--- | :--- |
| `gold-accent` | `#D4A017` | Aksen utama, garis aktif navbar/sidebar, ikon sorotan, tombol CTA aksen |
| `on-gold-accent` | `#1B1B1E` | Teks di atas `gold-accent` |
| `success` | `#166534` | Teks tren positif & status berhasil |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#DCFCE7` | Latar lencana status `Terbit` |
| `on-success-container` | `#14532D` | Teks lencana status `Terbit` |
| `warning` | `#92400E` | Teks peringatan / menunggu tinjauan |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FEF3C7` | Latar lencana status `Draf` |
| `on-warning-container` | `#78350F` | Teks lencana status `Draf` |

### 2.2 Mode Terang (`light-*`) — Default Portal & Admin

| Token | Hex | Penggunaan |
| :--- | :--- | :--- |
| `light-primary` | `#00142F` | Top utility bar, tombol utama, heading primer, footer |
| `light-on-primary` | `#FFFFFF` | Teks di atas `light-primary` |
| `light-primary-container` | `#0F294A` | Hero section, sidebar admin (`260px`), panel merek login, hover tombol primer |
| `light-on-primary-container` | `#D5E3FF` | Teks sekunder di atas latar biru tua |
| `light-secondary` | `#795900` | Teks/tautan aksen hangat pada permukaan terang |
| `light-secondary-container` | `#FFC641` | Hover tombol aksen emas & lencana `Unggulan` |
| `light-on-secondary-container` | `#261A00` | Teks di atas `light-secondary-container` |
| `light-error` | `#BA1A1A` | Status galat / aksi hapus |
| `light-error-container` | `#FFDAD6` | Latar pesan galat |
| `light-on-error-container` | `#93000A` | Teks pesan galat |
| `light-background` / `light-surface` | `#FAF9FC` | Latar belakang utama halaman |
| `light-on-background` / `light-on-surface` | `#1B1B1E` | Teks utama (kontras tinggi) |
| `light-surface-container-lowest` | `#FFFFFF` | Kartu konten, navbar, header admin, tabel, input field |
| `light-surface-container-low` | `#F5F3F6` | Header tabel, latar selang-seling / hover baris tabel |
| `light-surface-container` | `#EFEDF1` | Kontainer netral sekunder |
| `light-surface-container-high` | `#E9E7EB` | Latar tombol nonaktif / kontrol sekunder |
| `light-surface-container-highest` | `#E3E2E5` | Elemen permukaan netral bertingkat |
| `light-surface-variant` | `#E0E2EB` | Latar variasi |
| `light-on-surface-variant` | `#44474E` | Subjudul, metadata, placeholder, teks sekunder |
| `light-outline` | `#74777F` | Garis tepi kontras sedang |
| `light-outline-variant` | `#C4C6CF` | Border kartu, tabel, input, dan pemisah bagian (`1px`) |
| `light-inverse-surface` | `#2F3033` | Permukaan gelap invers |
| `light-inverse-on-surface` | `#F2F0F3` | Teks di atas permukaan invers |
| `light-inverse-primary` | `#B0C8F1` | Aksen primer di atas permukaan gelap |

### 2.3 Mode Gelap (`dark-*`) — Token Cadangan

Tersedia dalam konfigurasi tema untuk kebutuhan mode gelap:
`dark-primary: #B0C8F1`, `dark-on-primary: #183152`, `dark-primary-container: #0F294A`, `dark-on-primary-container: #D5E3FF`, `dark-secondary: #F6BE39`, `dark-on-secondary: #402D00`, `dark-secondary-container: #C59300`, `dark-error: #FFB4AB`, `dark-background / dark-surface: #121316`, `dark-surface-container-lowest: #0D0E11`, `dark-surface-container-low: #1B1B1E`, `dark-surface-container: #1F2022`, `dark-surface-container-high: #292A2D`, `dark-surface-container-highest: #343537`, `dark-on-surface: #E3E2E5`, `dark-on-surface-variant: #C4C6CF`, `dark-outline: #8E9199`, `dark-outline-variant: #44474E`.

---

## 3. Tipografi (Font)

### 3.1 Keluarga Font & Ikon

- **Display & Headline (`font-display`, `font-headline`):** `Crimson Pro` (weights `600`, `700`) — tajuk resmi institusi, hero headline, judul bagian, dan judul halaman admin.
- **Title, Body, & Label (`font-title`, `font-body`, `font-label`):** `Lato` (weights `400`, `700`) — navigasi, isi artikel, label formulir, tombol, dan teks tabel.
- **Monospace (`font-mono`):** `Spline Sans Mono` (weight `500`) — tanggal terbit, waktu baca, versi portal, kode/metadata angka (`tabular-nums`).
- **Ikon:** `Material Symbols Outlined` (`wght 100..700`).

Import Google Fonts:
```html
<link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

### 3.2 Skala Tipografi

| Token | Font Family | Ukuran | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Crimson Pro | `48px` | `700` | `56px` | `-0.5px` |
| `display-lg-mobile` | Crimson Pro | `32px` | `700` | `38px` | `-0.25px` |
| `display-md` | Crimson Pro | `36px` | `700` | `44px` | `-0.25px` |
| `display-md-mobile` | Crimson Pro | `28px` | `700` | `34px` | `0px` |
| `headline-lg` | Crimson Pro | `30px` | `600` | `38px` | `0px` |
| `headline-md` | Crimson Pro | `24px` | `600` | `32px` | `0px` |
| `headline-sm` | Lato | `20px` | `700` | `28px` | `0px` |
| `title-lg` | Lato | `18px` | `700` | `26px` | `0px` |
| `title-md` | Lato | `16px` | `700` | `24px` | `0.1px` |
| `body-lg` | Lato | `17px` | `400` | `28px` | `0px` |
| `body-md` | Lato | `15px` | `400` | `24px` | `0px` |
| `body-sm` | Lato | `13px` | `400` | `20px` | `0.1px` |
| `label-lg` | Lato | `14px` | `700` | `20px` | `0.2px` |
| `label-md` | Lato | `12px` | `700` | `16px` | `0.3px` |
| `label-sm` | Lato | `11px` | `700` | `16px` | `0.4px` |
| `mono-md` | Spline Sans Mono | `13px` | `500` | `18px` | `0px` |

---

## 4. Tata Letak, Jarak, Bentuk, & Gerak

### 4.1 Struktur Grid & Kontainer

- **Portal Publik:** Kontainer terpusat `max-w-7xl` (`1280px`) dengan `px-page-margin` (`32px` di desktop) dan sistem grid 12 kolom (`grid-cols-12`, pembagian utama `8 + 4` kolom untuk konten utama dan panel samping berita/pengumuman).
- **Panel Admin:** Tata letak fleksibel **Sidebar + Workspace**:
  - Sidebar tetap: lebar `260px` (`w-[260px] shrink-0`), latar `bg-light-primary-container`.
  - Area kerja utama: `flex-1 min-w-0`, padding konten `32px` (`p-gutter-xl`), dan pembagian `7 + 5` kolom pada halaman Kelola Berita (tabel + form).
- **Halaman Login Admin:** Kartu terpusat `max-w-4xl` dengan split grid 12 kolom (`col-span-5` panel merek biru tua + `col-span-7` form login putih).

### 4.2 Token Jarak (Spacing — Kelipatan 4px / 8px)

| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak judul kartu dengan subjudul/metadata |
| `gutter-sm` | `8px` | Jarak ikon dengan teks tombol, jarak antar baris ringkas |
| `gutter-md` | `16px` | Padding input, jarak antar field form, padding bagian dalam kartu |
| `gutter-lg` | `24px` | Padding kartu (`p-gutter-lg`), gap grid antar kartu |
| `gutter-xl` | `32px` | Padding workspace admin (`p-gutter-xl`), gap antar blok utama |
| `page-margin` | `32px` | Margin horizontal halaman publik (`px-page-margin`) |
| `section` | `64px` | Jarak vertikal antar section beranda (`py-section`) |

### 4.3 Radius Sudut (`borderRadius`), Elevasi, & Transisi

- **Border Radius:**
  - `rounded-sm`: `4px`
  - `rounded` (`DEFAULT`): `8px` — tombol, input, item menu sidebar aktif
  - `rounded-md`: `12px` — kartu konten, kontainer tabel, panel pengumuman
  - `rounded-lg`: `16px` — kartu login utama (`login-admin.html`)
  - `rounded-xl`: `24px`
  - `rounded-full`: `9999px` — badge status, filter chip, avatar inisial, indikator slide
- **Elevasi & Kedalaman:** Berbasis **Tonal Layers** + border `1px solid` (`border-light-outline-variant` `#C4C6CF`). `shadow-sm` dipakai selektif pada kartu elevated/metrik dan kartu login; tidak memakai efek glassmorphism/blur.
- **Transisi:**
  - `duration-state-change`: `120ms` (`ease-out`) untuk hover/focus tombol dan tautan
  - `duration-surface-enter`: `250ms` (`cubic-bezier(0.2, 0, 0, 1)`) untuk transisi slide/panel
  - `duration-surface-exit`: `150ms` (`cubic-bezier(0.3, 0, 1, 1)`)

---

## 5. Katalog Komponen UI

### 5.1 Komponen Kanonik (`design/components/`)

1. **Badge (`badge.html`):**
   - `badge-status-success`: pill `rounded-full bg-success-container text-on-success-container` (contoh: `Terbit`)
   - `badge-status-warning`: pill `rounded-full bg-warning-container text-on-warning-container` (contoh: `Draf`)
   - `badge-status-gold`: pill `rounded-full bg-light-secondary-container text-light-on-secondary-container` (contoh: `Unggulan`)
   - `badge-numeric`: lingkaran/pill `min-w-[22px] h-[22px] rounded-full bg-gold-accent text-on-gold-accent tabular-nums`
   - `badge-dot`: titik `w-2.5 h-2.5 rounded-full bg-gold-accent`
2. **Button (`button.html`):**
   - `button-primary`: `bg-light-primary text-light-on-primary rounded px-gutter-lg py-3 hover:bg-light-primary-container`
   - `button-secondary`: `border border-light-outline-variant bg-light-surface-container-lowest text-light-primary rounded px-gutter-lg py-3`
   - `button-accent`: `bg-gold-accent text-on-gold-accent rounded px-gutter-lg py-3 hover:bg-light-secondary-container`
   - `button-primary-disabled`: `bg-light-surface-container-high text-light-on-surface-variant opacity-70 cursor-not-allowed`
   - `button-icon`: kotak `w-10 h-10 rounded border border-light-outline-variant`
   - `button-with-icon`: tombol primer dengan ikon `material-symbols-outlined` di kiri teks
3. **Card (`card.html`):**
   - `card-elevated`: kartu putih dengan `border-light-outline-variant rounded-md p-gutter-lg shadow-sm` (dipakai untuk fasilitas dan kartu metrik admin)
   - `card-action`: kartu program studi dengan footer berborder atas (`border-t`) berisi status akreditasi dan tautan `Lihat Kurikulum →`
   - `card-interactive`: kartu berita klik-penuh dengan hover border berubah menjadi `border-light-primary` dan judul berubah ke `text-light-secondary`
4. **Input Field (`input-field.html`):**
   - `input-field-text`: label `label-md` + input `rounded border-light-outline-variant py-2.5 focus:border-light-primary focus:ring-1` + teks petunjuk `body-sm`
   - `input-field-icon`: input dengan ikon `material-symbols-outlined` posisi `left-3` dan `pl-10`
5. **Table (`table.html`):**
   - `table-standard`: kontainer `rounded-md border border-light-outline-variant overflow-hidden`, header `bg-light-surface-container-low`, baris `divide-y divide-light-outline-variant`
   - `table-interactive`: mendukung `aria-sort` pada kolom, badge status, dan kolom aksi kanan (`Ubah`)

### 5.2 Komponen Struktur Halaman

- **Portal Publik (`beranda.html`, `berita.html`):**
  - **Top Utility Bar:** latar `bg-light-primary`, info akreditasi di kiri & tautan sistem informasi (`SIAKAD`, `E-Learning`, `Perpustakaan`, `Portal Admin`) di kanan.
  - **Main Navbar:** `sticky top-0 z-30`, logo perisai SVG + nama institusi + tagline di kiri, tautan menu (`Beranda`, `Berita`, `Pengumuman`, `Program Studi`, `Fasilitas`) dengan garis bawah `border-b-2 border-gold-accent` untuk item aktif, serta CTA `Pendaftaran PMB` (`button-accent`) di kanan.
  - **Hero Slider:** tinggi minimal `520px`, latar `bg-light-primary-container` dengan gambar penuh + overlay gelap bertahap, badge `gold-accent`, judul `display-lg`, deskripsi singkat, 2 tombol CTA, indikator dot di kiri bawah, dan tombol navigasi `‹` `›` di kanan bawah.
  - **Sambutan Pimpinan:** layout 2 kolom (foto pimpinan dengan overlay nama/jabatan di kiri + teks sambutan & 3 statistik `tabular-nums` di kanan).
  - **Berita Terkini & Pengumuman:** grid `8 + 4` kolom; 2 kartu berita bergambar di kiri + panel daftar pengumuman akademis di kanan.
  - **Program Studi Unggulan:** grid 4 kolom (`card-action`) dengan fakultas, ringkasan, akreditasi, dan tautan `Kurikulum →`.
  - **Fasilitas Pendukung Akademik:** grid 2 kolom (foto besar fasilitas di kiri + 3 kartu fitur bertumpuk dengan ikon di kanan).
  - **Testimoni Sivitas & Alumni:** grid 2 kolom kartu kutipan dengan avatar inisial (`rounded-full`) dan nama/angkatan.
  - **Detail & Daftar Berita (`berita.html`):** breadcrumb di atas, artikel utama lengkap dengan blockquote di kiri (`8` kolom), serta panel pencarian + filter chip kategori + daftar berita di kanan (`4` kolom).
  - **Footer Tautan Sistem Informasi:** latar `bg-light-primary` dengan garis aksen atas tipis emas, 4 kolom (identitas kampus, Sistem Informasi, Tautan Cepat, Jam Layanan), dan baris hak cipta + versi portal (`mono-md`).
- **Panel Admin (`login-admin.html`, `dashboard-admin.html`, `kelola-berita.html`):**
  - **Login Split Card:** panel kiri `bg-light-primary-container` (identitas, judul, tautan kembali ke beranda) + panel kanan formulir email, password dengan toggle `visibility`, checkbox ingat sesi, dan tombol `Masuk ke Dashboard`.
  - **Admin Sidebar (`260px`):** brand di atas, menu navigasi (`Dashboard`, `Kelola Berita` dengan `badge-numeric`, `Pengumuman`, `Program Studi`, `Pengaturan Portal`), item aktif ditandai `bg-light-primary border-l-4 border-gold-accent`, dan profil user + tombol `Keluar dari Sesi` di bawah.
  - **Top Admin Header:** subjudul konteks + `headline-md` di kiri, tanggal `mono-md` dan/atau tombol aksi (`Lihat Portal Publik`, `+ Tambah Berita Baru`) di kanan.
  - **Dashboard Grid:** 4 kartu metrik (`grid-cols-4`), diikuti grid tabel berita terbaru di kiri dan panel `Aksi Cepat Redaksi` + log aktivitas di kanan.
  - **Kelola Berita Grid (`7 + 5` kolom):** toolbar pencarian + filter chip (`Semua`, `Terbit`, `Draf`) + `table-interactive` di kiri, serta panel `Form Kelola Berita` (`Judul Berita`, `Kategori`, `Tanggal Terbit`, `Status Publikasi`, `Isi Berita`, tombol `Reset Form` dan `Simpan Berita`) di kanan.

---

## 6. Catatan untuk Implementasi Laravel (Praktikum 8+)

- File HTML hasil ekspor Stitch menggunakan CDN `cdn.tailwindcss.com` sebagai pratinjau statis. Saat membangun frontend Laravel pada Praktikum 8, **Tailwind CSS dan Alpine.js wajib dikompilasi melalui Vite** (bukan CDN) sesuai `AGENTS.md` dan `docs/PRD.md`.
- Gunakan daftar warna, font, spacing, dan radius pada dokumen ini sebagai acuan tema Tailwind/CSS dan komponen Blade (`navbar`, `footer`, `card` berita, dan judul bagian).
