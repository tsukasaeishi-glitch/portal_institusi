<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModuleAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    public function test_admin_listings_are_paginated_and_support_search(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Post::create([
                'user_id' => $this->admin()->id,
                'title' => "Audit Post {$i}",
                'slug' => "audit-post-{$i}",
                'content' => "Isi audit {$i}",
                'type' => 'news',
                'published_at' => now(),
            ]);
        }

        $response = $this->actingAs($this->admin())->get(route('admin.posts.index'));

        $response->assertOk();
        $response->assertViewHas('posts', fn ($posts) => $posts->perPage() === 10 && $posts->total() >= 12);

        $search = $this->actingAs($this->admin())
            ->get(route('admin.posts.index', ['q' => 'Mikrogrid']));

        $search->assertOk();
        $search->assertSee('Mikrogrid');
        $search->assertDontSee('Audit Post 1');
        $search->assertViewHas('posts', fn ($posts) => $posts->total() === 1);
    }

    public function test_slugs_are_unique_on_create_and_update(): void
    {
        $payload = [
            'title' => 'Judul Sama',
            'content' => 'Konten',
            'type' => 'news',
        ];

        $this->actingAs($this->admin())->post(route('admin.posts.store'), $payload);
        $this->actingAs($this->admin())->post(route('admin.posts.store'), $payload);

        $posts = Post::where('title', 'Judul Sama')->orderBy('id')->get();

        $this->assertCount(2, $posts);
        $this->assertSame('judul-sama', $posts[0]->slug);
        $this->assertSame('judul-sama-2', $posts[1]->slug);

        $this->actingAs($this->admin())->put(route('admin.posts.update', $posts[1]), $payload);

        $this->assertSame('judul-sama-2', $posts[1]->fresh()->slug);

        $this->actingAs($this->admin())->put(route('admin.posts.update', $posts[1]), [
            'title' => 'Judul Baru',
            'content' => 'Konten',
            'type' => 'news',
        ]);

        $this->assertSame('judul-baru', $posts[1]->fresh()->slug);
    }

    public function test_uploads_use_configured_disk_and_replace_old_file(): void
    {
        config()->set('filesystems.default', 'public');
        Storage::fake('public');

        $first = UploadedFile::fake()->create('first.jpg', 100, 'image/jpeg');
        $second = UploadedFile::fake()->create('second.jpg', 100, 'image/jpeg');

        $this->actingAs($this->admin())->post(route('admin.posts.store'), [
            'title' => 'Post dengan Gambar',
            'content' => 'Konten',
            'type' => 'news',
            'image' => $first,
        ]);

        $post = Post::where('title', 'Post dengan Gambar')->firstOrFail();

        Storage::disk('public')->assertExists($post->image);

        $this->actingAs($this->admin())->put(route('admin.posts.update', $post), [
            'title' => 'Post dengan Gambar',
            'content' => 'Konten',
            'type' => 'news',
            'image' => $second,
        ]);

        $post->refresh();

        Storage::disk('public')->assertMissing('posts/' . $first->hashName());
        Storage::disk('public')->assertExists($post->image);
    }

    public function test_public_pages_render_content_from_database(): void
    {
        StudyProgram::create([
            'name' => 'Audit Prodi Baru',
            'slug' => 'audit-prodi-baru',
            'degree' => 'S1',
            'description' => 'Deskripsi prodi audit.',
            'accreditation' => 'A',
        ]);

        Facility::create([
            'name' => 'Audit Laboratorium Baru',
            'slug' => 'audit-laboratorium-baru',
            'description' => 'Deskripsi fasilitas audit.',
        ]);

        Post::create([
            'user_id' => $this->admin()->id,
            'title' => 'Berita Audit Database',
            'slug' => 'berita-audit-database',
            'content' => 'Konten berita audit dari database.',
            'type' => 'news',
            'published_at' => now(),
        ]);

        $this->get(route('portal.home'))
            ->assertOk()
            ->assertSee('Berita Audit Database')
            ->assertSee('Sambutan Rektor');

        $this->get(route('portal.profile'))
            ->assertOk()
            ->assertSee('Profil, Visi, dan Misi Institut Negeri Grifin');

        $this->get(route('portal.programs'))
            ->assertOk()
            ->assertSee('Audit Prodi Baru');

        $this->get(route('portal.facilities'))
            ->assertOk()
            ->assertSee('Audit Laboratorium Baru');

        $this->get(route('portal.news.index'))
            ->assertOk()
            ->assertSee('Berita Audit Database');

        $this->get(route('portal.news.show', 'berita-audit-database'))
            ->assertOk()
            ->assertSee('Konten berita audit dari database.');
    }
}
