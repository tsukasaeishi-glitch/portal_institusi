# PRD Portal Institusi [Nama Perguruan Tinggi]

## 1. Latar belakang dan tujuan
Portal profil resmi sebagai pusat informasi, yang kontennya dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni),
profil (visi-misi), program studi, fasilitas, detail dan pencarian berita,
footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita,
pengumuman, program studi, fasilitas, testimoni, tautan, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides,
testimonials, site_links

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px

## 11. Manajemen Media dan Unggahan File
- Penyimpanan file menggunakan `Laravel Storage` (`storage/app/public` dengan *symlink* ke `public/storage`) agar kompatibel di berbagai lingkungan server.
- Validasi tipe file gambar dibatasi hanya pada format `JPG`, `JPEG`, `PNG`, dan `WEBP`.
- Ukuran maksimal setiap file unggahan dibatasi maksimal `2 MB`.
- File gambar lama otomatis terhapus dari *storage* ketika admin memperbarui atau menghapus data terkait (berita, fasilitas, *hero slider*, dll.).
