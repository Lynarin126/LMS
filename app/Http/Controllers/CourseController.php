<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // ✅ READ
    public function index()
    {
        $courses = Course::with('category')->latest()->get();
        return view('Course.index', compact('courses'));
    }

    // ✅ CREATE
    public function create()
    {
        $categories = CourseCategory::where('is_active', 1)->orderBy('name')->get();
        return view('Course.create', compact('categories'));
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required|exists:course_categories,id',
            'title'          => 'required|string|max:255',
            'code'           => 'nullable|string|max:50|unique:courses,code,NULL,id',
            'duration_hours' => 'nullable|integer|min:1',
            'fee'            => 'nullable|numeric|min:0',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'is_active'      => 'required|in:0,1',
            'description'    => 'nullable|string',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $name = 'course_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $thumbnailPath = $file->storeAs('courses', $name, 'public');
        }

        Course::create([
            'category_id'    => $request->category_id,
            'title'          => $request->title,
            'code'           => $request->code ?: null,
            'description'    => $request->description,
            'duration_hours' => $request->duration_hours,
            'fee'            => $request->fee ?? 0,
            'start_date'     => $request->start_date ?: null,
            'end_date'       => $request->end_date ?: null,
            'is_active'      => $request->is_active,
            'thumbnail'      => $thumbnailPath,
        ]);

        return redirect()->route('course.index')
                         ->with('success', 'Course created successfully!');
    }

    // ✅ EDIT
    public function edit(Course $course)
    {
        $categories = CourseCategory::where('is_active', 1)->orderBy('name')->get();
        return view('Course.edit', compact('course', 'categories'));
    }

    // ✅ UPDATE
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'category_id'    => 'required|exists:course_categories,id',
            'title'          => 'required|string|max:255',
            'code'           => 'nullable|string|max:50|unique:courses,code,' . $course->id,
            'duration_hours' => 'nullable|integer|min:1',
            'fee'            => 'nullable|numeric|min:0',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'is_active'      => 'required|in:0,1',
            'description'    => 'nullable|string',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'title', 'description',
            'duration_hours', 'fee', 'start_date',
            'end_date', 'is_active',
        ]);

        $data['code'] = $request->code ?: null;

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $file = $request->file('thumbnail');
            $name = 'course_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $data['thumbnail'] = $file->storeAs('courses', $name, 'public');
        }

        $course->update($data);

        return redirect()->route('course.index')
                         ->with('success', 'Course updated successfully!');
    }

    // ✅ SHOW
    public function show(Course $course)
    {
        $course->load('category', 'lessons');
        return view('Course.show', compact('course'));
    }

    // ✅ DELETE
    public function destroy(Course $course)
    {
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }
        $course->delete();
        return redirect()->route('course.index')
                         ->with('success', 'Course deleted successfully!');
    }
}