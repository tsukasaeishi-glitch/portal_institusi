<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_url_uses_s3_disk_url(): void
    {
        config()->set('filesystems.default', 's3');
        config()->set('filesystems.disks.s3.url', 'https://example.supabase.co/storage/v1/object/public/portal');

        $this->assertSame(
            'https://example.supabase.co/storage/v1/object/public/portal/posts/foto.jpg',
            Media::url('posts/foto.jpg')
        );
    }

    public function test_media_url_uses_public_disk_url(): void
    {
        config()->set('filesystems.default', 'public');
        config()->set('filesystems.disks.public.url', 'http://localhost:8000/storage');

        $this->assertSame(
            'http://localhost:8000/storage/posts/foto.jpg',
            Media::url('posts/foto.jpg')
        );
    }

    public function test_media_url_handles_legacy_assets_and_absolute_urls(): void
    {
        $this->assertSame(
            asset('images/hero_campus.jpg'),
            Media::url('images/hero_campus.jpg')
        );

        $this->assertSame(
            'https://cdn.example.com/foto.jpg',
            Media::url('https://cdn.example.com/foto.jpg')
        );

        $this->assertNull(Media::url(null));
        $this->assertNull(Media::url(''));
    }

    public function test_image_upload_and_replacement_work_with_s3_disk(): void
    {
        config()->set('filesystems.default', 's3');
        config()->set('filesystems.disks.s3.url', 'https://example.supabase.co/storage/v1/object/public/portal');
        Storage::fake('s3');

        $admin = User::factory()->state(['role' => 'admin'])->create();

        $first = UploadedFile::fake()->create('first.jpg', 100, 'image/jpeg');
        $second = UploadedFile::fake()->create('second.jpg', 100, 'image/jpeg');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Berita S3',
            'content' => 'Konten berita S3.',
            'type' => 'news',
            'image' => $first,
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Berita S3')->firstOrFail();
        $firstPath = $post->image;

        $this->assertStringStartsWith('posts/', $firstPath);
        Storage::disk('s3')->assertExists($firstPath);

        $expectedUrl = 'https://example.supabase.co/storage/v1/object/public/portal/' . $firstPath;
        $this->assertSame($expectedUrl, Media::url($firstPath));

        // URL gambar tampil di halaman publik dan halaman edit admin.
        $this->get(route('portal.news.index'))->assertOk()->assertSee($expectedUrl);
        $this->get(route('portal.news.show', $post->slug))->assertOk()->assertSee($expectedUrl);
        $this->actingAs($admin)->get(route('admin.posts.edit', $post))->assertOk()->assertSee($expectedUrl);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => 'Berita S3',
            'content' => 'Konten berita S3 diperbarui.',
            'type' => 'news',
            'image' => $second,
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();

        $this->assertNotSame($firstPath, $post->image);
        Storage::disk('s3')->assertMissing($firstPath);
        Storage::disk('s3')->assertExists($post->image);
    }
}
