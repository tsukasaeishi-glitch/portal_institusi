<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(HeroSlide::class, 'hero_slide');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $heroSlides = HeroSlide::query()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->orderBy('order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', compact('heroSlides', 'search'));
    }

    public function create()
    {
        return view('admin.hero-slides.create');
    }

    public function store(HeroSlideRequest $request)
    {
        $disk = config('filesystems.default');
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero_slides', $disk);
        }

        HeroSlide::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'link' => $request->link,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide)
    {
        $disk = config('filesystems.default');
        $imagePath = $heroSlide->image;

        if ($request->hasFile('image')) {
            if ($heroSlide->image) {
                Storage::disk($disk)->delete($heroSlide->image);
            }
            $imagePath = $request->file('image')->store('hero_slides', $disk);
        }

        $heroSlide->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'link' => $request->link,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image) {
            Storage::disk(config('filesystems.default'))->delete($heroSlide->image);
        }
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide berhasil dihapus.');
    }
}
