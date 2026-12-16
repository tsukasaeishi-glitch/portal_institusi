<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Slug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyProgramController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(StudyProgram::class, 'study_program');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $studyPrograms = StudyProgram::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'search'));
    }

    public function create()
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request)
    {
        $disk = config('filesystems.default');
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('study_programs', $disk);
        }

        StudyProgram::create([
            'name' => $request->name,
            'slug' => Slug::unique(StudyProgram::class, $request->name),
            'degree' => $request->degree,
            'description' => $request->description,
            'accreditation' => $request->accreditation,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $disk = config('filesystems.default');
        $imagePath = $studyProgram->image;

        if ($request->hasFile('image')) {
            if ($studyProgram->image) {
                Storage::disk($disk)->delete($studyProgram->image);
            }
            $imagePath = $request->file('image')->store('study_programs', $disk);
        }

        $studyProgram->update([
            'name' => $request->name,
            'slug' => Slug::unique(StudyProgram::class, $request->name, $studyProgram->id),
            'degree' => $request->degree,
            'description' => $request->description,
            'accreditation' => $request->accreditation,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        if ($studyProgram->image) {
            Storage::disk(config('filesystems.default'))->delete($studyProgram->image);
        }
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
