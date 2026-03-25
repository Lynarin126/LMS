<?php

namespace App\Http\Controllers;

use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseCategoryController extends Controller
{
    // ✅ READ - List
    public function index()
    {
        $categories = CourseCategory::latest()->get();
        return view('Course.course_category', compact('categories'));
    }

    // ✅ CREATE - Form
    public function create()
    {
        return view('Course.course_category_create');
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:course_categories,name',
            'description' => 'nullable|string',
            'is_active'   => 'required|in:0,1',
        ]);

        CourseCategory::create($request->only(['name', 'description', 'is_active']));

        return redirect()->route('course-categories.index')
                         ->with('success', 'Category created successfully!');
    }

    // ✅ EDIT - Form
    public function edit(CourseCategory $category)
    {
        return view('Course.course_category_edit', compact('category'));
    }

    // ✅ UPDATE
    public function update(Request $request, CourseCategory $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:course_categories,name,'.$category->id,
            'description' => 'nullable|string',
            'is_active'   => 'required|in:0,1',
        ]);

        $category->update($request->only(['name', 'description', 'is_active']));

        return redirect()->route('course-categories.index')
                         ->with('success', 'Category updated successfully!');
    }

    // ✅ DELETE
    public function destroy(CourseCategory $category)
    {
        if ($category->courses()->count() > 0) {
            return redirect()->route('course-categories.index')
                             ->with('error', 'Cannot delete! This category has courses.');
        }

        $category->delete();

        return redirect()->route('course-categories.index')
                         ->with('success', 'Category deleted successfully!');
    }
}