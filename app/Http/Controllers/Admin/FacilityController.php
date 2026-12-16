<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacilityController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Facility::class, 'facility');
    }

    public function index()
    {
        $facilities = Facility::all();
        return view('welcome', compact('facilities'));
    }

    public function create()
    {
        return view('welcome');
    }

    public function store(FacilityRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('facilities', 'public');
        }

        Facility::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index');
    }

    public function edit(Facility $facility)
    {
        return view('welcome', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $imagePath = $facility->image;
        if ($request->hasFile('image')) {
            if ($facility->image) {
                Storage::disk('public')->delete($facility->image);
            }
            $imagePath = $request->file('image')->store('facilities', 'public');
        }

        $facility->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.facilities.index');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->image) {
            Storage::disk('public')->delete($facility->image);
        }
        $facility->delete();

        return redirect()->route('admin.facilities.index');
    }
}
