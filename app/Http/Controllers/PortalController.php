<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::orderBy('order')->get();
        $sambutan = Page::where('slug', 'sambutan-pimpinan')->first();
        $news = Post::where('type', 'news')->latest('published_at')->take(3)->get();
        $announcements = Post::where('type', 'announcement')->latest('published_at')->take(3)->get();
        $programs = StudyProgram::latest()->take(4)->get();
        $facilities = Facility::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(2)->get();

        return view('pages.home', compact(
            'slides',
            'sambutan',
            'news',
            'announcements',
            'programs',
            'facilities',
            'testimonials',
        ));
    }

    public function profile()
    {
        $visiMisi = Page::where('slug', 'visi-misi')->first();
        $sambutan = Page::where('slug', 'sambutan-pimpinan')->first();

        $stats = [
            ['value' => StudyProgram::count(), 'label' => 'Program Studi'],
            ['value' => Facility::count(), 'label' => 'Fasilitas Kampus'],
            ['value' => Post::where('type', 'news')->count(), 'label' => 'Berita Terbit'],
        ];

        return view('pages.profile', compact('visiMisi', 'sambutan', 'stats'));
    }

    public function studyPrograms()
    {
        $programs = StudyProgram::latest()->paginate(8)->withQueryString();
        $levels = StudyProgram::query()
            ->select('degree')
            ->whereNotNull('degree')
            ->distinct()
            ->pluck('degree')
            ->filter()
            ->values();

        return view('pages.programs', compact('programs', 'levels'));
    }

    public function facilities()
    {
        $facilities = Facility::latest()->paginate(9)->withQueryString();

        return view('pages.facilities', compact('facilities'));
    }

    public function posts(Request $request)
    {
        $search = trim((string) ($request->query('q') ?? $request->query('search') ?? ''));
        $category = (string) ($request->query('kategori') ?? $request->query('type') ?? 'Semua');

        $type = match ($category) {
            'Berita', 'news' => 'news',
            'Pengumuman', 'announcement' => 'announcement',
            default => null,
        };

        $posts = Post::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('content', "%{$search}%");
                });
            })
            ->when($type, fn ($query) => $query->where('type', $type))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $announcements = Post::where('type', 'announcement')
            ->latest('published_at')
            ->take(5)
            ->get();

        $categories = ['Semua', 'Berita', 'Pengumuman'];
        $activeCategory = in_array($category, $categories, true)
            ? $category
            : match ($type) {
                'news' => 'Berita',
                'announcement' => 'Pengumuman',
                default => 'Semua',
            };

        return view('pages.news.index', compact(
            'posts',
            'announcements',
            'categories',
            'activeCategory',
            'search',
        ));
    }

    public function postDetail(string $slug)
    {
        $post = Post::with('user')->where('slug', $slug)->firstOrFail();

        $allNews = Post::latest('published_at')->take(5)->get();
        $categories = ['Semua', 'Berita', 'Pengumuman'];

        return view('pages.news.show', compact('post', 'allNews', 'categories'));
    }
}
