<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadAndValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_creation_requires_valid_image_type_and_size(): void
    {
        config()->set('filesystems.default', 'public');
        Storage::fake('public');

        $admin = User::factory()->state(['role' => 'admin'])->create();

        // Invalid extension (txt)
        $invalidFile = UploadedFile::fake()->create('document.txt', 100);

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Test Post',
            'content' => 'Content here',
            'type' => 'news',
            'image' => $invalidFile,
        ]);

        $response->assertSessionHasErrors('image');

        // File melebihi batas 2 MB
        $tooLarge = UploadedFile::fake()->create('large.jpg', 3000, 'image/jpeg');

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Test Post Besar',
            'content' => 'Content here',
            'type' => 'news',
            'image' => $tooLarge,
        ]);

        $response->assertSessionHasErrors('image');

        // Valid image (manual file as GD is missing)
        $validFile = UploadedFile::fake()->create('photo.jpg', 500, 'image/jpeg');

        $response2 = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Test Post Valid',
            'content' => 'Content here',
            'type' => 'news',
            'image' => $validFile,
        ]);

        $response2->assertRedirect(route('admin.posts.index'));
        Storage::disk(config('filesystems.default'))->assertExists('posts/' . $validFile->hashName());
    }
}
