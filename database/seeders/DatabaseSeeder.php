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
use Illuminate\Support\Str;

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
                'content' => 'Visi 2035: Menjadi perguruan tinggi unggul...',
                'image' => 'images/hero_campus.jpg'
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'title' => 'Sambutan Rektor',
                'content' => 'Selamat datang di portal resmi kampus kami.',
                'image' => 'images/rector_portrait.jpg'
            ]
        );

        StudyProgram::updateOrCreate(
            ['slug' => 's1-teknik-informatika'],
            [
                'name' => 'S1 Teknik Informatika',
                'degree' => 'S1',
                'description' => 'Program studi teknik informatika...',
                'accreditation' => 'Unggul',
                'image' => 'images/facility_library.jpg'
            ]
        );

        Facility::updateOrCreate(
            ['slug' => 'perpustakaan-pusat'],
            [
                'name' => 'Perpustakaan Pusat & Ruang Baca Digital',
                'description' => 'Fasilitas perpustakaan modern...',
                'image' => 'images/facility_library.jpg'
            ]
        );

        HeroSlide::create([
            'title' => 'Institut Negeri Grifin',
            'subtitle' => 'Berita Terkini & Pengumuman Resmi',
            'image' => 'images/hero_campus.jpg',
            'order' => 1
        ]);

        Testimonial::create([
            'name' => 'Budi Santoso',
            'position' => 'Mahasiswa',
            'content' => 'Kampus luar biasa.',
            'image' => 'images/rector_portrait.jpg'
        ]);

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create();

        Post::updateOrCreate(
            ['slug' => 'tim-riset-grifin-kembangkan-sistem-mikrogrid-surya-cerdas'],
            [
                'user_id' => $admin->id,
                'title' => 'Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas',
                'content' => 'Tim Riset Grifin Kembangkan Sistem Mikrogrid Surya Cerdas untuk Desa Mandiri Energi...',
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
                'content' => 'Mahasiswa berprestasi...',
                'image' => 'images/news_research.jpg',
                'type' => 'news',
                'published_at' => now(),
            ]
        );

        SiteLink::create(['label' => 'SIAKAD', 'url' => 'https://siakad.kampus.ac.id', 'order' => 1]);
    }
}
