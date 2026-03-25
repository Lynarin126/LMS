<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // ✅ READ
    public function index()
    {
        $subjects = Subject::with('course')->latest()->get();
        return view('Subject.index', compact('subjects'));
    }

    // ✅ CREATE
    public function create()
    {
        $courses = Course::orderBy('title')->get();
        return view('Subject.create', compact('courses'));
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50',
            'credit'      => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'required|in:0,1',
        ]);

        Subject::create([
            'course_id'   => $request->course_id,
            'name'        => $request->name,
            'code'        => $request->code ?: null,
            'credit'      => $request->credit,
            'description' => $request->description,
            'is_active'   => $request->is_active,
        ]);

        return redirect()->route('subject.index')
                         ->with('success', 'Subject created successfully!');
    }

    // ✅ EDIT
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $courses = Course::orderBy('title')->get();
        return view('Subject.edit', compact('subject', 'courses'));
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50',
            'credit'      => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'required|in:0,1',
        ]);

        $subject->update([
            'course_id'   => $request->course_id,
            'name'        => $request->name,
            'code'        => $request->code ?: null,
            'credit'      => $request->credit,
            'description' => $request->description,
            'is_active'   => $request->is_active,
        ]);

        return redirect()->route('subject.index')
                         ->with('success', 'Subject updated successfully!');
    }

    // ✅ DELETE
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subject.index')
                         ->with('success', 'Subject deleted successfully!');
    }
}