<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $heroSlides = HeroSlide::orderBy('order')->get();
        $sambutan = Page::where('slug', 'sambutan-pimpinan')->first();
        $news = Post::where('type', 'news')->latest('published_at')->take(3)->get();
        $announcements = Post::where('type', 'announcement')->latest('published_at')->take(3)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        $siteLinks = SiteLink::orderBy('order')->get();

        return view('welcome', compact('heroSlides', 'sambutan', 'news', 'announcements', 'testimonials', 'siteLinks'));
    }

    public function profile()
    {
        $visiMisi = Page::where('slug', 'visi-misi')->first();
        return view('welcome', compact('visiMisi'));
    }

    public function studyPrograms()
    {
        $programs = StudyProgram::all();
        return view('welcome', compact('programs'));
    }

    public function facilities()
    {
        $facilities = Facility::all();
        return view('welcome', compact('facilities'));
    }

    public function posts(Request $request)
    {
        $query = Post::query();

        $search = $request->get('search') ?? $request->get('q');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $type = $request->get('type') ?? $request->get('kategori');
        if ($type) {
            if ($type === 'Kemahasiswaan' || $type === 'Akademik' || $type === 'news') {
                $query->where('type', 'news');
            } elseif ($type === 'Pengumuman' || $type === 'announcement') {
                $query->where('type', 'announcement');
            } else {
                $query->where('type', $type);
            }
        }

        $posts = $query->latest('published_at')->paginate(6)->withQueryString();

        return view('welcome', compact('posts'));
    }

    public function postDetail($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('welcome', compact('post'));
    }
}
