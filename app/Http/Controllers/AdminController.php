<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'posts_total' => Post::count(),
            'news_total' => Post::where('type', 'news')->count(),
            'announcements_total' => Post::where('type', 'announcement')->count(),
            'programs_total' => StudyProgram::count(),
            'facilities_total' => Facility::count(),
            'testimonials_total' => Testimonial::count(),
        ];

        $latestPosts = Post::query()
            ->with('user')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestPosts'));
    }
}
