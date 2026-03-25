<?php

namespace App\Http\Controllers;

use App\Models\LessonContent;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LessonContentController extends Controller
{
    // ✅ READ - បង្ហាញ List
    public function index()
    {
        $lessons = LessonContent::with('course')->latest()->get();
        $courses = Course::orderBy('title')->get(['id', 'title']);
        return view('Lesson.index', compact('lessons', 'courses'));
    }

    // ✅ CREATE - បង្ហាញ Form
    public function create()
    {
        $courses = Course::orderBy('title')->get(['id', 'title']);
        return view('Lesson.create', compact('courses'));
    }

    // ✅ STORE - រក្សាទុក
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'    => ['required', 'exists:courses,id'],
            'unit_title'   => ['nullable', 'string', 'max:255'],
            'unit_order'   => ['nullable', 'integer', 'min:1'],
            'lesson_title' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video,file'],
            'lesson_order' => ['nullable', 'integer', 'min:1'],
            'description'  => ['nullable', 'string'],
            'text_content' => ['nullable', 'string'],
            'video_url'    => ['nullable', 'url'],
            'content_file' => ['nullable', 'file', 'max:512000', 'mimes:pdf,doc,docx,ppt,pptx,zip,mp4,mov,avi,mkv'],
            'thumbnail'    => ['nullable', 'image', 'max:5120'],
            'status'       => ['required', 'in:active,inactive,draft'],
        ]);

        // Conditional required
        if ($data['content_type'] === 'text' && !$request->filled('text_content')) {
            return back()->withErrors(['text_content' => 'Text content is required'])->withInput();
        }
        if ($data['content_type'] === 'video' && !$request->filled('video_url')) {
            return back()->withErrors(['video_url' => 'Video URL is required'])->withInput();
        }
        if ($data['content_type'] === 'file' && !$request->hasFile('content_file')) {
            return back()->withErrors(['content_file' => 'File is required'])->withInput();
        }

        $lesson = new LessonContent();
        $lesson->course_id    = $data['course_id'];
        $lesson->unit_title   = $data['unit_title'] ?? null;
        $lesson->unit_order   = $data['unit_order'] ?? null;
        $lesson->lesson_title = $data['lesson_title'];
        $lesson->content_type = $data['content_type'];
        $lesson->lesson_order = $data['lesson_order'] ?? null;
        $lesson->description  = $data['description'] ?? null;
        $lesson->text_content = ($data['content_type'] === 'text')  ? ($data['text_content'] ?? null) : null;
        $lesson->video_url    = ($data['content_type'] === 'video') ? ($data['video_url'] ?? null)    : null;
        $lesson->content_file_path = null;
        $lesson->content_file_name = null;
        $lesson->content_file_mime = null;
        $lesson->content_file_size = null;
        $lesson->status = $data['status'];

        if ($data['content_type'] === 'file' && $request->hasFile('content_file')) {
            $file = $request->file('content_file');
            $lesson->content_file_path = $file->store('lesson_contents/files', 'public');
            $lesson->content_file_name = $file->getClientOriginalName();
            $lesson->content_file_mime = $file->getClientMimeType();
            $lesson->content_file_size = $file->getSize();
        }

        if ($request->hasFile('thumbnail')) {
            $lesson->thumbnail_path = $request->file('thumbnail')
                                               ->store('lesson_contents/thumbnails', 'public');
        }

        $lesson->save();

        return redirect()->route('lessons.index')
                         ->with('success', 'Lesson created successfully!');
    }

    // ✅ SHOW - បង្ហាញ Detail
    public function show($id)
    {
        $lessonContent = LessonContent::with('course')->findOrFail($id);
        $course = $lessonContent->course;

        if (!$course && $lessonContent->course_id) {
            $course = Course::find($lessonContent->course_id);
        }
        if (!$course) {
            return back()->with('error', 'Course not found.');
        }

        $hasAccess = auth()->check() && auth()->user()->hasRole('admin');

        $lessons = LessonContent::where('course_id', $course->id)
            ->orderBy('unit_order')
            ->orderBy('lesson_order')
            ->get();

        $sections = $lessons
            ->groupBy(fn($l) => $l->unit_title ?? 'Lessons')
            ->map(function ($items, $title) {
                return (object)[
                    'id'      => Str::slug($title),
                    'title'   => $title,
                    'lessons' => $items->values(),
                ];
            })
            ->values();

        return view('Lesson.show', compact('lessonContent', 'course', 'sections', 'hasAccess'));
    }

    // ✅ EDIT - បង្ហាញ Form កែ
    public function edit(LessonContent $lessonContent)
    {
        $courses = Course::orderBy('title')->get(['id', 'title']);
        return view('Lesson.edit', compact('lessonContent', 'courses'));
    }

    // ✅ UPDATE - រក្សាទុកការកែ
    public function update(Request $request, LessonContent $lessonContent)
    {
        $data = $request->validate([
            'course_id'    => ['required', 'exists:courses,id'],
            'unit_title'   => ['nullable', 'string', 'max:255'],
            'unit_order'   => ['nullable', 'integer', 'min:1'],
            'lesson_title' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video,file'],
            'lesson_order' => ['nullable', 'integer', 'min:1'],
            'description'  => ['nullable', 'string'],
            'text_content' => ['nullable', 'string'],
            'video_url'    => ['nullable', 'url'],
            'content_file' => ['nullable', 'file', 'max:512000', 'mimes:pdf,doc,docx,ppt,pptx,zip,mp4,mov,avi,mkv'],
            'thumbnail'    => ['nullable', 'image', 'max:5120'],
            'status'       => ['required', 'in:active,inactive,draft'],
        ]);

        // Conditional required
        if ($data['content_type'] === 'text' && !$request->filled('text_content')) {
            return back()->withErrors(['text_content' => 'Text content is required'])->withInput();
        }
        if ($data['content_type'] === 'video' && !$request->filled('video_url')) {
            return back()->withErrors(['video_url' => 'Video URL is required'])->withInput();
        }

        $lessonContent->course_id    = $data['course_id'];
        $lessonContent->unit_title   = $data['unit_title'] ?? null;
        $lessonContent->unit_order   = $data['unit_order'] ?? null;
        $lessonContent->lesson_title = $data['lesson_title'];
        $lessonContent->content_type = $data['content_type'];
        $lessonContent->lesson_order = $data['lesson_order'] ?? null;
        $lessonContent->description  = $data['description'] ?? null;
        $lessonContent->text_content = ($data['content_type'] === 'text')  ? ($data['text_content'] ?? null) : null;
        $lessonContent->video_url    = ($data['content_type'] === 'video') ? ($data['video_url'] ?? null)    : null;
        $lessonContent->status       = $data['status'];

        // Upload File ថ្មី
        if ($data['content_type'] === 'file' && $request->hasFile('content_file')) {
            if ($lessonContent->content_file_path) {
                Storage::disk('public')->delete($lessonContent->content_file_path);
            }
            $file = $request->file('content_file');
            $lessonContent->content_file_path = $file->store('lesson_contents/files', 'public');
            $lessonContent->content_file_name = $file->getClientOriginalName();
            $lessonContent->content_file_mime = $file->getClientMimeType();
            $lessonContent->content_file_size = $file->getSize();
        }

        // បើ Type មិនមែន file → លុប File ចាស់
        if ($data['content_type'] !== 'file') {
            if ($lessonContent->content_file_path) {
                Storage::disk('public')->delete($lessonContent->content_file_path);
            }
            $lessonContent->content_file_path = null;
            $lessonContent->content_file_name = null;
            $lessonContent->content_file_mime = null;
            $lessonContent->content_file_size = null;
        }

        // Upload Thumbnail ថ្មី
        if ($request->hasFile('thumbnail')) {
            if ($lessonContent->thumbnail_path) {
                Storage::disk('public')->delete($lessonContent->thumbnail_path);
            }
            $lessonContent->thumbnail_path = $request->file('thumbnail')
                                                      ->store('lesson_contents/thumbnails', 'public');
        }

        $lessonContent->save();

        return redirect()->route('lessons.index')
                         ->with('success', 'Lesson updated successfully!');
    }

    // ✅ DELETE - លុប
    public function destroy(LessonContent $lessonContent)
    {
        if ($lessonContent->content_file_path) {
            Storage::disk('public')->delete($lessonContent->content_file_path);
        }
        if ($lessonContent->thumbnail_path) {
            Storage::disk('public')->delete($lessonContent->thumbnail_path);
        }

        $lessonContent->delete();

        return redirect()->route('lessons.index')
                         ->with('success', 'Lesson deleted successfully!');
    }

    // ✅ OPEN File inline
    public function open(LessonContent $lessonContent)
    {
        abort_unless($lessonContent->content_file_path, 404);
        $fullPath = Storage::disk('public')->path($lessonContent->content_file_path);
        return response()->file($fullPath, [
            'Content-Type'        => $lessonContent->content_file_mime ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $lessonContent->content_file_name . '"',
        ]);
    }

    // ✅ DOWNLOAD File
    public function download(LessonContent $lessonContent)
    {
        abort_unless($lessonContent->content_file_path, 404);
        return Storage::disk('public')->download(
            $lessonContent->content_file_path,
            $lessonContent->content_file_name ?? basename($lessonContent->content_file_path)
        );
    }
}