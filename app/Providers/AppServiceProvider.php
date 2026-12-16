<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\SiteLink;
use App\Policies\UserPolicy;
use App\Policies\PostPolicy;
use App\Policies\ContentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Page::class, ContentPolicy::class);
        Gate::policy(StudyProgram::class, ContentPolicy::class);
        Gate::policy(Facility::class, ContentPolicy::class);
        Gate::policy(HeroSlide::class, ContentPolicy::class);
        Gate::policy(Testimonial::class, ContentPolicy::class);
        Gate::policy(SiteLink::class, ContentPolicy::class);
    }
}
