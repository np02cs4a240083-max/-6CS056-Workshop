<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.index', compact('courses'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        $request->user()->courses()->create($validated);

        return redirect('/courses');
    }

    public function show($id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        return view('course.show', compact('course'));
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        $course->update($validated);

        return redirect('/courses');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect('/courses');
    }
}