<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(HeroSlide::class, 'hero_slide');
    }

    public function index()
    {
        $heroSlides = HeroSlide::orderBy('order')->get();
        return view('welcome', compact('heroSlides'));
    }

    public function create()
    {
        return view('welcome');
    }

    public function store(HeroSlideRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero_slides', 'public');
        }

        HeroSlide::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'link' => $request->link,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.hero-slides.index');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('welcome', compact('heroSlide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide)
    {
        $imagePath = $heroSlide->image;
        if ($request->hasFile('image')) {
            if ($heroSlide->image) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $imagePath = $request->file('image')->store('hero_slides', 'public');
        }

        $heroSlide->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imagePath,
            'link' => $request->link,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.hero-slides.index');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->image) {
            Storage::disk('public')->delete($heroSlide->image);
        }
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index');
    }
}
