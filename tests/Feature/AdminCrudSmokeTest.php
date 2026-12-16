<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $admin = User::where('role', 'admin')->first();

        $routes = [
            'admin.dashboard',
            'admin.posts.index',
            'admin.posts.create',
            'admin.pages.index',
            'admin.study-programs.index',
            'admin.study-programs.create',
            'admin.facilities.index',
            'admin.facilities.create',
            'admin.hero-slides.index',
            'admin.hero-slides.create',
            'admin.testimonials.index',
            'admin.testimonials.create',
            'admin.site-links.index',
            'admin.site-links.create',
            'admin.users.index',
            'admin.users.create',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }

        $post = \App\Models\Post::first();
        $this->actingAs($admin)->get(route('admin.posts.edit', $post))->assertOk();

        $page = \App\Models\Page::first();
        $this->actingAs($admin)->get(route('admin.pages.edit', $page))->assertOk();
    }

    public function test_editor_can_open_posts_but_not_other_content_modules(): void
    {
        $editor = User::where('role', 'editor')->first();

        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();

        foreach (['admin.study-programs.index', 'admin.facilities.index', 'admin.hero-slides.index', 'admin.testimonials.index', 'admin.site-links.index'] as $route) {
            $this->actingAs($editor)->get(route($route))->assertForbidden();
        }

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }
}
