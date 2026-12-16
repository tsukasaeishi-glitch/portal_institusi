<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        Page::updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Profil, Visi, dan Misi Institut Negeri Grifin',
                'content' => implode("\n", [
                    'Menjadi perguruan tinggi unggul yang berdaya saing global, berkarakter, dan berkontribusi nyata bagi masyarakat pada tahun 2035.',
                    'Menyelenggarakan pendidikan tinggi yang bermutu dan relevan dengan kebutuhan zaman.',
                    'Mengembangkan riset dan inovasi yang memberi dampak bagi masyarakat.',
                    'Membangun tata kelola institusi yang transparan, akuntabel, dan berintegritas.',
                ]),
                'image' => 'images/hero_campus.jpg',
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'title' => 'Sambutan Rektor',
                'content' => implode("\n", [
                    'Selamat datang di portal resmi Institut Negeri Grifin.',
                    'Portal ini menjadi kanal informasi akademik, capaian institusi, serta layanan bagi mahasiswa, orang tua, dan mitra kampus.',
                    'Kami berkomitmen menghadirkan pendidikan yang bermutu, riset yang berdampak, dan tata kelola yang berintegritas.',
                ]),
                'image' => 'images/rector_portrait.jpg',
            ]
        );

        foreach ([
            [
                'slug' => 's1-teknik-informatika',
                'name' => 'S1 Teknik Informatika',
                'degree' => 'S1',
                'description' => 'Program studi teknik informatika dengan fokus rekayasa perangkat lunak, kecerdasan artifisial, dan keamanan siber.',
                'accreditation' => 'Unggul',
                'image' => 'images/facility_library.jpg',
            ],
            [
                'slug' => 's1-manajemen',
                'name' => 'S1 Manajemen',
                'degree' => 'S1',
                'description' => 'Program studi manajemen yang menyiapkan lulusan adaptif di bidang bisnis, keuangan, dan kewirausahaan.',
                'accreditation' => 'A',
                'image' => 'images/hero_campus.jpg',
            ],
            [
                'slug' => 's2-sistem-informasi',
                'name' => 'S2 Sistem Informasi',
                'degree' => 'S2',
                'description' => 'Program magister sistem informasi dengan penekanan pada transformasi digital dan tata kelola data.',
                'accreditation' => 'Unggul',
                'image' => 'images/news_research.jpg',
            ],
        ] as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }

        foreach ([
            [
                'slug' => 'perpustakaan-pusat',
                'name' => 'Perpustakaan Pusat & Ruang Baca Digital',
                'description' => 'Fasilitas perpustakaan modern dengan koleksi cetak, jurnal elektronik, dan ruang baca kolaboratif.',
                'image' => 'images/facility_library.jpg',
            ],
            [
                'slug' => 'laboratorium-riset-terpadu',
                'name' => 'Laboratorium Riset Terpadu',
                'description' => 'Laboratorium multidisiplin untuk riset energi, robotika, dan rekayasa perangkat lunak.',
                'image' => 'images/news_research.jpg',
            ],
            [
                'slug' => 'auditorium-kampus',
                'name' => 'Auditorium Kampus',
                'description' => 'Ruang serbaguna berkapasitas besar untuk seminar, wisuda, dan kegiatan kemahasiswaan.',
                'image' => 'images/news_seminar.jpg',
            ],
        ] as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        HeroSlide::updateOrCreate(
            ['title' => 'Institut Negeri Grifin'],
            [
                'subtitle' => 'Berita Terkini & Pengumuman Resmi',
                'image' => 'images/hero_campus.jpg',
                'order' => 1,
            ]
        );

        HeroSlide::updateOrCreate(
            ['title' => 'Riset yang Berdampak'],
            [
                'subtitle' => 'Inovasi kampus untuk masyarakat dan industri',
                'image' => 'images/news_research.jpg',
                'order' => 2,
            ]
        );

        Testimonial::updateOrCreate(
            ['name' => 'Budi Santoso'],
            [
                'position' => 'Mahasiswa Teknik Informatika',
                'content' => 'Kampus dengan ekosistem riset yang suportif dan fasilitas belajar yang lengkap.',
                'image' => 'images/rector_portrait.jpg',
            ]
        );

        Testimonial::updateOrCreate(
            ['name' => 'Sari Wulandari'],
            [
                'position' => 'Alumni Manajemen',
                'content' => 'Pengalaman belajar yang membentuk cara berpikir kritis dan siap menghadapi dunia kerja.',
                'image' => 'images/hero_campus.jpg',
            ]
        );

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create();

        Post::updateOrCreate(
            ['slug' => 'tim-riset-grifin-kembangkan-sistem-mikrogrid-surya-cerdas'],
            [
                'user_id' => $admin->id,
                'title' => 'Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas',
                'content' => 'Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas untuk Desa Mandiri Energi.',
                'image' => 'images/news_seminar.jpg',
                'type' => 'news',
                'published_at' => now(),
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'delegasi-mahasiswa-grifin-juara-umum-kompetisi-robotika-nasional'],
            [
                'user_id' => $admin->id,
                'title' => 'Delegasi Mahasiswa Grifin Juara Umum Kompetisi Robotika Nasional',
                'content' => 'Mahasiswa Institut Negeri Grifin meraih juara umum pada kompetisi robotika nasional.',
                'image' => 'images/news_research.jpg',
                'type' => 'news',
                'published_at' => now()->subDay(),
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'pengumuman-jadwal-pengisian-krs-semester-ganjil'],
            [
                'user_id' => $admin->id,
                'title' => 'Pengumuman Jadwal Pengisian KRS Semester Ganjil',
                'content' => 'Pengisian KRS semester ganjil dibuka mulai 1 September melalui SIAKAD. Pastikan seluruh syarat akademik telah terpenuhi.',
                'image' => 'images/hero_campus.jpg',
                'type' => 'announcement',
                'published_at' => now()->subDays(2),
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'pengumuman-pendaftaran-beasiswa-prestasi'],
            [
                'user_id' => $admin->id,
                'title' => 'Pengumuman Pendaftaran Beasiswa Prestasi',
                'content' => 'Pendaftaran beasiswa prestasi dibuka bagi mahasiswa aktif dengan IPK minimal 3.25. Berkas diajukan ke bagian kemahasiswaan.',
                'image' => 'images/news_seminar.jpg',
                'type' => 'announcement',
                'published_at' => now()->subDays(3),
            ]
        );

        foreach ([
            ['label' => 'SIAKAD', 'url' => 'https://siakad.kampus.ac.id', 'order' => 1],
            ['label' => 'E-Learning', 'url' => 'https://elearning.kampus.ac.id', 'order' => 2],
            ['label' => 'Perpustakaan', 'url' => 'https://perpustakaan.kampus.ac.id', 'order' => 3],
            ['label' => 'Portal PMB', 'url' => 'https://pmb.kampus.ac.id', 'order' => 4],
        ] as $link) {
            SiteLink::updateOrCreate(['label' => $link['label']], $link);
        }
    }
}
