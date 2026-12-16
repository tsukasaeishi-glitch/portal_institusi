<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Support\Slug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Facility::class, 'facility');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request)
    {
        $disk = config('filesystems.default');
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('facilities', $disk);
        }

        Facility::create([
            'name' => $request->name,
            'slug' => Slug::unique(Facility::class, $request->name),
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $disk = config('filesystems.default');
        $imagePath = $facility->image;

        if ($request->hasFile('image')) {
            if ($facility->image) {
                Storage::disk($disk)->delete($facility->image);
            }
            $imagePath = $request->file('image')->store('facilities', $disk);
        }

        $facility->update([
            'name' => $request->name,
            'slug' => Slug::unique(Facility::class, $request->name, $facility->id),
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->image) {
            Storage::disk(config('filesystems.default'))->delete($facility->image);
        }
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
