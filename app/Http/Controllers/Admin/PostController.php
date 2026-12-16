<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Support\Slug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('content', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(PostRequest $request)
    {
        $disk = config('filesystems.default');
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', $disk);
        }

        Post::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => Slug::unique(Post::class, $request->title),
            'content' => $request->content,
            'image' => $imagePath,
            'type' => $request->type,
            'published_at' => $request->input('published_at') ?: now(),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post)
    {
        $disk = config('filesystems.default');
        $imagePath = $post->image;

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk($disk)->delete($post->image);
            }
            $imagePath = $request->file('image')->store('posts', $disk);
        }

        $post->update([
            'title' => $request->title,
            'slug' => Slug::unique(Post::class, $request->title, $post->id),
            'content' => $request->content,
            'image' => $imagePath,
            'type' => $request->type,
            'published_at' => $request->input('published_at') ?: $post->published_at,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk(config('filesystems.default'))->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }
}
