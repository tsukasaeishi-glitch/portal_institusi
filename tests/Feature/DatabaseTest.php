<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\SiteLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_created_from_env_and_relations_work(): void
    {
        $this->seed();

        $adminEmail = env('ADMIN_EMAIL', 'admin@kampus.ac.id');
        $admin = User::where('email', $adminEmail)->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());

        $post = Post::first();
        $this->assertNotNull($post);
        $this->assertInstanceOf(User::class, $post->user);
    }
}
