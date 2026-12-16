<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudyProgramController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(StudyProgram::class, 'study_program');
    }

    public function index()
    {
        $studyPrograms = StudyProgram::all();
        return view('welcome', compact('studyPrograms'));
    }

    public function create()
    {
        return view('welcome');
    }

    public function store(StudyProgramRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('study_programs', 'public');
        }

        StudyProgram::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'degree' => $request->degree,
            'description' => $request->description,
            'accreditation' => $request->accreditation,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.study-programs.index');
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('welcome', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $imagePath = $studyProgram->image;
        if ($request->hasFile('image')) {
            if ($studyProgram->image) {
                Storage::disk('public')->delete($studyProgram->image);
            }
            $imagePath = $request->file('image')->store('study_programs', 'public');
        }

        $studyProgram->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'degree' => $request->degree,
            'description' => $request->description,
            'accreditation' => $request->accreditation,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.study-programs.index');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        if ($studyProgram->image) {
            Storage::disk('public')->delete($studyProgram->image);
        }
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index');
    }
}
