<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Page::class, 'page');
    }

    public function index()
    {
        $pages = Page::all();
        return view('welcome', compact('pages'));
    }

    public function edit(Page $page)
    {
        return view('welcome', compact('page'));
    }

    public function update(PageRequest $request, Page $page)
    {
        $imagePath = $page->image;
        if ($request->hasFile('image')) {
            if ($page->image) {
                Storage::disk('public')->delete($page->image);
            }
            $imagePath = $request->file('image')->store('pages', 'public');
        }

        $page->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.pages.index');
    }
}
